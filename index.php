<?php
/**
 * Index Page
 * Entry point for the Book Lending CMS application
 */

require_once 'config/config.php';

// Check if user is logged in
if (Security::isLoggedIn()) {
    // Redirect to dashboard if logged in
    header('Location: dashboard.php');
    exit();
} else {
    // Redirect to login if not logged in
    header('Location: login.php');
    exit();
}
?>

