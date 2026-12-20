<?php
require_once __DIR__ . "/koneksi.php";

// Kalau belum login, paksa ke halaman login
if (!isset($_SESSION['user_id'])) {
    header("Location: /ridelog/auth/login.php");
    exit;
}