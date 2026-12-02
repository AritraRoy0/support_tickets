<?php
// Small formatting helpers shared by the views.

// Base URL of the site, used to build links that work from any folder
const BASE_URL = '/Roy_Final_Project/';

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
