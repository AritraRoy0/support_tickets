<?php
// CONTROLLER for the tickets pages.
require('../util/auth.php');
require('../model/database.php');
require('../model/user_db.php');
require('../model/category_db.php');
require('../model/ticket_db.php');
require('../util/upload.php');

// Limits used by both the validation code and the form
const TITLE_MAX = 150;
const DESCRIPTION_MIN = 10;
const DESCRIPTION_MAX = 2000;

/**
 * Server-side validation shared by the add and edit forms.
 * Errors are keyed by field name so the form can show each message
 * right next to the field it belongs to.
 */
function validate_ticket($title, $category_id, $priority, $description) {
    $errors = [];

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

    if (!in_array($priority, get_priorities(), true)) {
        $errors['priority'] = 'Choose a priority.';
    }

    if ($description === '') {
        $errors['description'] = 'Describe the problem.';
    } else if (mb_strlen($description) < DESCRIPTION_MIN) {
        $errors['description'] = 'Description must be at least ' . DESCRIPTION_MIN . ' characters.';
    } else if (mb_strlen($description) > DESCRIPTION_MAX) {
        $errors['description'] = 'Description must be ' . DESCRIPTION_MAX . ' characters or less.';
    }

    return $errors;
}

/** Show the 404 page for a ticket that doesn't exist. */
function show_ticket_not_found() {
    http_response_code(404);
    $error_title = 'Ticket not found';
    $error_detail = 'There is no ticket with that number. It may have been deleted.';
    include('../errors/not_found.php');
}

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
        show_ticket_not_found();
    } else {
        $comments = get_ticket_comments($ticket_id);
        // ?added=1 is set when we redirect here right after saving a new ticket
        $just_added = filter_input(INPUT_GET, 'added') === '1';
        include('ticket_view.php');
    }

} else if ($action == 'show_add_form') {
    // Anyone can submit a ticket, logged in or not
    $form_mode = 'add';
    $users = get_users();
    $categories = get_categories();
    $priorities = get_priorities();
    include('ticket_form.php');

} else if ($action == 'add_ticket') {
    // Get the form data
    $title = trim(filter_input(INPUT_POST, 'title') ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $priority = filter_input(INPUT_POST, 'priority');
    $description = trim(filter_input(INPUT_POST, 'description') ?? '');

    // A logged-in user always submits as themselves (taken from the session).
    // A guest picks their name from the list on the form.
    if (is_logged_in()) {
        $user_id = current_user()['user_id'];
    } else {
        $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    }

    // The form needs these again if we have to redisplay it
    $form_mode = 'add';
    $users = get_users();
    $categories = get_categories();
    $priorities = get_priorities();

    $errors = validate_ticket($title, $category_id, $priority, $description);

    // The submitter must be a real row in the users table
    $submitter = $user_id ? get_user($user_id) : false;
    if ($submitter === false) {
        // Put this error first so it matches the order of the form fields
        $errors = ['user_id' => 'Choose who is submitting the ticket.'] + $errors;
    }

    // Optional screenshot: check it now, but only save it once everything is valid
    $upload = check_image_upload('attachment');
    if ($upload['status'] === 'error') {
        $errors['attachment'] = $upload['message'];
    }

    if (!empty($errors)) {
        // Show the form again with the user's input and the error messages
        include('ticket_form.php');
    } else {
        $attachment = $upload['status'] === 'ok' ? save_image_upload($upload) : null;

        // INSERT the ticket, then redirect (Post/Redirect/Get) so that
        // refreshing the confirmation page can't submit the ticket twice
        $ticket_id = add_ticket($user_id, $category_id, $title, $description, $priority, $attachment);
        header('Location: .?action=view_ticket&ticket_id=' . urlencode($ticket_id) . '&added=1');
        exit();
    }

} else if ($action == 'show_edit_form') {
    require_login();   // guests are sent to the login page

    $ticket_id = filter_input(INPUT_GET, 'ticket_id', FILTER_VALIDATE_INT);
    $ticket = $ticket_id ? get_ticket($ticket_id) : false;

    if ($ticket === false) {
        show_ticket_not_found();
    } else {
        // Fill the form with the ticket's current values from the database
        $title = $ticket['title'];
        $category_id = $ticket['category_id'];
        $priority = $ticket['priority'];
        $description = $ticket['description'];
        $status = $ticket['status'];
        $assigned_to = $ticket['assigned_to_id'];

        $form_mode = 'edit';
        $categories = get_categories();
        $priorities = get_priorities();
        $statuses = get_statuses();
        $technicians = get_technicians();
        include('ticket_form.php');
    }

} else if ($action == 'update_ticket') {
    require_login();

    $ticket_id = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);
    $ticket = $ticket_id ? get_ticket($ticket_id) : false;

    if ($ticket === false) {
        show_ticket_not_found();
    } else {
        // Get the form data
        $title = trim(filter_input(INPUT_POST, 'title') ?? '');
        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $priority = filter_input(INPUT_POST, 'priority');
        $description = trim(filter_input(INPUT_POST, 'description') ?? '');
        $status = filter_input(INPUT_POST, 'status');
        $assigned_to = filter_input(INPUT_POST, 'assigned_to');   // '' means Unassigned

        $form_mode = 'edit';
        $categories = get_categories();
        $priorities = get_priorities();
        $statuses = get_statuses();
        $technicians = get_technicians();

        $errors = validate_ticket($title, $category_id, $priority, $description);

        if (!in_array($status, $statuses, true)) {
            $errors['status'] = 'Choose a status.';
        }

        // Assigned to must be empty or the ID of a technician/admin
        if ($assigned_to === '' || $assigned_to === null) {
            $assigned_to = null;
        } else {
            $technician_ids = array_column($technicians, 'user_id');
            $assigned_to = filter_var($assigned_to, FILTER_VALIDATE_INT);
            if (!in_array($assigned_to, $technician_ids)) {
                $errors['assigned_to'] = 'Choose a technician from the list, or Unassigned.';
            }
        }

        // Screenshot: keep the current one, remove it, or replace it with a new upload
        $remove_attachment = filter_input(INPUT_POST, 'remove_attachment') === '1';
        $upload = check_image_upload('attachment');
        if ($upload['status'] === 'error') {
            $errors['attachment'] = $upload['message'];
        }

        if (!empty($errors)) {
            include('ticket_form.php');
        } else {
            $old_attachment = $ticket['attachment'];
            $attachment = $old_attachment;
            if ($upload['status'] === 'ok') {
                $attachment = save_image_upload($upload);
            } else if ($remove_attachment) {
                $attachment = null;
            }

            update_ticket($ticket_id, $category_id, $title, $description,
                          $priority, $status, $assigned_to, $attachment);

            // Delete the old image file only after the database was updated
            if ($old_attachment !== $attachment) {
                delete_image_upload($old_attachment);
            }
            set_flash('success', 'Ticket #' . $ticket_id . ' was updated.');
            header('Location: .?action=view_ticket&ticket_id=' . urlencode($ticket_id));
            exit();
        }
    }

} else if ($action == 'delete_ticket') {
    require_login();

    // Deleting changes data, so it only happens from a POST form, never a link
    $ticket_id = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);
    $ticket = $ticket_id ? get_ticket($ticket_id) : false;

    if ($ticket === false) {
        show_ticket_not_found();
    } else {
        delete_ticket($ticket_id);
        delete_image_upload($ticket['attachment']);   // remove its screenshot file too
        set_flash('success', 'Ticket #' . $ticket_id . ' "' . $ticket['title'] . '" was deleted.');
        header('Location: .');
        exit();
    }

} else {
    http_response_code(404);
    $error_title = 'Page not found';
    $error_detail = 'Unknown action: ' . $action;
    include('../errors/not_found.php');
}
