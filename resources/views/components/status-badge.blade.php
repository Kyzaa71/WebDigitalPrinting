{{--
    Komponen Status Badge
    Usage: <x-status-badge :status="$order->status" />
--}}

@props(['status'])

@php
$config = match($status) {
    'pending'    => ['label' => 'Menunggu Bayar',  'class' => 'bg-yellow-100 text-yellow-800 border-yellow-200'],
    'confirmed'  => ['label' => 'Dikonfirmasi',    'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
    'processing' => ['label' => 'Diproses',        'class' => 'bg-indigo-100 text-indigo-800 border-indigo-200'],
    'printed'    => ['label' => 'Selesai Cetak',   'class' => 'bg-purple-100 text-purple-800 border-purple-200'],
    'shipped'    => ['label' => 'Dikirim',         'class' => 'bg-cyan-100 text-cyan-800 border-cyan-200'],
    'completed'  => ['label' => 'Selesai',         'class' => 'bg-green-100 text-green-800 border-green-200'],
    'cancelled'  => ['label' => 'Dibatalkan',      'class' => 'bg-red-100 text-red-800 border-red-200'],
    default      => ['label' => ucfirst($status),  'class' => 'bg-gray-100 text-gray-800 border-gray-200'],
};
@endphp

<span class="inline-flex items-center px-2 py-0.5 text-xs font-medium border {{ $config['class'] }}">
    {{ $config['label'] }}
</span>
