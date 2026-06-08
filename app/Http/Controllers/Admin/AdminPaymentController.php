<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('order')
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->search, function ($q, $search) {
                $q->whereHas('order', fn($o) =>
                    $o->where('order_number', 'like', "%{$search}%")
                      ->orWhere('customer_name', 'like', "%{$search}%")
                );
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('order.items', 'verifiedBy');
        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:verified,failed',
            'notes'  => 'nullable|string|max:500',
        ]);

        $payment->update([
            'status'      => $request->status,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'notes'       => $request->notes,
        ]);

        if ($request->status === 'verified') {
            $order = $payment->order;
            if ($order->status === Order::STATUS_PENDING) {
                $order->update(['status' => Order::STATUS_CONFIRMED]);
                OrderStatusHistory::create([
                    'order_id'    => $order->id,
                    'from_status' => Order::STATUS_PENDING,
                    'to_status'   => Order::STATUS_CONFIRMED,
                    'changed_by'  => auth()->id(),
                    'notes'       => 'Pembayaran diverifikasi oleh ' . auth()->user()->name,
                ]);
            }
            return back()->with('success', 'Pembayaran berhasil diverifikasi.');
        }

        return back()->with('success', 'Pembayaran ditolak.');
    }
}