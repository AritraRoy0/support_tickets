<?php
// CONTROLLER for the tickets pages.
require('../model/database.php');
require('../model/user_db.php');
require('../model/category_db.php');
require('../model/ticket_db.php');

// Limits used by both the validation code and the form
const TITLE_MAX = 150;
const DESCRIPTION_MIN = 10;
const DESCRIPTION_MAX = 2000;

// Get the action: check POST first (form submits), then GET (links)
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'list_tickets';   // default action
    }
}

if ($action == 'list_tickets') {
    // Optional filters, e.g. ?category_id=3&status=Open&q=printer
    $category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_GET, 'status');
    $search = trim(filter_input(INPUT_GET, 'q') ?? '');

    $categories = get_categories();
    $statuses = get_statuses();

    // Ignore filter values that don't exist in the database
    $current_category = $category_id ? get_category($category_id) : false;
    if ($current_category === false) {
        $category_id = null;
    }
    if (!in_array($status, $statuses, true)) {
        $status = null;
    }

    $tickets = get_tickets($category_id, $status, $search);
    include('ticket_list.php');

} else if ($action == 'view_ticket') {
    $ticket_id = filter_input(INPUT_GET, 'ticket_id', FILTER_VALIDATE_INT);
    $ticket = $ticket_id ? get_ticket($ticket_id) : false;

    if ($ticket === false) {
        http_response_code(404);
        $error_title = 'Ticket not found';
        $error_detail = 'There is no ticket with that number. It may have been removed.';
        include('../errors/not_found.php');
    } else {
        $comments = get_ticket_comments($ticket_id);
        // ?added=1 is set when we redirect here right after saving a new ticket
        $just_added = filter_input(INPUT_GET, 'added') === '1';
        include('ticket_view.php');
    }

} else if ($action == 'show_add_form') {
    $users = get_users();
    $categories = get_categories();
    $priorities = get_priorities();
    include('ticket_form.php');

} else if ($action == 'add_ticket') {
    // Get the form data
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $priority = filter_input(INPUT_POST, 'priority');
    $description = trim(filter_input(INPUT_POST, 'description') ?? '');

    // The form needs these again if we have to redisplay it
    $users = get_users();
    $categories = get_categories();
    $priorities = get_priorities();

    // Server-side validation. Errors are keyed by field name so the
    // form can show each message right next to the field it belongs to.
    $errors = [];

    // The submitter must be a real row in the users table
    $user = $user_id ? get_user($user_id) : false;
    if ($user === false) {
        $errors['user_id'] = 'Choose who is submitting the ticket.';
    }

    if ($title === '') {
        $errors['title'] = 'Enter a short title for the problem.';
    } else if (mb_strlen($title) > TITLE_MAX) {
        $errors['title'] = 'Title must be ' . TITLE_MAX . ' characters or less.';
    }

    // The category must be a real row in the categories table
    $category = $category_id ? get_category($category_id) : false;
    if ($category === false) {
        $errors['category_id'] = 'Choose a category.';
    }

    if (!in_array($priority, $priorities, true)) {
        $errors['priority'] = 'Choose a priority.';
    }

    if ($description === '') {
        $errors['description'] = 'Describe the problem.';
    } else if (mb_strlen($description) < DESCRIPTION_MIN) {
        $errors['description'] = 'Description must be at least ' . DESCRIPTION_MIN . ' characters.';
    } else if (mb_strlen($description) > DESCRIPTION_MAX) {
        $errors['description'] = 'Description must be ' . DESCRIPTION_MAX . ' characters or less.';
    }

    if (!empty($errors)) {
        // Show the form again with the user's input and the error messages
        include('ticket_form.php');
    } else {
        // INSERT the ticket, then redirect (Post/Redirect/Get) so that
        // refreshing the confirmation page can't submit the ticket twice
        $ticket_id = add_ticket($user_id, $category_id, $title, $description, $priority);
        header('Location: .?action=view_ticket&ticket_id=' . urlencode($ticket_id) . '&added=1');
        exit();
    }

} else {
    http_response_code(404);
    $error_title = 'Page not found';
    $error_detail = 'Unknown action: ' . $action;
    include('../errors/not_found.php');
}
