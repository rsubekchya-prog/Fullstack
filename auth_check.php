<?php
require 'session_config.php';

// logged out users go to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
