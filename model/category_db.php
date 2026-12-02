<?php
// MODEL: functions for the categories table.

function get_categories() {
    global $db;
    $query = 'SELECT category_id, category_name, description
              FROM categories
              ORDER BY category_id';
    $statement = $db->prepare($query);
    $statement->execute();
    $categories = $statement->fetchAll();
    $statement->closeCursor();
    return $categories;
}

function get_category($category_id) {
    global $db;
    $query = 'SELECT category_id, category_name, description
              FROM categories
              WHERE category_id = :category_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':category_id', $category_id, PDO::PARAM_INT);
    $statement->execute();
    $category = $statement->fetch();   // one row, or false if not found
    $statement->closeCursor();
    return $category;
}
