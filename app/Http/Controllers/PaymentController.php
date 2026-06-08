<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderStatusHistory;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Halaman pembayaran — tampilkan tombol bayar Midtrans Snap.
     */
    public function show(string $orderNumber)
    {
        $order = Order::with(['items', 'payment'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->payment?->status === 'verified') {
            return redirect()->route('orders.success', $orderNumber)
                ->with('success', 'Pembayaran sudah lunas!');
        }

        $snapData = $this->getOrCreateSnapToken($order);

        if (!$snapData['success']) {
            return back()->with('error', $snapData['message']);
        }

        return view('customer.order.payment', compact('order', 'snapData'));
    }

    /**
     * AJAX — ambil Snap Token (dipanggil saat tombol bayar diklik).
     */
    public function getToken(string $orderNumber)
    {
        $order = Order::with(['items', 'payment'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->payment?->status === 'verified') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini sudah lunas.']);
        }

        return response()->json($this->getOrCreateSnapToken($order));
    }

    /**
     * Callback finish — setelah popup Snap ditutup (sukses/pending).
     */
    public function finish(Request $request, string $orderNumber)
    {
        return redirect()->route('tracking.search', ['order_number' => $orderNumber])
            ->with('success', 'Pembayaran sedang diproses. Status akan diperbarui otomatis.');
    }

    /**
     * Callback error — pembayaran gagal/dibatalkan.
     */
    public function error(string $orderNumber)
    {
        return redirect()->route('orders.payment.show', $orderNumber)
            ->with('error', 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
    }

    /**
     * Callback pending — menunggu konfirmasi bank/minimarket.
     */
    public function pending(string $orderNumber)
    {
        return redirect()->route('tracking.search', ['order_number' => $orderNumber])
            ->with('success', 'Pembayaran sedang menunggu konfirmasi.');
    }

    /**
     * Webhook — notifikasi otomatis dari server Midtrans.
     * URL diset di dashboard Midtrans → Settings → Payment Notification URL.
     * Route ini dikecualikan dari CSRF di bootstrap/app.php.
     */
    public function notification(Request $request)
    {
        $payload = $request->all();

        Log::info('Midtrans notification masuk', ['order_id' => $payload['order_id'] ?? null]);

        $result = $this->midtrans->handleNotification($payload);

        if (!$result['success']) {
            Log::warning('Midtrans notification signature tidak valid', $payload);
            return response()->json(['message' => $result['message']], 400);
        }

        DB::beginTransaction();
        try {
            $payment = Payment::where('midtrans_order_id', $result['midtrans_order_id'])
                ->with('order')
                ->first();

            if (!$payment) {
                Log::warning('Payment tidak ditemukan', ['midtrans_order_id' => $result['midtrans_order_id']]);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            $newStatus = $this->midtrans->resolvePaymentStatus(
                $result['transaction_status'],
                $result['fraud_status']
            );

            $payment->update([
                'status'         => $newStatus,
                'payment_method' => 'midtrans',
                'amount_paid'    => $newStatus === 'verified' ? $payment->amount : $payment->amount_paid,
                'verified_at'    => $newStatus === 'verified' ? now() : $payment->verified_at,
                'notes'          => "Midtrans: {$result['transaction_status']} · {$result['payment_type']}",
            ]);

            $order = $payment->order;

            if ($newStatus === 'verified' && $order->status === Order::STATUS_PENDING) {
                $order->update(['status' => Order::STATUS_CONFIRMED]);

                OrderStatusHistory::create([
                    'order_id'    => $order->id,
                    'from_status' => Order::STATUS_PENDING,
                    'to_status'   => Order::STATUS_CONFIRMED,
                    'changed_by'  => null,
                    'notes'       => 'Pembayaran dikonfirmasi otomatis via Midtrans (' . $result['payment_type'] . ').',
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'OK'], 200);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error proses notifikasi Midtrans', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Internal error'], 500);
        }
    }

    // ── Private helper ────────────────────────────────────────────

    private function getOrCreateSnapToken(Order $order): array
    {
        $payment = $order->payment;

        if (!$payment) {
            return ['success' => false, 'message' => 'Data pembayaran tidak ditemukan.'];
        }

        // Pakai token lama jika masih unpaid
        if ($payment->midtrans_token && $payment->status === 'unpaid') {
            return [
                'success'       => true,
                'snap_token'    => $payment->midtrans_token,
                'client_key'    => config('midtrans.client_key'),
                'is_production' => config('midtrans.is_production'),
            ];
        }

        $midtransOrderId = $this->midtrans->generateMidtransOrderId($order->order_number);
        $payment->update(['midtrans_order_id' => $midtransOrderId]);

        return $this->midtrans->createSnapToken($order, $payment);
    }
}