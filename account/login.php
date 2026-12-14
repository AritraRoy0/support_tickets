<?php
$errors = $errors ?? [];
$login_error = $login_error ?? '';

$page_title = 'Log In';
$active_nav = 'login';
include '../view/header.php';
?>
<main id="main" class="container container-narrow">
    <div class="auth-wrap">
        <div class="page-heading">
            <h1>Log in</h1>
            <p class="lead">Staff and registered users can log in to edit or delete tickets.
                You don't need an account to <a href="<?php echo BASE_URL; ?>tickets/?action=show_add_form">submit a ticket</a>.</p>
        </div>

        <?php if ($login_error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
                <p><strong><?php echo htmlspecialchars($login_error); ?></strong></p>
            </div>
        <?php endif; ?>

        <form class="card form-card" action="." method="post" novalidate>
            <input type="hidden" name="action" value="login">

            <div class="field auth-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" autocomplete="username" autofocus
                    value="<?php echo htmlspecialchars($email); ?>"
                    <?php echo isset($errors['email']) ? 'class="has-error" aria-invalid="true" aria-describedby="email-error"' : ''; ?>>
                <?php if (isset($errors['email'])): ?>
                    <p class="field-error" id="email-error"><?php echo htmlspecialchars($errors['email']); ?></p>
                <?php endif; ?>
            </div>

            <div class="field auth-field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="current-password"
                    <?php echo isset($errors['password']) ? 'class="has-error" aria-invalid="true" aria-describedby="password-error"' : ''; ?>>
                <?php if (isset($errors['password'])): ?>
                    <p class="field-error" id="password-error"><?php echo htmlspecialchars($errors['password']); ?></p>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <a class="button secondary" href="<?php echo BASE_URL; ?>">Cancel</a>
                <button type="submit" class="button">Log In</button>
            </div>
        </form>
    </div>
</main>
<?php include '../view/footer.php'; ?>
