<?php
// MODEL: functions for the users table.

function get_users() {
    global $db;
    $query = 'SELECT user_id, first_name, last_name, role
              FROM users
              ORDER BY last_name, first_name';
    $statement = $db->prepare($query);
    $statement->execute();
    $users = $statement->fetchAll();
    $statement->closeCursor();
    return $users;
}

/** SELECT the users who can be assigned tickets (technicians and admins). */
function get_technicians() {
    global $db;
    $query = 'SELECT user_id, first_name, last_name, role
              FROM users
              WHERE role IN (\'technician\', \'admin\')
              ORDER BY last_name, first_name';
    $statement = $db->prepare($query);
    $statement->execute();
    $technicians = $statement->fetchAll();
    $statement->closeCursor();
    return $technicians;
}

function get_user($user_id) {
    global $db;
    $query = 'SELECT user_id, first_name, last_name, email, role
              FROM users
              WHERE user_id = :user_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $statement->execute();
    $user = $statement->fetch();   // one row, or false if not found
    $statement->closeCursor();
    return $user;
}

/** The values allowed in the users.role ENUM column. */
function get_roles() {
    return ['user', 'technician', 'admin'];
}

/**
 * SELECT every user for the admin's user list, with how many tickets
 * each person has submitted (a LEFT JOIN, so users with 0 tickets still appear).
 */
function get_users_with_ticket_counts() {
    global $db;
    $query = 'SELECT u.user_id, u.first_name, u.last_name, u.email, u.role, u.created_at,
                     COUNT(t.ticket_id) AS ticket_count
              FROM users u
                  LEFT JOIN tickets t ON t.user_id = u.user_id
              GROUP BY u.user_id, u.first_name, u.last_name, u.email, u.role, u.created_at
              ORDER BY u.last_name, u.first_name';
    $statement = $db->prepare($query);
    $statement->execute();
    $users = $statement->fetchAll();
    $statement->closeCursor();
    return $users;
}

/**
 * INSERT a new user and return the new user_id.
 * The password is hashed here, so the plain-text password is never stored.
 */
function add_user($first_name, $last_name, $email, $password, $role) {
    global $db;
    $query = 'INSERT INTO users
                  (first_name, last_name, email, password_hash, role)
              VALUES
                  (:first_name, :last_name, :email, :password_hash, :role)';
    $statement = $db->prepare($query);
    $statement->bindValue(':first_name', $first_name);
    $statement->bindValue(':last_name', $last_name);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':password_hash', password_hash($password, PASSWORD_DEFAULT));
    $statement->bindValue(':role', $role);
    $statement->execute();
    $statement->closeCursor();
    return $db->lastInsertId();
}

/** UPDATE a user's role (this is how admin privileges are granted or removed). */
function update_user_role($user_id, $role) {
    global $db;
    $query = 'UPDATE users
              SET role = :role
              WHERE user_id = :user_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':role', $role);
    $statement->bindValue(':user_id', $user_id, PDO::PARAM_INT);
    $statement->execute();
    $statement->closeCursor();
}

/**
 * SELECT one user by email for the login check, including the password hash.
 * Returns false if no account has that email.
 */
function get_user_by_email($email) {
    global $db;
    $query = 'SELECT user_id, first_name, last_name, email, password_hash, role
              FROM users
              WHERE email = :email';
    $statement = $db->prepare($query);
    $statement->bindValue(':email', $email);
    $statement->execute();
    $user = $statement->fetch();
    $statement->closeCursor();
    return $user;
}
