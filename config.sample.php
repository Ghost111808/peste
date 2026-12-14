<?php
/**
 * نمونه فایل پیکربندی — با اجرای Setup Wizard (پوشه install) به‌صورت خودکار ساخته می‌شود.
 * A sample config file — this file is generated automatically by the Setup Wizard (install folder).
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'pistachio_store',
        'user'    => '',
        'pass'    => '',
        'prefix'  => 'ps_',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'key'      => 'CHANGE-ME-random-64-hex', // hex 64 کاراکتری — تولید خودکار توسط ویزارد
        'env'      => 'production',              // production | development
        'timezone' => 'Asia/Tehran',
    ],
];
