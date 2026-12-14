<?php
$page_title = 'Users';
$active_nav = 'users';
include '../view/header.php';

$me = current_user();
$role_labels = [
    'user'       => 'User',
    'technician' => 'Technician',
    'admin'      => 'Admin',
];
?>
<main id="main" class="container">
    <div class="page-heading with-action">
        <div>
            <h1>Users</h1>
            <p class="lead">Everyone who can submit or work on tickets. Admins can add accounts
                and grant or remove admin privileges.</p>
        </div>
        <a class="button" href="?action=show_add_form">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Add User
        </a>
    </div>

    <div class="card table-card">
        <table class="ticket-table user-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Tickets</th>
                    <th scope="col">Joined</th>
                    <th scope="col">Role</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="ticket-title" data-label="Name">
                            <span class="user-name">
                                <span class="avatar role-<?php echo css_slug($u['role']); ?>" aria-hidden="true"><?php echo htmlspecialchars(initials($u['first_name'] . ' ' . $u['last_name'])); ?></span>
                                <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?>
                                <?php if ($u['user_id'] == $me['user_id']): ?>
                                    <span class="muted">(you)</span>
                                <?php endif; ?>
                            </span>
                        </td>
                        <td data-label="Email"><?php echo htmlspecialchars($u['email']); ?></td>
                        <td data-label="Tickets"><?php echo (int) $u['ticket_count']; ?></td>
                        <td data-label="Joined" class="nowrap"><?php echo format_date($u['created_at']); ?></td>
                        <td data-label="Role">
                            <?php if ($u['user_id'] == $me['user_id']): ?>
                                <span class="badge role-<?php echo css_slug($u['role']); ?>"><?php echo htmlspecialchars($role_labels[$u['role']]); ?></span>
                            <?php else: ?>
                                <!-- Each row has its own small POST form to change that user's role -->
                                <form action="." method="post" class="role-form">
                                    <input type="hidden" name="action" value="update_role">
                                    <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">
                                    <label for="role-<?php echo $u['user_id']; ?>" class="visually-hidden">
                                        Role for <?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?>
                                    </label>
                                    <select name="role" id="role-<?php echo $u['user_id']; ?>">
                                        <?php foreach ($roles as $r): ?>
                                            <option value="<?php echo $r; ?>" <?php echo $r === $u['role'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($role_labels[$r]); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="button secondary">Save</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p class="muted role-key">
        <strong>User</strong> &ndash; can log in, submit, edit and delete tickets.
        <strong>Technician</strong> &ndash; same, and can be assigned tickets.
        <strong>Admin</strong> &ndash; everything a technician can do, plus add users and change roles.
    </p>
</main>
<?php include '../view/footer.php'; ?>
