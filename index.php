<?php
require('util/auth.php');
require('model/database.php');
require('model/ticket_db.php');

// SELECT data for the dashboard
$status_counts = get_status_counts();
$total_tickets = array_sum($status_counts);
$recent_tickets = get_recent_tickets(5);

$page_title = 'Home';
$active_nav = 'home';
include 'view/header.php';
?>
<main id="main" class="container">
    <section class="hero">
        <div class="hero-text">
            <p class="eyebrow">IT Help Desk</p>
            <h1>Something not working? We'll track it until it's fixed.</h1>
            <p class="lead">Report problems with computers, printers, Wi-Fi or your account.
                Every ticket is saved to the help desk database so technicians can pick it up.</p>
            <div class="button-row">
                <a class="button" href="tickets/?action=show_add_form">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    Submit a New Ticket
                </a>
                <a class="button secondary" href="tickets/">View All Tickets</a>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <svg viewBox="0 0 200 160" width="220">
                <rect x="20" y="18" width="160" height="104" rx="12" fill="#dbeafe" />
                <rect x="32" y="30" width="136" height="80" rx="6" fill="#fff" />
                <rect x="44" y="44" width="70" height="8" rx="4" fill="#93c5fd" />
                <rect x="44" y="60" width="112" height="6" rx="3" fill="#e2e8f0" />
                <rect x="44" y="72" width="96" height="6" rx="3" fill="#e2e8f0" />
                <rect x="44" y="88" width="40" height="12" rx="6" fill="#bbf7d0" />
                <rect x="88" y="88" width="40" height="12" rx="6" fill="#fde68a" />
                <rect x="80" y="122" width="40" height="14" fill="#bfdbfe" />
                <rect x="60" y="136" width="80" height="8" rx="4" fill="#93c5fd" />
                <circle cx="166" cy="30" r="18" fill="#2563eb" />
                <path d="M158 30l6 6 10-12" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
    </section>

    <section aria-labelledby="stats-heading">
        <h2 id="stats-heading" class="section-title">Ticket overview</h2>
        <div class="stat-grid">
            <a class="stat-card" href="tickets/">
                <span class="stat-label">Total tickets</span>
                <span class="stat-value"><?php echo $total_tickets; ?></span>
            </a>
            <?php foreach ($status_counts as $status => $count): ?>
                <a class="stat-card status-<?php echo css_slug($status); ?>" href="tickets/?status=<?php echo urlencode($status); ?>">
                    <span class="stat-label"><span class="dot"></span><?php echo htmlspecialchars($status); ?></span>
                    <span class="stat-value"><?php echo $count; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="card" aria-labelledby="recent-heading">
        <div class="card-header">
            <h2 id="recent-heading">Recently submitted</h2>
            <a class="link-arrow" href="tickets/">See all tickets &rarr;</a>
        </div>
        <?php if (empty($recent_tickets)): ?>
            <div class="empty-state">
                <p>No tickets yet. <a href="tickets/?action=show_add_form">Submit the first one.</a></p>
            </div>
        <?php else: ?>
            <ul class="recent-list">
                <?php foreach ($recent_tickets as $ticket): ?>
                    <li>
                        <a href="tickets/?action=view_ticket&amp;ticket_id=<?php echo $ticket['ticket_id']; ?>">
                            <span class="ticket-id">#<?php echo $ticket['ticket_id']; ?></span>
                            <span class="recent-title"><?php echo htmlspecialchars($ticket['title']); ?></span>
                            <span class="recent-meta"><?php echo htmlspecialchars($ticket['category_name']); ?> &middot; <?php echo format_date($ticket['created_at']); ?></span>
                            <span class="badge priority-<?php echo css_slug($ticket['priority']); ?>"><?php echo htmlspecialchars($ticket['priority']); ?></span>
                            <span class="badge status-<?php echo css_slug($ticket['status']); ?>"><?php echo htmlspecialchars($ticket['status']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
<?php include 'view/footer.php'; ?>
