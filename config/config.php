<?php

declare(strict_types=1);

use Core\Env;

/*
 * Site settings. Values that differ per server (or are secret) come from .env; see .env.example.
 * This file is committed: never put a password or key here.
 */

$env = Env::get('APP_ENV', 'production');
if (!in_array($env, ['production', 'staging', 'local'], true)) {
    throw new RuntimeException('APP_ENV must be production, staging or local');
}

return [
    'app' => [
        'name' => 'RL Rentals (Antigua)',            // shown in the admin and page titles
        'env' => $env,
        'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
        'timezone' => 'America/Antigua',
    ],

    'db' => [
        'host' => Env::get('DB_HOST', 'localhost'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', ''),
        'user' => Env::get('DB_USER', ''),
        'password' => Env::get('DB_PASSWORD', ''),
    ],

    // Outgoing email (Core\Mail). Outside production every message goes to MAIL_REDIRECT_TO, or only to the log.
    'mail' => [
        'driver' => Env::get('MAIL_DRIVER', 'log'),  // brevo, mail or log
        'from' => Env::get('MAIL_FROM', ''),
        'from_name' => Env::get('MAIL_FROM_NAME', ''),
        'redirect_to' => Env::get('MAIL_REDIRECT_TO', ''),
        'brevo_key' => Env::get('BREVO_API_KEY', ''),
    ],

    'session' => [
        'name' => 'rlr_session',                     // the admin's login
        'idle_seconds' => 8 * 3600,
    ],

    // Who hears about contact-form messages (comma-separated addresses). Bookings go through HQ Rentals.
    'notify' => [
        'contact' => Env::get('CONTACT_EMAIL', ''),
    ],

    // Outside hosts the browser may use (Core\Response): the HQ Rentals booking widget on /book-now, which loads
    // its script from there and shows the booking steps in a frame from there.
    'csp' => [
        'script-src' => ['https://rl-rentals-antigua.caagcrm.com', 'https://d352gpv2ubbopv.cloudfront.net'],   // HQ's script host
        'connect-src' => ['https://rl-rentals-antigua.caagcrm.com'],
        'frame-src' => ['https://rl-rentals-antigua.caagcrm.com'],
    ],

    // Vehicle photos uploaded in the admin: public/uploads/vehicles/<width>/<file>.
    // Saved as AVIF (falls back to WebP/JPEG if the server cannot write it); the original is kept as JPEG.
    'vehicle_photos' => ['widths' => [700], 'max_bytes' => 15 * 1024 * 1024, 'format' => 'avif'],
];
