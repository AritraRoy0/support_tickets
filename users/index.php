<?php
// CONTROLLER for managing user accounts. Every action is admin-only.
require('../util/auth.php');
require('../model/database.php');
require('../model/user_db.php');

require_admin();   // guests -> login page, non-admins -> home page

const NAME_MAX = 50;
const EMAIL_MAX = 100;
const PASSWORD_MIN = 8;

/** Server-side validation for the Add User form. */
function validate_new_user($first_name, $last_name, $email, $password, $confirm, $role) {
    $errors = [];

    if ($first_name === '') {
        $errors['first_name'] = 'Enter a first name.';
    } else if (mb_strlen($first_name) > NAME_MAX) {
        $errors['first_name'] = 'First name must be ' . NAME_MAX . ' characters or less.';
    }

    if ($last_name === '') {
        $errors['last_name'] = 'Enter a last name.';
    } else if (mb_strlen($last_name) > NAME_MAX) {
        $errors['last_name'] = 'Last name must be ' . NAME_MAX . ' characters or less.';
    }

    if ($email === '') {
        $errors['email'] = 'Enter an email address.';
    } else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address, like name@helpdesk.test.';
    } else if (mb_strlen($email) > EMAIL_MAX) {
        $errors['email'] = 'Email must be ' . EMAIL_MAX . ' characters or less.';
    } else if (get_user_by_email($email) !== false) {
        // The email column is UNIQUE, so check first and show a friendly message
        $errors['email'] = 'An account with that email already exists.';
    }

    if (mb_strlen($password) < PASSWORD_MIN) {
        $errors['password'] = 'Password must be at least ' . PASSWORD_MIN . ' characters.';
    }
    if ($confirm !== $password) {
        $errors['confirm_password'] = 'The two passwords don\'t match.';
    }

    if (!in_array($role, get_roles(), true)) {
        $errors['role'] = 'Choose a role.';
    }

    return $errors;
}

// Get the action: check POST first (form submits), then GET (links)
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'list_users';   // default action
    }
}

if ($action == 'list_users') {
    $users = get_users_with_ticket_counts();
    $roles = get_roles();
    include('user_list.php');

} else if ($action == 'show_add_form') {
    $roles = get_roles();
    include('user_form.php');

} else if ($action == 'add_user') {
    $first_name = trim(filter_input(INPUT_POST, 'first_name') ?? '');
    $last_name = trim(filter_input(INPUT_POST, 'last_name') ?? '');
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $password = filter_input(INPUT_POST, 'password') ?? '';
    $confirm = filter_input(INPUT_POST, 'confirm_password') ?? '';
    $role = filter_input(INPUT_POST, 'role');

    $roles = get_roles();
    $errors = validate_new_user($first_name, $last_name, $email, $password, $confirm, $role);

    if (!empty($errors)) {
        include('user_form.php');
    } else {
        add_user($first_name, $last_name, $email, $password, $role);
        set_flash('success', $first_name . ' ' . $last_name . ' was added as ' .
            ($role === 'admin' ? 'an admin.' : 'a ' . $role . '.'));
        header('Location: .');
        exit();
    }

} else if ($action == 'update_role') {
    // Changing a role changes data, so it only happens from a POST form
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $role = filter_input(INPUT_POST, 'role');
    $user = $user_id ? get_user($user_id) : false;

    if ($user === false) {
        set_flash('error', 'That user no longer exists.');
    } else if ($user['user_id'] == current_user()['user_id']) {
        // Stops an admin from removing their own admin privileges by mistake
        set_flash('error', 'You can\'t change your own role. Ask another admin to do it.');
    } else if (!in_array($role, get_roles(), true)) {
        set_flash('error', 'Choose a valid role.');
    } else {
        update_user_role($user_id, $role);
        set_flash('success', $user['first_name'] . ' ' . $user['last_name'] . ' is now ' .
            ($role === 'admin' ? 'an admin.' : 'a ' . $role . '.'));
    }
    header('Location: .');
    exit();

} else {
    http_response_code(404);
    $error_title = 'Page not found';
    $error_detail = 'Unknown action: ' . $action;
    include('../errors/not_found.php');
}
