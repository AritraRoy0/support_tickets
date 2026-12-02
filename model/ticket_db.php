<?php
// MODEL: functions for the tickets and ticket_comments tables.
// Every query uses a PDO prepared statement with named parameters.

function get_priorities() {
    // Matches the ENUM values on the tickets.priority column
    return ['Low', 'Medium', 'High', 'Urgent'];
}

function get_statuses() {
    // Matches the ENUM values on the tickets.status column
    return ['Open', 'In Progress', 'Resolved', 'Closed'];
}

/**
 * SELECT tickets for the list page.
 * All three filters are optional and are combined with AND.
 */
function get_tickets($category_id = null, $status = null, $search = '') {
    global $db;
    $query = 'SELECT t.ticket_id, t.title, t.priority, t.status, t.created_at,
                     c.category_name,
                     CONCAT(u.first_name, \' \', u.last_name) AS submitted_by,
                     CONCAT(a.first_name, \' \', a.last_name) AS assigned_to
              FROM tickets t
                  JOIN categories c ON t.category_id = c.category_id
                  JOIN users u      ON t.user_id = u.user_id
                  LEFT JOIN users a ON t.assigned_to = a.user_id
              WHERE 1 = 1';

    if ($category_id) {
        $query .= ' AND t.category_id = :category_id';
    }
    if ($status) {
        $query .= ' AND t.status = :status';
    }
    if ($search !== '') {
        $query .= ' AND (t.title LIKE :search OR t.description LIKE :search2)';
    }
    $query .= ' ORDER BY t.ticket_id DESC';

    $statement = $db->prepare($query);
    if ($category_id) {
        $statement->bindValue(':category_id', $category_id, PDO::PARAM_INT);
    }
    if ($status) {
        $statement->bindValue(':status', $status);
    }
    if ($search !== '') {
        $statement->bindValue(':search', '%' . $search . '%');
        $statement->bindValue(':search2', '%' . $search . '%');
    }
    $statement->execute();
    $tickets = $statement->fetchAll();
    $statement->closeCursor();
    return $tickets;
}

/** SELECT the newest tickets for the home page. */
function get_recent_tickets($limit = 5) {
    global $db;
    $query = 'SELECT t.ticket_id, t.title, t.priority, t.status, t.created_at,
                     c.category_name
              FROM tickets t
                  JOIN categories c ON t.category_id = c.category_id
              ORDER BY t.ticket_id DESC
              LIMIT :limit';
    $statement = $db->prepare($query);
    $statement->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
    $statement->execute();
    $tickets = $statement->fetchAll();
    $statement->closeCursor();
    return $tickets;
}

/** SELECT one ticket with all of its details, or false if not found. */
function get_ticket($ticket_id) {
    global $db;
    $query = 'SELECT t.ticket_id, t.title, t.description, t.priority, t.status,
                     t.created_at, t.updated_at,
                     c.category_name,
                     CONCAT(u.first_name, \' \', u.last_name) AS submitted_by,
                     u.email AS submitter_email,
                     CONCAT(a.first_name, \' \', a.last_name) AS assigned_to
              FROM tickets t
                  JOIN categories c ON t.category_id = c.category_id
                  JOIN users u      ON t.user_id = u.user_id
                  LEFT JOIN users a ON t.assigned_to = a.user_id
              WHERE t.ticket_id = :ticket_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':ticket_id', $ticket_id, PDO::PARAM_INT);
    $statement->execute();
    $ticket = $statement->fetch();
    $statement->closeCursor();
    return $ticket;
}

/** SELECT the comments on one ticket, oldest first. */
function get_ticket_comments($ticket_id) {
    global $db;
    $query = 'SELECT tc.comment_text, tc.created_at,
                     CONCAT(u.first_name, \' \', u.last_name) AS author,
                     u.role
              FROM ticket_comments tc
                  JOIN users u ON tc.user_id = u.user_id
              WHERE tc.ticket_id = :ticket_id
              ORDER BY tc.created_at, tc.comment_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':ticket_id', $ticket_id, PDO::PARAM_INT);
    $statement->execute();
    $comments = $statement->fetchAll();
    $statement->closeCursor();
    return $comments;
}

/** SELECT how many tickets are in each status, e.g. ['Open' => 2, ...]. */
function get_status_counts() {
    global $db;
    $query = 'SELECT status, COUNT(*) AS ticket_count
              FROM tickets
              GROUP BY status';
    $statement = $db->prepare($query);
    $statement->execute();
    $rows = $statement->fetchAll();
    $statement->closeCursor();

    // Start every status at 0 so statuses with no tickets still show up
    $counts = array_fill_keys(get_statuses(), 0);
    foreach ($rows as $row) {
        $counts[$row['status']] = (int) $row['ticket_count'];
    }
    return $counts;
}

/** INSERT a new ticket and return its new ticket_id. */
function add_ticket($user_id, $category_id, $title, $description, $priority) {
    global $db;
    $query = 'INSERT INTO tickets
                  (user_id, category_id, title, description, priority)
              VALUES
                  (:user_id, :category_id, :title, :description, :priority)';
    $statement = $db->prepare($query);
    $statement->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $statement->bindValue(':category_id', $category_id, PDO::PARAM_INT);
    $statement->bindValue(':title', $title);
    $statement->bindValue(':description', $description);
    $statement->bindValue(':priority', $priority);
    $statement->execute();
    $statement->closeCursor();
    return $db->lastInsertId();   // the new ticket_id
}
