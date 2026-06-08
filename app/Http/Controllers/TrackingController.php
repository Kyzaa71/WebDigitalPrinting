<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Tampilkan form pencarian tracking.
     */
    public function index()
    {
        return view('customer.tracking.index');
    }

    /**
     * Cari pesanan berdasarkan nomor pesanan.
     * Customer tidak perlu login, cukup nomor pesanan.
     */
    public function search(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:20',
        ], [
            'order_number.required' => 'Nomor pesanan wajib diisi.',
        ]);

        $order = Order::with([
                'items',
                'payment',
                'statusHistories.changedBy',
                'designFiles',
            ])
            ->where('order_number', strtoupper(trim($request->order_number)))
            ->first();

        return view('customer.tracking.index', compact('order'));
    }
}