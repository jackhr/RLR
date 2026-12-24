<?php
/*
 * Page header: <head>, logo and the menu. Each page sets before including this file:
 *   $page         short name: index, about, reservation, contact, faq, terms, not-found (also the <body> id)
 *   $titleSuffix  shown after the company name in the <title>, e.g. "About"
 *   $description  meta description (optional)
 *   $styles       extra stylesheets in public/assets/css/ (optional), e.g. ['faq']
 *
 * Search engines may list the site on production only: every page outside production (staging, local) and the
 * 404 page say noindex. The old site was noindex everywhere by mistake; dropped at the cutover (2026-12-24).
 */
$noindex = ($page ?? '') === 'not-found' || !Core\Config::isProduction();
$company = (string) Core\Config::get('app.name');
$description = $description ?? "Welcome to $company. We offer a wide selection of vehicles for rent. Book your car today!";
$title = $company . (isset($titleSuffix) ? ' | ' . $titleSuffix : '');
$styles = $styles ?? [];
$nav = [
    '/' => 'Home',
    '/book-now' => 'Book Now',
    '/about' => 'About Us / Antigua',
    '/faq' => 'FAQ',
    '/terms' => 'Terms',
    '/contact' => 'Contact',
];
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <meta name="robots" content="<?= $noindex ? 'noindex, nofollow' : 'index, follow' ?>">
    <meta name="keywords" content="antigua, antigua and barbuda, antigua rentals, st. john's, car rental, car hire, vehicle rental, car rental near me, airport car rental, cheap car rental, car booking, online car rental, city car rental, car rental services, weekend car rental, business car hire, caribbean rentals">
    <meta name="description" content="<?= e($description) ?>">
    <meta property="og:title" content="<?= e($company) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('img/favicon/apple-touch-icon.png')) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('img/favicon/favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e(asset('img/favicon/favicon-16x16.png')) ?>">
    <link rel="manifest" href="<?= e(asset('img/favicon/site.webmanifest')) ?>">
    <title><?= e($title) ?></title>
    <link type="text/css" rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php foreach ($styles as $style) { ?>
    <link type="text/css" rel="stylesheet" href="<?= e(asset('css/' . $style . '.css')) ?>">
<?php } ?>
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>

<body id="<?= e($page) ?>-page">

    <div class="overlay"></div>

    <header>
        <div class="inner">

            <a href="/">
                <img src="<?= e(asset('img/logo.png')) ?>" alt="Website logo">
            </a>

            <nav>
<?php foreach ($nav as $href => $label) { ?>
                <a href="<?= e($href) ?>"><?= e($label) ?></a>
<?php } ?>
            </nav>

            <div id="hamburger-button">
                <div id="hamburger-icon">
                    <div class="hamburger-line"></div>
                    <div class="hamburger-line"></div>
                    <div class="hamburger-line"></div>
                </div>
            </div>

            <div id="hamburger-nav">
                <svg id="close-hamburger" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                <nav>
<?php foreach ($nav as $href => $label) { ?>
                    <a href="<?= e($href) ?>"><?= e($href === '/terms' ? 'Terms & Conditions' : $label) ?></a>
<?php } ?>
                </nav>
            </div>
        </div>
    </header>
