<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\DesignFile;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik utama ──────────────────────────────────────
        $stats = [
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'active_orders'   => Order::active()->count(),
            'monthly_revenue' => Payment::where('status', 'verified')
                ->whereMonth('verified_at', now()->month)
                ->whereYear('verified_at',  now()->year)
                ->sum('amount_paid'),
        ];

        // ── Pesanan terbaru (10) ─────────────────────────────────
        $recentOrders = Order::with('payment')
            ->latest()
            ->limit(10)
            ->get();

        // ── Pembayaran menunggu verifikasi ───────────────────────
        $pendingPayments = Payment::with('order')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        // ── File desain belum direview ───────────────────────────
        $pendingFiles = DesignFile::with('order')
            ->where('status', 'uploaded')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentOrders',
            'pendingPayments',
            'pendingFiles'
        ));
    }
}