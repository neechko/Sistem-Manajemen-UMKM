<?php
session_start();
include 'config/Database.php';
include 'config/Functions.php';

// Redirect ke dashboard jika file utama
redirect('pages/dashboard.php');
?>
