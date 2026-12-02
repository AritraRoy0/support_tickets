<?php
$page_title = $error_title;
include __DIR__ . '/../view/header.php';
?>
<main id="main" class="container container-narrow">
    <div class="card empty-state">
        <p class="error-code">404</p>
        <h1><?php echo htmlspecialchars($error_title); ?></h1>
        <p><?php echo htmlspecialchars($error_detail); ?></p>
        <div class="button-row center">
            <a class="button" href="<?php echo BASE_URL; ?>tickets/">View all tickets</a>
            <a class="button secondary" href="<?php echo BASE_URL; ?>">Go home</a>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../view/footer.php'; ?>
