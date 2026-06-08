<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->input('to',   now()->format('Y-m-d'));

        $report = $this->buildReport($from, $to);

        return view('admin.reports.index', compact('report', 'from', 'to'));
    }

    public function export(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->input('to',   now()->format('Y-m-d'));
        $report = $this->buildReport($from, $to);

        if (!class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            return redirect()->route('admin.reports.index', ['from' => $from, 'to' => $to])
                ->with('error', 'DomPDF belum terinstall. Jalankan: composer require barryvdh/laravel-dompdf');
        }

        $orders = Order::with('items', 'payment')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->latest()
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.reports.pdf',
            compact('report', 'orders', 'from', 'to')
        )->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$from}-sd-{$to}.pdf");
    }

    private function buildReport(string $from, string $to): array
    {
        $dateRange = [$from . ' 00:00:00', $to . ' 23:59:59'];

        $total_orders     = Order::whereBetween('created_at', $dateRange)->count();
        $completed_orders = Order::whereBetween('created_at', $dateRange)->where('status', 'completed')->count();
        $total_revenue    = Payment::where('status', 'verified')
            ->whereBetween('verified_at', $dateRange)
            ->sum('amount_paid');
        $avg_order_value  = $total_orders > 0 ? $total_revenue / $total_orders : 0;

        $orders_by_status = Order::whereBetween('created_at', $dateRange)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->orderByDesc('count')
            ->get();

        $top_products = OrderItem::whereHas('order', function ($q) use ($dateRange) {
                $q->whereBetween('created_at', $dateRange)
                  ->whereNotIn('status', ['cancelled']);
            })
            ->select(
                'product_name',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_revenue')
            )
            ->groupBy('product_name')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        $daily_orders = Order::whereBetween('created_at', $dateRange)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Daftar pesanan di periode ini untuk tabel detail
        $orders_list = Order::with('payment')
            ->whereBetween('created_at', $dateRange)
            ->latest()
            ->get();

        return compact(
            'total_orders',
            'completed_orders',
            'total_revenue',
            'avg_order_value',
            'orders_by_status',
            'top_products',
            'daily_orders',
            'orders_list'
        );
    }
}