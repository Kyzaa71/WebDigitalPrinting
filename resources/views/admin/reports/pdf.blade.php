@extends('layouts.pdf')
@section('content')

{{-- Periode --}}
<div style="margin-bottom: 15px; font-size: 12px;">
    Periode:
    <strong>
        {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
        s/d
        {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
    </strong>
</div>

{{-- Statistik --}}
<div style="margin-bottom: 20px;">
    <table width="100%" cellpadding="8" cellspacing="0">
        <tr>
            <td style="border:1px solid #ddd; text-align:center;">
                <div style="font-size:11px; color:#666;">Total Order</div>
                <div style="font-size:16px; font-weight:bold;">
                    {{ $report['total_orders'] }}
                </div>
            </td>

            <td style="border:1px solid #ddd; text-align:center;">
                <div style="font-size:11px; color:#666;">Total Pendapatan</div>
                <div style="font-size:16px; font-weight:bold;">
                    Rp {{ number_format($report['total_revenue'], 0, ',', '.') }}
                </div>
            </td>

            <td style="border:1px solid #ddd; text-align:center;">
                <div style="font-size:11px; color:#666;">Transaksi Sukses</div>
                <div style="font-size:16px; font-weight:bold;">
                    {{ $report['completed_orders'] }}
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- Tabel --}}
<table width="100%" cellpadding="6" cellspacing="0" style="border-collapse: collapse; font-size: 12px;">
    <thead>
        <tr>
            <th style="border:1px solid #ddd;">No</th>
            <th style="border:1px solid #ddd;">No Pesanan</th>
            <th style="border:1px solid #ddd;">Customer</th>
            <th style="border:1px solid #ddd;">Status</th>
            <th style="border:1px solid #ddd;">Pembayaran</th>
            <th style="border:1px solid #ddd; text-align:right;">Total</th>
            <th style="border:1px solid #ddd;">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse(($orders ?? collect()) as $i => $order)
            <tr>
                <td style="border:1px solid #ddd;">{{ $i + 1 }}</td>

                <td style="border:1px solid #ddd;">
                    {{ $order->order_number }}
                </td>

                <td style="border:1px solid #ddd;">
                    {{ $order->customer_name ?? '-' }} <br>
                    <small>{{ $order->customer_phone ?? '' }}</small>
                </td>

                <td style="border:1px solid #ddd;">
                    {{ ucfirst($order->status) }}
                </td>

                <td style="border:1px solid #ddd;">
                    {{ $order->payment->status ?? 'Belum Bayar' }}
                </td>

                <td style="border:1px solid #ddd; text-align:right;">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </td>

                <td style="border:1px solid #ddd;">
                    {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center; border:1px solid #ddd;">
                    Tidak ada data
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection