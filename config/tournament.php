<?php

declare(strict_types=1);

return [
    'fees' => [
        'futsal' => [
            'mahasiswa' => 'Rp 200.000 / tim',
            'dosen' => 'Rp 300.000 / tim',
            'alumni' => 'Rp 300.000 / tim',
            'umum' => 'Rp 300.000 / tim',
        ],
        'ml' => [
            'single' => 'Rp 100.000',
            'multi' => 'Rp 150.000',
        ],
    ],

    'payment_accounts' => [
        [
            'method' => 'Bank BRI',
            'account_number' => '0123-01-004567-50-8',
            'account_name' => 'Panitia INTERN UNAMA 2026',
        ],
        [
            'method' => 'DANA / GoPay',
            'account_number' => '0812-3456-7890',
            'account_name' => 'Bendahara UNAMA',
        ],
    ],
];
