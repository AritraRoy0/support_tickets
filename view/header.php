<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../util/auth.php';   // session + is_logged_in()

// Each page can set these before including the header
$page_title = $page_title ?? 'HelpDesk Hub';
$active_nav = $active_nav ?? '';
$nav_user = current_user();
$flash = get_flash();   // one-time message from the previous page, if any

/** Print class="active" and aria-current for the current nav link. */
function nav_attrs($name, $active_nav) {
    return $name === $active_nav ? ' class="active" aria-current="page"' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?> | HelpDesk Hub</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232563eb'/%3E%3Cpath d='M9 12a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1.5a2.5 2.5 0 0 0 0 5V20a2 2 0 0 1-2 2H11a2 2 0 0 1-2-2v-1.5a2.5 2.5 0 0 0 0-5z' fill='white'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/main.css">
</head>

<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?php echo BASE_URL; ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z" />
                        <path d="M14 6v2M14 11v2M14 16v2" />
                    </svg>
                </span>
                <span>HelpDesk <strong>Hub</strong></span>
            </a>
            <nav class="site-nav" aria-label="Main">
                <a href="<?php echo BASE_URL; ?>" <?php echo nav_attrs('home', $active_nav); ?>>Home</a>
                <a href="<?php echo BASE_URL; ?>tickets/" <?php echo nav_attrs('tickets', $active_nav); ?>>All Tickets</a>
                <?php if (is_admin()): ?>
                    <!-- Only admins see the Users link (users/index.php also checks) -->
                    <a href="<?php echo BASE_URL; ?>users/" <?php echo nav_attrs('users', $active_nav); ?>>Users</a>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>tickets/?action=show_add_form" class="nav-cta<?php echo $active_nav === 'new' ? ' active' : ''; ?>" <?php echo $active_nav === 'new' ? 'aria-current="page"' : ''; ?>>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    New Ticket
                </a>
            </nav>
            <div class="nav-account">
                <?php if ($nav_user): ?>
                    <span class="nav-user">
                        <span class="avatar role-<?php echo css_slug($nav_user['role']); ?>" aria-hidden="true"><?php echo htmlspecialchars(initials($nav_user['first_name'] . ' ' . $nav_user['last_name'])); ?></span>
                        <span><?php echo htmlspecialchars($nav_user['first_name'] . ' ' . $nav_user['last_name']); ?>
                            <span class="nav-role"><?php echo htmlspecialchars(ucfirst($nav_user['role'])); ?></span></span>
                    </span>
                    <a class="nav-link" href="<?php echo BASE_URL; ?>account/?action=logout">Log out</a>
                <?php else: ?>
                    <a class="nav-link<?php echo $active_nav === 'login' ? ' active' : ''; ?>" href="<?php echo BASE_URL; ?>account/">Log in</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php if ($flash): ?>
        <div class="container flash">
            <div class="alert alert-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?>" role="status">
                <?php if ($flash['type'] === 'error'): ?>
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" /></svg>
                <?php else: ?>
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M8 12.5l2.5 2.5L16 9.5" /></svg>
                <?php endif; ?>
                <p><?php echo htmlspecialchars($flash['message']); ?></p>
            </div>
        </div>
    <?php endif; ?>
