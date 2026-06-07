<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/../admin/login.php');
    exit;
}
