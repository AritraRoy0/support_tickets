<?php
// Default values for the first time the form loads
$first_name = $first_name ?? '';
$last_name = $last_name ?? '';
$email = $email ?? '';
$role = $role ?? 'user';
$errors = $errors ?? [];

/** Print the CSS class and ARIA attributes for a field that has an error. */
function field_error_attrs($field, $errors) {
    if (isset($errors[$field])) {
        return ' class="has-error" aria-invalid="true" aria-describedby="' . $field . '-error"';
    }
    return '';
}

/** Print the error message under a field, if it has one. */
function field_error($field, $errors) {
    if (isset($errors[$field])) {
        echo '<p class="field-error" id="' . $field . '-error">' . htmlspecialchars($errors[$field]) . '</p>';
    }
}

$role_descriptions = [
    'user'       => 'User — can submit, edit and delete tickets',
    'technician' => 'Technician — can also be assigned tickets',
    'admin'      => 'Admin — full access, including adding users and changing roles',
];

$page_title = 'Add User';
$active_nav = 'users';
include '../view/header.php';
?>
<main id="main" class="container container-narrow">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo BASE_URL; ?>">Home</a> <span aria-hidden="true">/</span>
        <a href=".">Users</a> <span aria-hidden="true">/</span>
        <span aria-current="page">Add user</span>
    </nav>

    <div class="page-heading">
        <h1>Add a user</h1>
        <p class="lead">Create a login for a new person. All fields are required.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" id="error-summary">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
            <div>
                <p><strong>The user wasn't added. Please fix <?php echo count($errors) == 1 ? 'this problem' : 'these ' . count($errors) . ' problems'; ?>:</strong></p>
                <ul>
                    <?php foreach ($errors as $field => $error): ?>
                        <li><a href="#<?php echo $field; ?>"><?php echo htmlspecialchars($error); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form class="card form-card" action="." method="post" novalidate>
        <input type="hidden" name="action" value="add_user">

        <div class="form-grid">
            <div class="field">
                <label for="first_name">First name</label>
                <input type="text" name="first_name" id="first_name" maxlength="<?php echo NAME_MAX; ?>" required
                    value="<?php echo htmlspecialchars($first_name); ?>"<?php echo field_error_attrs('first_name', $errors); ?>>
                <?php field_error('first_name', $errors); ?>
            </div>

            <div class="field">
                <label for="last_name">Last name</label>
                <input type="text" name="last_name" id="last_name" maxlength="<?php echo NAME_MAX; ?>" required
                    value="<?php echo htmlspecialchars($last_name); ?>"<?php echo field_error_attrs('last_name', $errors); ?>>
                <?php field_error('last_name', $errors); ?>
            </div>

            <div class="field field-full">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" maxlength="<?php echo EMAIL_MAX; ?>" required autocomplete="off"
                    value="<?php echo htmlspecialchars($email); ?>"<?php echo field_error_attrs('email', $errors); ?>>
                <p class="hint">They'll use this to log in.</p>
                <?php field_error('email', $errors); ?>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" minlength="<?php echo PASSWORD_MIN; ?>" required autocomplete="new-password"<?php echo field_error_attrs('password', $errors); ?>>
                <p class="hint">At least <?php echo PASSWORD_MIN; ?> characters.</p>
                <?php field_error('password', $errors); ?>
            </div>

            <div class="field">
                <label for="confirm_password">Confirm password</label>
                <input type="password" name="confirm_password" id="confirm_password" required autocomplete="new-password"<?php echo field_error_attrs('confirm_password', $errors); ?>>
                <?php field_error('confirm_password', $errors); ?>
            </div>

            <div class="field field-full">
                <label for="role">Role</label>
                <select name="role" id="role" required<?php echo field_error_attrs('role', $errors); ?>>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?php echo $r; ?>" <?php echo $r === $role ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($role_descriptions[$r]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="hint">Choose <strong>Admin</strong> to give this person admin privileges.</p>
                <?php field_error('role', $errors); ?>
            </div>
        </div>

        <div class="form-actions">
            <a class="button secondary" href=".">Cancel</a>
            <button type="submit" class="button">Add User</button>
        </div>
    </form>
</main>

<script>
    // Move focus to the error summary so screen readers announce it
    var summary = document.getElementById('error-summary');
    if (summary) { summary.focus(); }
</script>
<?php include '../view/footer.php'; ?>
