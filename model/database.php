<?php
// MODEL: connects to the helpdesk_db MySQL database using PDO.
// Any file that needs the database requires this file and then uses $db.

$dsn = 'mysql:host=localhost;dbname=helpdesk_db;charset=utf8mb4';
$username = 'helpdesk_user';
$password = 'pa55word';

try {
    $db = new PDO($dsn, $username, $password);
    // Throw an exception if a query fails
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Return rows as associative arrays, e.g. $row['title']
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include(__DIR__ . '/../errors/database_error.php');
    exit();
}
