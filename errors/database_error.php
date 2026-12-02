<?php
$page_title = 'Database Error';
include __DIR__ . '/../view/header.php';
?>
<main id="main" class="container container-narrow">
    <div class="page-heading">
        <h1>Database error</h1>
    </div>
    <div class="alert alert-error" role="alert">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
        <div>
            <p><strong>The site couldn't connect to the database.</strong></p>
            <p>Make sure MySQL is running in the XAMPP Control Panel and that
                <strong>database.sql</strong> has been imported in phpMyAdmin.</p>
            <p class="error-detail">Error message: <?php echo htmlspecialchars($error_message); ?></p>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../view/footer.php'; ?>
