<?php
// Starts the PHP session and provides small login helper functions.
// Every controller requires this file BEFORE any HTML is sent, because
// session_start() and header() only work before output begins.

require_once __DIR__ . '/../view/helpers.php';   // for BASE_URL

if (session_status() === PHP_SESSION_NONE) {
    // httponly: JavaScript can't read the session cookie
    // samesite=Lax: the cookie isn't sent with form posts from other sites
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/** True when someone has logged in during this session. */
function is_logged_in() {
    return isset($_SESSION['user']);
}

/** The logged-in user's info (user_id, first_name, last_name, email, role), or null. */
function current_user() {
    return $_SESSION['user'] ?? null;
}

/**
 * Stop here and send the visitor to the login page if they aren't logged in.
 * Controllers call this at the top of every action that edits or deletes.
 */
function require_login() {
    if (is_logged_in()) {
        return;
    }
    // Remember the page they wanted so we can send them back after login
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
    }
    set_flash('error', 'Please log in to edit or delete tickets.');
    header('Location: ' . BASE_URL . 'account/');
    exit();
}

/** True when the logged-in user has the admin role. */
function is_admin() {
    return is_logged_in() && $_SESSION['user']['role'] === 'admin';
}

/**
 * Only admins may continue. Guests go to the login page; logged-in
 * users without admin privileges are sent home with an error message.
 */
function require_admin() {
    require_login();
    if (is_admin()) {
        return;
    }
    set_flash('error', 'Only admins can manage user accounts.');
    header('Location: ' . BASE_URL);
    exit();
}

/** Save a one-time message to show on the next page (e.g. after a redirect). */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Get the one-time message and remove it so it only shows once. */
function get_flash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
