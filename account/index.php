<?php
// CONTROLLER for logging in and out.
require('../util/auth.php');
require('../model/database.php');
require('../model/user_db.php');

// Get the action: check POST first (form submits), then GET (links)
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'show_login';   // default action
    }
}

if ($action == 'show_login') {
    // Already logged in? There's nothing to do here.
    if (is_logged_in()) {
        header('Location: ' . BASE_URL . 'tickets/');
        exit();
    }
    $email = '';
    $errors = [];
    include('login.php');

} else if ($action == 'login') {
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $password = filter_input(INPUT_POST, 'password') ?? '';

    // Server-side validation of the login form
    $errors = [];
    if ($email === '') {
        $errors['email'] = 'Enter your email address.';
    } else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address, like name@helpdesk.test.';
    }
    if ($password === '') {
        $errors['password'] = 'Enter your password.';
    }

    if (empty($errors)) {
        $user = get_user_by_email($email);

        // password_verify() hashes the typed password the same way and compares.
        // The message is the same whether the email or the password was wrong,
        // so the form doesn't reveal which emails have accounts.
        if ($user === false || !password_verify($password, $user['password_hash'])) {
            $login_error = 'That email and password combination is incorrect.';
        } else {
            // New session ID on login prevents session-fixation attacks
            session_regenerate_id(true);

            // Store who is logged in (never the password hash)
            $_SESSION['user'] = [
                'user_id'    => $user['user_id'],
                'first_name' => $user['first_name'],
                'last_name'  => $user['last_name'],
                'email'      => $user['email'],
                'role'       => $user['role'],
            ];

            // Go back to the page they were trying to reach, if it's on this site
            $return_to = $_SESSION['return_to'] ?? '';
            unset($_SESSION['return_to']);
            if (strpos($return_to, BASE_URL) !== 0) {
                $return_to = BASE_URL . 'tickets/';
            }

            set_flash('success', 'Welcome back, ' . $user['first_name'] . '! You can now edit and delete tickets.');
            header('Location: ' . $return_to);
            exit();
        }
    }
    include('login.php');

} else if ($action == 'logout') {
    // Clear everything stored in the session, then switch to a fresh
    // session ID so the old one can't be reused.
    $_SESSION = [];
    session_regenerate_id(true);

    set_flash('success', 'You have been logged out.');
    header('Location: ' . BASE_URL);
    exit();

} else {
    http_response_code(404);
    $error_title = 'Page not found';
    $error_detail = 'Unknown action: ' . $action;
    include('../errors/not_found.php');
}
