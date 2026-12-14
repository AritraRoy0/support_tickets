<?php
// Small formatting helpers shared by the views.

/**
 * Work out the site's base URL (e.g. "/Roy_Final_Project/") from where this
 * project folder sits inside htdocs, so links keep working even if the
 * folder is renamed after it is unzipped.
 */
function detect_base_url() {
    $doc_root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $app_dir = realpath(__DIR__ . '/..');   // the project folder
    if ($doc_root && $app_dir && stripos($app_dir, $doc_root) === 0) {
        $path = str_replace('\\', '/', substr($app_dir, strlen($doc_root)));
        return rtrim($path, '/') . '/';
    }
    return '/Roy_Final_Project/';   // fallback: the folder name used in development
}

// Base URL of the site, used to build links that work from any folder
define('BASE_URL', detect_base_url());

/** Turn a value like "In Progress" into a CSS class like "in-progress". */
function css_slug($value) {
    return strtolower(str_replace(' ', '-', $value));
}

/** Format a MySQL DATETIME as e.g. "Dec 2, 2026". */
function format_date($datetime) {
    return date('M j, Y', strtotime($datetime));
}

/** Format a MySQL DATETIME as e.g. "Dec 2, 2026 at 8:31 AM". */
function format_datetime($datetime) {
    return date('M j, Y \a\t g:i A', strtotime($datetime));
}

/** Initials for an avatar circle, e.g. "Maria Lopez" -> "ML". */
function initials($name) {
    $initials = '';
    foreach (explode(' ', trim($name)) as $part) {
        if ($part !== '') {
            $initials .= strtoupper($part[0]);
        }
    }
    return substr($initials, 0, 2);
}
