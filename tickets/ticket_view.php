<?php
$page_title = 'Ticket #' . $ticket['ticket_id'];
$active_nav = 'tickets';
include '../view/header.php';
?>
<main id="main" class="container container-narrow">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo BASE_URL; ?>">Home</a> <span aria-hidden="true">/</span>
        <a href=".">Tickets</a> <span aria-hidden="true">/</span>
        <span aria-current="page">#<?php echo $ticket['ticket_id']; ?></span>
    </nav>

    <?php if ($just_added): ?>
        <div class="alert alert-success" role="status">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M8 12.5l2.5 2.5L16 9.5" /></svg>
            <div>
                <p><strong>Ticket #<?php echo $ticket['ticket_id']; ?> was submitted.</strong></p>
                <p>Thanks, <?php echo htmlspecialchars($ticket['submitted_by']); ?>! Your ticket has been saved to the
                    database and is now in the queue. The details below were loaded back from the database.</p>
            </div>
        </div>
    <?php endif; ?>

    <article class="card ticket-detail">
        <header class="ticket-detail-header">
            <div class="ticket-detail-badges">
                <span class="ticket-id">#<?php echo $ticket['ticket_id']; ?></span>
                <span class="badge status-<?php echo css_slug($ticket['status']); ?>"><?php echo htmlspecialchars($ticket['status']); ?></span>
                <span class="badge priority-<?php echo css_slug($ticket['priority']); ?>"><?php echo htmlspecialchars($ticket['priority']); ?> priority</span>
            </div>
            <h1><?php echo htmlspecialchars($ticket['title']); ?></h1>
        </header>

        <dl class="detail-grid">
            <div>
                <dt>Submitted by</dt>
                <dd><?php echo htmlspecialchars($ticket['submitted_by']); ?>
                    <span class="muted block"><?php echo htmlspecialchars($ticket['submitter_email']); ?></span></dd>
            </div>
            <div>
                <dt>Category</dt>
                <dd><?php echo htmlspecialchars($ticket['category_name']); ?></dd>
            </div>
            <div>
                <dt>Assigned to</dt>
                <dd><?php echo $ticket['assigned_to'] ? htmlspecialchars($ticket['assigned_to']) : '<span class="muted">Not yet assigned</span>'; ?></dd>
            </div>
            <div>
                <dt>Created</dt>
                <dd><?php echo format_datetime($ticket['created_at']); ?></dd>
            </div>
        </dl>

        <section class="ticket-description">
            <h2>Description</h2>
            <p><?php echo nl2br(htmlspecialchars($ticket['description'])); ?></p>
        </section>

        <?php if ($ticket['attachment']): ?>
            <!-- The uploaded image; the file name comes from the tickets.attachment column -->
            <section class="ticket-attachment">
                <h2>Screenshot</h2>
                <?php $image_url = BASE_URL . 'uploads/' . htmlspecialchars($ticket['attachment']); ?>
                <a href="<?php echo $image_url; ?>" target="_blank" rel="noopener">
                    <img src="<?php echo $image_url; ?>" alt="Screenshot attached to ticket #<?php echo $ticket['ticket_id']; ?>">
                </a>
                <p class="hint">Click the image to open it full size.</p>
            </section>
        <?php endif; ?>
    </article>

    <section class="card" aria-labelledby="activity-heading">
        <div class="card-header">
            <h2 id="activity-heading">Activity</h2>
            <span class="muted"><?php echo count($comments); ?> update<?php echo count($comments) == 1 ? '' : 's'; ?></span>
        </div>
        <?php if (empty($comments)): ?>
            <p class="muted">No updates yet. A technician will add notes here as they work on the ticket.</p>
        <?php else: ?>
            <ol class="timeline">
                <?php foreach ($comments as $comment): ?>
                    <li>
                        <span class="avatar role-<?php echo css_slug($comment['role']); ?>" aria-hidden="true"><?php echo htmlspecialchars(initials($comment['author'])); ?></span>
                        <div>
                            <p class="timeline-meta">
                                <strong><?php echo htmlspecialchars($comment['author']); ?></strong>
                                <span class="muted"><?php echo htmlspecialchars(ucfirst($comment['role'])); ?> &middot; <?php echo format_datetime($comment['created_at']); ?></span>
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>

    <div class="button-row">
        <?php if ($just_added): ?>
            <a class="button" href="?action=show_add_form">Submit another ticket</a>
        <?php endif; ?>
        <a class="button secondary" href=".">&larr; Back to all tickets</a>

        <?php if (is_logged_in()): ?>
            <!-- Only logged-in users see Edit and Delete (the controller checks too) -->
            <span class="button-row-end">
                <a class="button secondary" href="?action=show_edit_form&amp;ticket_id=<?php echo $ticket['ticket_id']; ?>">Edit ticket</a>
                <form action="." method="post" class="inline-form"
                    onsubmit="return confirm('Delete ticket #<?php echo $ticket['ticket_id']; ?>? This also deletes its activity and cannot be undone.');">
                    <input type="hidden" name="action" value="delete_ticket">
                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['ticket_id']; ?>">
                    <button type="submit" class="button danger">Delete ticket</button>
                </form>
            </span>
        <?php else: ?>
            <p class="muted button-row-note"><a href="<?php echo BASE_URL; ?>account/">Log in</a> to edit or delete this ticket.</p>
        <?php endif; ?>
    </div>
</main>
<?php include '../view/footer.php'; ?>
