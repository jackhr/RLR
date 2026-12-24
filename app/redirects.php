<?php

/*
 * Old URL => new URL. Each is a permanent (301) redirect; any query string is kept.
 * /about/ → /about (trailing slashes) is handled by core; redirects that need a lookup are in app/routes.php.
 * The old booking confirmation page belonged to a booking engine the site no longer uses (HQ Rentals took over).
 */

return [
    '/index.php' => '/',
    '/book-now.php' => '/book-now',
    '/reservation' => '/book-now',
    '/about.php' => '/about',
    '/faq.php' => '/faq',
    '/terms.php' => '/terms',
    '/contact.php' => '/contact',
    '/confirmation.php' => '/book-now',
];
