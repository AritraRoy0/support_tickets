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
