<?php
// MODEL: connects to the helpdesk_db MySQL database using PDO.
// Any file that needs the database requires this file and then uses $db.

$dsn = 'mysql:host=localhost;dbname=helpdesk_db;charset=utf8mb4';
$username = 'helpdesk_user';
$password = 'pa55word';

/**
 * Show a friendly error page instead of PHP's technical error output.
 * The real message goes to the PHP error log (C:\xampp\php\logs\php_error_log)
 * for the developer, so table names and SQL are never shown to visitors.
 */
function show_database_error($e) {
    error_log('HelpDesk Hub error: ' . $e->getMessage());
    if (!headers_sent()) {
        http_response_code(500);
    }
    include(__DIR__ . '/../errors/database_error.php');
    exit();
}

try {
    $db = new PDO($dsn, $username, $password);
    // Throw an exception if a query fails
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Return rows as associative arrays, e.g. $row['title']
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    show_database_error($e);
}

// If any later query throws an exception that isn't caught, show the same
// friendly page rather than a stack trace.
set_exception_handler('show_database_error');
