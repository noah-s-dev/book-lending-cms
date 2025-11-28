<?php
/**
 * Logout Script
 * Handles user logout
 */

require_once 'config/config.php';

// Destroy session and redirect to login
session_destroy();
header('Location: login.php?logout=1');
exit();
?>

