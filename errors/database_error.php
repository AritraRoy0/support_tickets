<?php
$page_title = 'Something Went Wrong';
include __DIR__ . '/../view/header.php';
?>
<main id="main" class="container container-narrow">
    <div class="page-heading">
        <h1>Something went wrong</h1>
    </div>
    <div class="alert alert-error" role="alert">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
        <div>
            <p><strong>We couldn't complete that request.</strong></p>
            <p>Please try again in a moment. If you're running the site locally, make sure
                MySQL is started in the XAMPP Control Panel and that <strong>database.sql</strong>
                has been imported in phpMyAdmin.</p>
        </div>
    </div>
    <div class="button-row">
        <a class="button secondary" href="<?php echo BASE_URL; ?>">Go home</a>
    </div>
</main>
<?php include __DIR__ . '/../view/footer.php'; ?>
