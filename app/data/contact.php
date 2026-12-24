<?php

declare(strict_types=1);

use Core\Config;
use Core\Mail;
use Core\View;

/*
 * The contact form (POST /api/contact, sent by public/assets/js/site.js).
 */

/** Addresses from config notify.<which> (comma-separated in .env). @return list<string> */
function notify_addresses(string $which): array
{
    $list = array_map('trim', explode(',', (string) Config::get('notify.' . $which, '')));
    return array_values(array_filter($list, [Mail::class, 'isEmail']));
}

// ---------------------------------------------------------------------------------------------------------
// Contact form

/** Returns null when sent, or an error message. */
function contact_send(array $data): ?string
{
    $field = static fn (string $k, int $max): string => is_scalar($data[$k] ?? null) ? mb_substr(trim((string) $data[$k]), 0, $max) : '';
    $name = $field('name', 100);
    $email = $field('email', 100);
    $message = $field('message', 5000);
    if ($name === '' || $message === '' || !Mail::isEmail($email)) {
        return 'Please fill in your name, a valid email address and your message.';
    }
    $to = notify_addresses('contact');
    if ($to === []) {
        error_log('Contact form: CONTACT_EMAIL is not set');
        return 'Sorry, the message could not be sent. Please call or email us instead.';
    }
    $site = (string) Config::get('app.name');
    $html = View::render(BASE_PATH . '/app/partials/emails/contact.php', compact('site', 'name', 'email', 'message'));
    return Mail::send($to, "Someone Has Contacted You From $site Website", $html, replyTo: $email)
        ? null
        : 'Sorry, the message could not be sent. Please call or email us instead.';
}
