<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\WhatsappLog;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    /**
     * Catat log WA setelah admin/operator membuka link WhatsApp.
     * Dipanggil via AJAX saat tombol "Kirim WA" diklik.
     */
    public function log(Request $request, Order $order)
    {
        $request->validate([
            'trigger' => 'required|in:status_change,payment_confirmed,manual',
            'message' => 'required|string',
        ]);

        WhatsappLog::create([
            'order_id'       => $order->id,
            'sent_by'        => auth()->id(),
            'customer_phone' => $order->customer_phone,
            'message'        => $request->message,
            'trigger'        => $request->trigger,
            'status'         => 'sent',
        ]);

        // Update timestamp terakhir notif WA di tabel orders
        $order->update(['whatsapp_notified_at' => now()]);

        return response()->json(['success' => true]);
    }
}