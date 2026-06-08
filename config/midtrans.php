<?php

/**
 * Konfigurasi Midtrans Payment Gateway
 *
 * Isi file .env dengan:
 * ─────────────────────────────────────────
 * MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx   ← dari dashboard Midtrans
 * MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx   ← dari dashboard Midtrans
 * MIDTRANS_IS_PRODUCTION=false                      ← false = sandbox, true = production
 * ─────────────────────────────────────────
 *
 * Cara mendapatkan key:
 * 1. Daftar di https://dashboard.midtrans.com
 * 2. Settings → Access Keys
 * 3. Gunakan Sandbox key untuk testing
 */

return [

    'server_key'    => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /**
     * URL Snap.js — script yang membuka popup pembayaran Midtrans.
     * Otomatis memilih sandbox/production sesuai is_production.
     */
    'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',

];