<?php

/**
 * Admin panel ayarları — subdomain için site_root yolunu gerekirse güncelleyin.
 */
return [
    'site_root' => dirname(__DIR__, 2),
    'site_url' => '/',
    'session_name' => 'kan_admin_session',
    'auth_disabled' => false,
    // Veritabanı: .env dosyasından okunur (USE_DATABASE, DB_HOST, DB_NAME, ...)
    'use_database' => false,
    // use_database false ve DB yokken geçici düz metin giriş
    'admin_user' => 'admin',
    'admin_password' => 'kandemirkol',
];
