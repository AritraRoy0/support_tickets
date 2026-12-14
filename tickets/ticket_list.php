<?php
/** Build a list-page URL that keeps the current filters but changes one. */
function list_url($changes) {
    global $category_id, $status, $search;
    $params = array_merge(
        ['category_id' => $category_id, 'status' => $status, 'q' => $search],
        $changes
    );
    $params = array_filter($params, function ($v) { return $v !== null && $v !== ''; });
    return '.' . (empty($params) ? '' : '?' . htmlspecialchars(http_build_query($params)));
}

$is_filtered = $category_id || $status || $search !== '';

$page_title = 'All Tickets';
$active_nav = 'tickets';
include '../view/header.php';
?>
<main id="main" class="container">
    <div class="page-heading with-action">
        <div>
            <h1>
                <?php if ($current_category): ?>
                    <?php echo htmlspecialchars($current_category['category_name']); ?> tickets
                <?php else: ?>
                    All tickets
                <?php endif; ?>
            </h1>
            <p class="lead">Every support request saved in the help desk database.</p>
        </div>
        <a class="button" href="?action=show_add_form">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            New Ticket
        </a>
    </div>

    <div class="card toolbar">
        <!-- Search: runs SELECT ... WHERE title LIKE :search -->
        <form class="search-form" action="." method="get" role="search">
            <?php if ($category_id): ?>
                <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
            <?php endif; ?>
            <?php if ($status): ?>
                <input type="hidden" name="status" value="<?php echo htmlspecialchars($status); ?>">
            <?php endif; ?>
            <label for="q" class="visually-hidden">Search tickets</label>
            <div class="search-box">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M20 20l-3.5-3.5" /></svg>
                <input type="search" name="q" id="q" placeholder="Search titles and descriptions…"
                    value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="button secondary">Search</button>
        </form>

        <!-- Category filter: each link runs SELECT ... WHERE category_id = :category_id -->
        <div class="filter-row">
            <span class="filter-label">Category</span>
            <div class="chips">
                <a href="<?php echo list_url(['category_id' => null]); ?>" class="chip<?php echo $category_id ? '' : ' active'; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?php echo list_url(['category_id' => $cat['category_id']]); ?>"
                        class="chip<?php echo $category_id == $cat['category_id'] ? ' active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="filter-row">
            <span class="filter-label">Status</span>
            <div class="chips">
                <a href="<?php echo list_url(['status' => null]); ?>" class="chip<?php echo $status ? '' : ' active'; ?>">Any</a>
                <?php foreach ($statuses as $s): ?>
                    <a href="<?php echo list_url(['status' => $s]); ?>"
                        class="chip<?php echo $status === $s ? ' active' : ''; ?>">
                        <span class="dot status-<?php echo css_slug($s); ?>"></span><?php echo htmlspecialchars($s); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="results-bar">
        <p>
            Showing <strong><?php echo count($tickets); ?></strong> ticket<?php echo count($tickets) == 1 ? '' : 's'; ?>
            <?php if ($search !== ''): ?>
                matching &ldquo;<?php echo htmlspecialchars($search); ?>&rdquo;
            <?php endif; ?>
        </p>
        <?php if ($is_filtered): ?>
            <a class="link-arrow" href=".">Clear filters &times;</a>
        <?php endif; ?>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="card empty-state">
            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M20 20l-3.5-3.5" /></svg>
            <h2>No tickets found</h2>
            <p>
                <?php if ($is_filtered): ?>
                    Try a different search or <a href=".">clear the filters</a>.
                <?php else: ?>
                    Nothing has been submitted yet. <a href="?action=show_add_form">Submit the first ticket.</a>
                <?php endif; ?>
            </p>
        </div>
    <?php else: ?>
        <div class="card table-card">
            <table class="ticket-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Category</th>
                        <th scope="col">Submitted by</th>
                        <th scope="col">Assigned to</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Status</th>
                        <th scope="col">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td class="ticket-id" data-label="#">#<?php echo $ticket['ticket_id']; ?></td>
                            <td class="ticket-title" data-label="Title">
                                <a href="?action=view_ticket&amp;ticket_id=<?php echo $ticket['ticket_id']; ?>"><?php echo htmlspecialchars($ticket['title']); ?></a>
                                <?php if ($ticket['attachment']): ?>
                                    <svg class="clip" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" role="img" aria-label="Has a screenshot"><title>Has a screenshot</title><path d="M21 11.5l-8.6 8.6a5 5 0 0 1-7.1-7.1l8.6-8.6a3.3 3.3 0 0 1 4.7 4.7l-8.6 8.6a1.7 1.7 0 0 1-2.4-2.4l7.9-7.9" /></svg>
                                <?php endif; ?>
                            </td>
                            <td data-label="Category"><?php echo htmlspecialchars($ticket['category_name']); ?></td>
                            <td data-label="Submitted by"><?php echo htmlspecialchars($ticket['submitted_by']); ?></td>
                            <td data-label="Assigned to">
                                <?php if ($ticket['assigned_to']): ?>
                                    <?php echo htmlspecialchars($ticket['assigned_to']); ?>
                                <?php else: ?>
                                    <span class="muted">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Priority"><span class="badge priority-<?php echo css_slug($ticket['priority']); ?>"><?php echo htmlspecialchars($ticket['priority']); ?></span></td>
                            <td data-label="Status"><span class="badge status-<?php echo css_slug($ticket['status']); ?>"><?php echo htmlspecialchars($ticket['status']); ?></span></td>
                            <td data-label="Created" class="nowrap"><?php echo format_date($ticket['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php include '../view/footer.php'; ?>
