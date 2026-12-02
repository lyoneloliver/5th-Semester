<?php

if (!function_exists('shopease_order_status')) {
    function shopease_order_status(string $status): string
    {
        $labels = [
            'awaiting_payment' => 'Menunggu pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        return $labels[$status] ?? $status;
    }
}

if (!function_exists('shopease_payment_status')) {
    function shopease_payment_status(string $status): string
    {
        $labels = [
            'unpaid' => 'Belum dibayar',
            'pending_review' => 'Menunggu verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
        ];

        return $labels[$status] ?? $status;
    }
}
