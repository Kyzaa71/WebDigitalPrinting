<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Models\WhatsappLog;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Daftar semua pesanan dengan filter & pagination.
     */
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('order_number',   'like', "%{$search}%")
                      ->orWhere('customer_name',  'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($request->status,        fn($q, $s) => $q->where('status', $s))
            ->when($request->delivery_type, fn($q, $d) => $q->where('delivery_type', $d))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Detail satu pesanan beserta semua relasi.
     */
    public function show(Order $order)
    {
        $order->load([
            'items.product',
            'designFiles.reviewer',
            'payment.verifiedBy',
            'statusHistories.changedBy',
            'operator',
        ]);

        $operators = User::where('role', 'operator')
            ->where('is_active', true)
            ->get();

        return view('admin.orders.show', compact('order', 'operators'));
    }

    /**
     * Update status pesanan & catat riwayat.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,printed,shipped,completed,cancelled',
            'notes'  => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($oldStatus === $newStatus) {
            return back()->with('error', 'Status tidak berubah.');
        }

        $order->update(['status' => $newStatus]);

        // Catat riwayat
        OrderStatusHistory::create([
            'order_id'    => $order->id,
            'from_status' => $oldStatus,
            'to_status'   => $newStatus,
            'changed_by'  => auth()->id(),
            'notes'       => $request->notes,
        ]);

        return back()->with('success', "Status pesanan diperbarui menjadi \"{$newStatus}\".");
    }

    /**
     * Assign operator ke pesanan.
     */
    public function assignOperator(Request $request, Order $order)
    {
        $request->validate([
            'operator_id' => 'nullable|exists:users,id',
        ]);

        $order->update(['operator_id' => $request->operator_id]);

        return back()->with('success', 'Operator berhasil di-assign.');
    }
}