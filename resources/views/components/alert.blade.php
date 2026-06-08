{{--
    Komponen Alert
    Usage: <x-alert type="success" message="Pesanan berhasil dibuat!" />
           <x-alert type="error">Terjadi kesalahan.</x-alert>
--}}

@props(['type' => 'info', 'message' => ''])

@php
$config = match($type) {
    'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'text' => 'text-green-800', 'icon' => '✓'],
    'error'   => ['bg' => 'bg-red-50',   'border' => 'border-red-200',   'text' => 'text-red-800',   'icon' => '✕'],
    'warning' => ['bg' => 'bg-yellow-50','border' => 'border-yellow-200','text' => 'text-yellow-800','icon' => '!'],
    default   => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200',  'text' => 'text-blue-800',  'icon' => 'i'],
};
@endphp

<div class="flex items-start gap-3 {{ $config['bg'] }} border {{ $config['border'] }} {{ $config['text'] }} text-sm px-4 py-3" role="alert">
    <span class="font-bold mt-0.5 shrink-0">{{ $config['icon'] }}</span>
    <span>{{ $message ?: $slot }}</span>
    <button onclick="this.parentElement.remove()" class="ml-auto shrink-0 opacity-60 hover:opacity-100">✕</button>
</div>
