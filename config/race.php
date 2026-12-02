<?php

return [
    'organizer' => env('RACE_ORGANIZER', 'PT Lari Nusantara'),

    // Gambar QRIS di folder public/
    'qris_image' => 'images/qris.png',

    // Rekening tujuan transfer (fiktif, untuk simulasi)
    'bank' => [
        'name' => 'Bank BRI',
        'number' => '0123-01-000777-50-3',
        'holder' => 'PT Lari Nusantara',
    ],

    // Pendaftar yang belum bayar setelah sekian jam bisa dilepas slotnya oleh panitia
    'payment_hours' => (int) env('RACE_PAYMENT_HOURS', 48),

    'contact' => [
        'whatsapp' => '0812-0000-2027',
        'email' => 'halo@larinusantara.id',
    ],
];
