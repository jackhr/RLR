<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\View;

/*
 * URL => page. Page templates live in app/pages/. Bookings are made in the HQ Rentals widget on /book-now;
 * this site only shows the fleet (from the database, managed in the admin) and sends the contact form.
 */

return static function (Router $router): void {
    $router->get('/', static fn (): Response => View::page('home', ['vehicles' => vehicles_for_landing()]));
    $router->get('/book-now', static fn (): Response => View::page('book-now'));
    $router->get('/about', static fn (): Response => View::page('about'));
    $router->get('/faq', static fn (): Response => View::page('faq'));
    $router->get('/terms', static fn (): Response => View::page('terms'));
    $router->get('/contact', static fn (): Response => View::page('contact'));

    // JSON endpoint used by public/assets/js/site.js. It only accepts JSON, which a form on another site cannot
    // send, so it needs no CSRF token.
    $router->post('/api/contact', static function (Request $request): Response {
        $data = json_body($request);
        if ($data === null || ($data['h826r2whj4fi_cjz8jxs2zuwahhhk6'] ?? null) !== '') {
            return Response::json(['success' => false, 'message' => 'error', 'status' => 400, 'data' => []], 400);
        }
        $error = contact_send($data);
        return $error === null
            ? Response::json(['success' => true, 'message' => 'success', 'status' => 200, 'data' => []])
            : Response::json(['success' => false, 'message' => $error, 'status' => 422, 'data' => []], 422);
    });

    // Old addresses (the fixed ones are in app/redirects.php). Old vehicle photos were /assets/images/vehicles/<slug>.jpg.
    $router->get('/assets/images/vehicles/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(upload('vehicles/700/' . $p['file']), 301));
    $router->get('/assets/images/{folder}/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(asset('img/' . $p['folder'] . '/' . $p['file']), 301));
    $router->get('/assets/images/{file}', static fn (Request $r, array $p): Response => Response::redirect(asset('img/' . $p['file']), 301));

    // The admin portal at /admin, defined in app/admin/.
    (require __DIR__ . '/admin/routes.php')(new AdminRoutes($router));
};
