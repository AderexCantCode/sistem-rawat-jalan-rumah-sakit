<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk integrasi Midtrans payment gateway
    |
    | Tambahkan ke file .env (jangan pernah commit nilai asli):
    | MIDTRANS_MERCHANT_ID=
    | MIDTRANS_CLIENT_KEY=
    | MIDTRANS_SERVER_KEY=
    | MIDTRANS_IS_PRODUCTION=false
    | MIDTRANS_IS_SANITIZED=true
    | MIDTRANS_IS_3DS=true
    |
    | Catatan: 
    | - Untuk production, set MIDTRANS_IS_PRODUCTION=true
    | - URL notification: https://yourdomain.com/pembayaran/midtrans/notification
    |   (Tambahkan URL ini di dashboard Midtrans)
    |
    */

    'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
