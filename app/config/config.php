<?php
if (!function_exists('env')) {
    function env($key, $default = null) {
        $val = getenv($key);
        if ($val === false) {
            $val = $_ENV[$key] ?? $_SERVER[$key] ?? $default;
        }
        return ($val !== null && $val !== '') ? $val : $default;
    }
}

date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Jakarta'));
define('BASEURL', env('BASEURL', 'http://localhost/selo-app1/public'));
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_NAME', env('DB_NAME', 'selo_db'));

// Konfigurasi Saluran & Nomor Rekening Pembayaran Resmi UMKM
define('PAYMENT_CHANNELS', [
    'bca' => [
        'code' => 'bca',
        'title' => 'BCA Virtual Account',
        'category' => 'Bank Transfer',
        'bank' => 'Bank Central Asia (BCA)',
        'account_number' => env('PAYMENT_BCA_VA', '8077708123456789'),
        'account_formatted' => '8077 7081 2345 6789',
        'account_name' => 'OUR UMKM - BCA',
        'icon' => 'bi-bank',
        'theme_color' => '#005baa',
        'type' => 'va',
        'instruction' => 'Transfer via m-BCA, KlikBCA, atau ATM BCA ke nomor Virtual Account di atas sebelum batas waktu habis.'
    ],
    'mandiri' => [
        'code' => 'mandiri',
        'title' => 'Mandiri Virtual Account',
        'category' => 'Bank Transfer',
        'bank' => 'Bank Mandiri',
        'account_number' => env('PAYMENT_MANDIRI_VA', '8950808129876543'),
        'account_formatted' => '8950 8081 2987 6543',
        'account_name' => 'OUR UMKM - MANDIRI',
        'icon' => 'bi-bank2',
        'theme_color' => '#003d79',
        'type' => 'va',
        'instruction' => 'Transfer via Livin\' by Mandiri atau ATM Mandiri ke nomor Virtual Account di atas sebelum batas waktu habis.'
    ],
    'bri' => [
        'code' => 'bri',
        'title' => 'BRI Virtual Account (BRIVA)',
        'category' => 'Bank Transfer',
        'bank' => 'Bank Rakyat Indonesia (BRI)',
        'account_number' => env('PAYMENT_BRI_VA', '094001007783502'),
        'account_formatted' => '094001007783502',
        'account_name' => 'OUR UMKM - BRIVA',
        'icon' => 'bi-building-fill',
        'theme_color' => '#00529b',
        'type' => 'va',
        'instruction' => 'Transfer via BRImo, ATM BRI, atau Agen BRILink ke nomor BRIVA di atas sebelum batas waktu habis.'
    ],
    'shopeepay' => [
        'code' => 'shopeepay',
        'title' => 'ShopeePay',
        'category' => 'E - Wallet',
        'bank' => 'ShopeePay Indonesia',
        'account_number' => env('PAYMENT_SHOPEEPAY_NO', '082288997766'),
        'account_formatted' => '0822-8899-7766',
        'account_name' => 'OUR UMKM OFFICIAL',
        'icon' => 'bi-wallet2',
        'theme_color' => '#ee4d2d',
        'type' => 'ewallet',
        'instruction' => 'Buka aplikasi Shopee, pilih menu Transfer / ShopeePay ke nomor telepon di atas.'
    ],
    'qris' => [
        'code' => 'qris',
        'title' => 'QRIS',
        'category' => 'Others',
        'bank' => 'QRIS Digital Nasional',
        'account_number' => env('PAYMENT_QRIS_NMID', 'ID102030405060'),
        'account_formatted' => 'ID102030405060',
        'account_name' => 'OUR UMKM',
        'icon' => 'bi-qr-code-scan',
        'theme_color' => '#e11d48',
        'type' => 'qris',
        'instruction' => 'Pindai kode QRIS menggunakan GoPay, OVO, Dana, LinkAja, BCA, atau aplikasi e-wallet / m-Banking apapun.'
    ]
]);

if (!function_exists('getPaymentChannel')) {
    function getPaymentChannel($code) {
        $code = strtolower(trim((string)$code));
        return PAYMENT_CHANNELS[$code] ?? PAYMENT_CHANNELS['qris'];
    }
}
