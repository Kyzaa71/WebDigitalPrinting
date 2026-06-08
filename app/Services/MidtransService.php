<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool   $isProduction;
    protected string $snapUrl;
    protected string $apiUrl;

    public function __construct()
    {
        $this->serverKey    = config('midtrans.server_key');
        $this->clientKey    = config('midtrans.client_key');
        $this->isProduction = config('midtrans.is_production', false);

        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $this->apiUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    // ─────────────────────────────────────────────────────────────
    // SNAP TOKEN — dipanggil saat customer siap bayar
    // ─────────────────────────────────────────────────────────────

    /**
     * Buat Snap Token untuk ditampilkan di popup Midtrans.
     * Token ini dikirim ke frontend dan digunakan oleh snap.js
     * untuk membuka popup pembayaran (blackbox Midtrans).
     */
    public function createSnapToken(Order $order, Payment $payment): array
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone'      => $this->formatPhone($order->customer_phone),
                'email'      => $order->customer_email ?? 'noreply@digitalprinting.com',
            ],
            'item_details' => $this->buildItemDetails($order),
            'callbacks' => [
                'finish'  => route('orders.payment.finish',  $order->order_number),
                'error'   => route('orders.payment.error',   $order->order_number),
                'pending' => route('orders.payment.pending', $order->order_number),
            ],
        ];

        $response = $this->request('POST', $this->snapUrl, $params);

        if (isset($response['token'])) {
            // Simpan snap token ke tabel payments
            $payment->update(['midtrans_token' => $response['token']]);

            return [
                'success'    => true,
                'snap_token' => $response['token'],
                'client_key' => $this->clientKey,
                'is_production' => $this->isProduction,
            ];
        }

        Log::error('Midtrans Snap token gagal dibuat', [
            'order_number' => $order->order_number,
            'response'     => $response,
        ]);

        return [
            'success' => false,
            'message' => $response['error_messages'][0] ?? 'Gagal membuat token pembayaran.',
        ];
    }

    // ─────────────────────────────────────────────────────────────
    // NOTIFICATION HANDLER — untuk webhook dari Midtrans
    // ─────────────────────────────────────────────────────────────

    /**
     * Verifikasi dan proses notifikasi webhook dari Midtrans.
     * Midtrans akan POST ke /midtrans/notification setiap ada update status.
     */
    public function handleNotification(array $payload): array
    {
        // Verifikasi signature key
        $signatureKey = hash(
            'sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $this->serverKey
        );

        if ($signatureKey !== $payload['signature_key']) {
            return ['success' => false, 'message' => 'Signature tidak valid.'];
        }

        // Ambil status terbaru dari Midtrans API (double-check)
        $status = $this->getTransactionStatus($payload['order_id']);

        return [
            'success'            => true,
            'midtrans_order_id'  => $payload['order_id'],
            'transaction_status' => $status['transaction_status'] ?? $payload['transaction_status'],
            'fraud_status'       => $status['fraud_status']       ?? ($payload['fraud_status'] ?? null),
            'payment_type'       => $status['payment_type']       ?? ($payload['payment_type'] ?? null),
            'gross_amount'       => $status['gross_amount']       ?? $payload['gross_amount'],
        ];
    }

    /**
     * Konversi status Midtrans ke status Payment internal kita.
     */
    public function resolvePaymentStatus(string $transactionStatus, ?string $fraudStatus): string
    {
        return match(true) {
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'verified',
            $transactionStatus === 'settlement'                            => 'verified',
            $transactionStatus === 'pending'                               => 'pending',
            in_array($transactionStatus, ['deny', 'cancel', 'expire'])    => 'failed',
            $transactionStatus === 'refund'                                => 'refunded',
            default                                                        => 'pending',
        };
    }

    // ─────────────────────────────────────────────────────────────
    // API HELPERS
    // ─────────────────────────────────────────────────────────────

    /**
     * Ambil status transaksi dari Midtrans API.
     */
    public function getTransactionStatus(string $orderId): array
    {
        return $this->request('GET', "{$this->apiUrl}/{$orderId}/status");
    }

    /**
     * Buat midtrans_order_id unik untuk satu payment.
     * Format: DP-{order_number}-{timestamp} agar bisa retry jika gagal.
     */
    public function generateMidtransOrderId(string $orderNumber): string
    {
        return $orderNumber . '-' . now()->format('YmdHis');
    }

    // ─────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────

    private function buildItemDetails(Order $order): array
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id'       => 'ITEM-' . $item->id,
                'price'    => (int) $item->unit_price,
                'quantity' => $item->quantity,
                'name'     => substr($item->product_name, 0, 50),
            ];
        }

        // Jika ada selisih karena pembulatan, tambahkan sebagai biaya lain
        $itemTotal   = collect($items)->sum(fn($i) => $i['price'] * $i['quantity']);
        $grossAmount = (int) $order->total_price;

        if ($itemTotal !== $grossAmount) {
            $items[] = [
                'id'       => 'ADJUSTMENT',
                'price'    => $grossAmount - $itemTotal,
                'quantity' => 1,
                'name'     => 'Penyesuaian harga',
            ];
        }

        return $items;
    }

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return $phone;
    }

    private function request(string $method, string $url, array $body = []): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($this->serverKey . ':'),
            ],
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        unset($ch);

        if ($response === false) {
            Log::error('Midtrans cURL error', ['url' => $url]);
            return ['error_messages' => ['Koneksi ke Midtrans gagal.']];
        }

        return json_decode($response, true) ?? [];
    }
}