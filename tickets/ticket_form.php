<?php
// This one view is used for both adding and editing a ticket.
// The controller sets $form_mode to 'add' or 'edit'.
$is_edit = ($form_mode ?? 'add') === 'edit';

// Default values for the first time the form loads
$user_id = $user_id ?? '';
$title = $title ?? '';
$category_id = $category_id ?? '';
$errors = $errors ?? [];
$priority = $priority ?? (empty($errors) ? 'Medium' : '');
$description = $description ?? '';
$status = $status ?? '';
$assigned_to = $assigned_to ?? '';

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

if ($is_edit) {
    $page_title = 'Edit Ticket #' . $ticket['ticket_id'];
    $active_nav = 'tickets';
} else {
    $page_title = 'New Ticket';
    $active_nav = 'new';
}
include '../view/header.php';
?>
<main id="main" class="container container-narrow">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo BASE_URL; ?>">Home</a> <span aria-hidden="true">/</span>
        <a href=".">Tickets</a> <span aria-hidden="true">/</span>
        <?php if ($is_edit): ?>
            <a href="?action=view_ticket&amp;ticket_id=<?php echo $ticket['ticket_id']; ?>">#<?php echo $ticket['ticket_id']; ?></a> <span aria-hidden="true">/</span>
            <span aria-current="page">Edit</span>
        <?php else: ?>
            <span aria-current="page">New ticket</span>
        <?php endif; ?>
    </nav>

    <div class="page-heading">
        <?php if ($is_edit): ?>
            <h1>Edit ticket #<?php echo $ticket['ticket_id']; ?></h1>
            <p class="lead">Update the ticket's details, status or assigned technician. Fields marked
                <span class="req" aria-hidden="true">*</span> are required.</p>
        <?php else: ?>
            <h1>Submit a new ticket</h1>
            <p class="lead">Tell us what's wrong and a technician will follow up. Fields marked
                <span class="req" aria-hidden="true">*</span> are required.</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" id="error-summary">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
            <div>
                <p><strong><?php echo $is_edit ? 'Your changes weren\'t saved.' : 'Your ticket wasn\'t saved.'; ?> Please fix <?php echo count($errors) == 1 ? 'this problem' : 'these ' . count($errors) . ' problems'; ?>:</strong></p>
                <ul>
                    <?php foreach ($errors as $field => $error): ?>
                        <li><a href="#<?php echo $field; ?>"><?php echo htmlspecialchars($error); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- enctype="multipart/form-data" is required for the file upload to be sent -->
    <form class="card form-card" action="." method="post" enctype="multipart/form-data" id="ticket-form">
        <?php if ($is_edit): ?>
            <input type="hidden" name="action" value="update_ticket">
            <input type="hidden" name="ticket_id" value="<?php echo $ticket['ticket_id']; ?>">
        <?php else: ?>
            <input type="hidden" name="action" value="add_ticket">
        <?php endif; ?>

        <div class="form-grid">
            <?php if ($is_edit): ?>
                <!-- The submitter can't be changed when editing -->
                <div class="field">
                    <span class="label">Submitted by</span>
                    <p class="readonly-value"><?php echo htmlspecialchars($ticket['submitted_by']); ?></p>
                </div>
            <?php elseif (is_logged_in()): ?>
                <!-- Logged in: the ticket is submitted as the session user -->
                <div class="field">
                    <span class="label">Submitted by</span>
                    <p class="readonly-value"><?php echo htmlspecialchars(current_user()['first_name'] . ' ' . current_user()['last_name']); ?>
                        <span class="muted">(you)</span></p>
                    <?php field_error('user_id', $errors); ?>
                </div>
            <?php else: ?>
            <div class="field">
                <label for="user_id">Submitted by <span class="req" aria-hidden="true">*</span></label>
                <select name="user_id" id="user_id" required<?php echo field_error_attrs('user_id', $errors); ?>>
                    <option value="">Select a person&hellip;</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?php echo $u['user_id']; ?>" <?php echo $u['user_id'] == $user_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name'] . ' (' . ucfirst($u['role']) . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php field_error('user_id', $errors); ?>
            </div>
            <?php endif; ?>

            <div class="field">
                <label for="category_id">Category <span class="req" aria-hidden="true">*</span></label>
                <select name="category_id" id="category_id" required<?php echo field_error_attrs('category_id', $errors); ?>>
                    <option value="">Select a category&hellip;</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo $cat['category_id'] == $category_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name'] . ' — ' . $cat['description']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php field_error('category_id', $errors); ?>
            </div>

            <div class="field field-full">
                <label for="title">Title <span class="req" aria-hidden="true">*</span></label>
                <input type="text" name="title" id="title" maxlength="<?php echo TITLE_MAX; ?>" required
                    placeholder="e.g. Laptop won't connect to campus Wi-Fi" data-counter
                    value="<?php echo htmlspecialchars($title); ?>" <?php echo field_error_attrs('title', $errors); ?>>
                <div class="field-meta">
                    <?php field_error('title', $errors); ?>
                    <span class="counter" aria-live="polite"></span>
                </div>
            </div>

            <fieldset class="field field-full" id="priority">
                <legend>Priority <span class="req" aria-hidden="true">*</span></legend>
                <div class="pill-group<?php echo isset($errors['priority']) ? ' has-error' : ''; ?>">
                    <?php foreach ($priorities as $pri): ?>
                        <label class="pill priority-<?php echo css_slug($pri); ?>">
                            <input type="radio" name="priority" value="<?php echo htmlspecialchars($pri); ?>" required
                                <?php echo $pri === $priority ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars($pri); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <p class="hint">Use <strong>Urgent</strong> only when you can't work at all.</p>
                <?php field_error('priority', $errors); ?>
            </fieldset>

            <?php if ($is_edit): ?>
                <div class="field">
                    <label for="status">Status <span class="req" aria-hidden="true">*</span></label>
                    <select name="status" id="status" required<?php echo field_error_attrs('status', $errors); ?>>
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?php echo htmlspecialchars($s); ?>" <?php echo $s === $status ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php field_error('status', $errors); ?>
                </div>

                <div class="field">
                    <label for="assigned_to">Assigned to</label>
                    <select name="assigned_to" id="assigned_to"<?php echo field_error_attrs('assigned_to', $errors); ?>>
                        <option value="">Unassigned</option>
                        <?php foreach ($technicians as $tech): ?>
                            <option value="<?php echo $tech['user_id']; ?>" <?php echo $tech['user_id'] == $assigned_to ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($tech['first_name'] . ' ' . $tech['last_name'] . ' (' . ucfirst($tech['role']) . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php field_error('assigned_to', $errors); ?>
                </div>
            <?php endif; ?>

            <div class="field field-full">
                <label for="description">Description <span class="req" aria-hidden="true">*</span></label>
                <textarea name="description" id="description" rows="6" minlength="<?php echo DESCRIPTION_MIN; ?>"
                    maxlength="<?php echo DESCRIPTION_MAX; ?>" required data-counter
                    placeholder="What happened? Where are you? What have you already tried?" <?php echo field_error_attrs('description', $errors); ?>><?php echo htmlspecialchars($description); ?></textarea>
                <div class="field-meta">
                    <?php if (isset($errors['description'])): ?>
                        <?php field_error('description', $errors); ?>
                    <?php else: ?>
                        <p class="hint">At least <?php echo DESCRIPTION_MIN; ?> characters.</p>
                    <?php endif; ?>
                    <span class="counter" aria-live="polite"></span>
                </div>
            </div>

            <div class="field field-full">
                <label for="attachment">Screenshot <span class="muted">(optional)</span></label>
                <?php if ($is_edit && $ticket['attachment']): ?>
                    <div class="current-attachment">
                        <img src="<?php echo BASE_URL . 'uploads/' . htmlspecialchars($ticket['attachment']); ?>"
                            alt="Current screenshot for ticket #<?php echo $ticket['ticket_id']; ?>">
                        <label class="checkbox">
                            <input type="checkbox" name="remove_attachment" value="1">
                            Remove this screenshot
                        </label>
                    </div>
                <?php endif; ?>
                <input type="hidden" name="MAX_FILE_SIZE" value="<?php echo UPLOAD_MAX_BYTES; ?>">
                <input type="file" name="attachment" id="attachment"
                    accept="image/jpeg,image/png,image/gif,image/webp"<?php echo field_error_attrs('attachment', $errors); ?>>
                <p class="hint">
                    JPG, PNG, GIF or WebP, up to 2 MB.
                    <?php echo ($is_edit && $ticket['attachment']) ? 'Choosing a new image replaces the current one.' : 'A picture of the error message helps a lot.'; ?>
                    <?php if (!empty($errors)): ?>
                        <strong>If you chose an image, please choose it again.</strong>
                    <?php endif; ?>
                </p>
                <?php field_error('attachment', $errors); ?>
            </div>
        </div>

        <div class="form-actions">
            <?php if ($is_edit): ?>
                <a class="button secondary" href="?action=view_ticket&amp;ticket_id=<?php echo $ticket['ticket_id']; ?>">Cancel</a>
                <button type="submit" class="button" id="submit-button">Save Changes</button>
            <?php else: ?>
                <a class="button secondary" href=".">Cancel</a>
                <button type="submit" class="button" id="submit-button">Submit Ticket</button>
            <?php endif; ?>
        </div>
    </form>
</main>

<script>
    // Live character counters for fields marked with data-counter
    document.querySelectorAll('[data-counter]').forEach(function (field) {
        var counter = field.parentElement.querySelector('.counter');
        var max = field.getAttribute('maxlength');
        function update() {
            counter.textContent = field.value.length + ' / ' + max;
            counter.classList.toggle('near-limit', field.value.length > max * 0.9);
        }
        field.addEventListener('input', update);
        update();
    });

    // Clear a field's error styling as soon as the user changes it
    document.querySelectorAll('.has-error').forEach(function (el) {
        el.addEventListener('input', function () { el.classList.remove('has-error'); });
        el.addEventListener('change', function () { el.classList.remove('has-error'); });
    });

    // Prevent double submits while the request is in flight
    document.getElementById('ticket-form').addEventListener('submit', function () {
        var button = document.getElementById('submit-button');
        button.disabled = true;
        button.textContent = <?php echo $is_edit ? "'Saving…'" : "'Submitting…'"; ?>;
    });

    // Move focus to the error summary so screen readers announce it
    var summary = document.getElementById('error-summary');
    if (summary) { summary.focus(); }
</script>
<?php include '../view/footer.php'; ?>
