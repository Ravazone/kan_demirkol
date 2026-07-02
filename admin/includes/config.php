<?php

/**
 * Admin panel ayarları.
 *
 * admin.kandemirkol.com alt domaininde çalışır; site_url ana site köküdür.
 * Alt domain belge kökü Hostinger'da public_html/admin olmalıdır.
 */
return [
    'site_root' => dirname(__DIR__, 2),
    'site_url' => 'https://kandemirkol.com',
    'admin_hosts' => ['admin.kandemirkol.com'],
    'session_name' => 'kan_admin_session',
    'auth_disabled' => false,
    // Veritabanı: .env dosyasından okunur (USE_DATABASE, DB_HOST, DB_NAME, ...)
    'use_database' => false,
    // use_database false ve DB yokken geçici düz metin giriş
    'admin_user' => 'admin',
    'admin_password' => 'kandemirkol',
];
