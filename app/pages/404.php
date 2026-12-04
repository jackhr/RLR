<?php
$titleSuffix = 'Page not found';
$page = 'not-found';
include __DIR__ . '/../partials/header.php';
?>

<section class="general-header">
    <h1>Page not found</h1>
</section>

<section id="not-found-section">
    <div class="inner">
        <h2>Sorry, that page does not exist.</h2>
        <p><a href="/">Go to the home page</a> or <a href="/book-now">book a car</a>.</p>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
