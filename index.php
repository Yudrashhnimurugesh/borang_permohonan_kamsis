<?php
session_start();

// Default data
$data = [
    'nama' => '',
    'email' => '',
    'tujuan' => ''
];

// Get message
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Get validation errors
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

// Get previous input
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

// Get selected data source
$sumber = $_GET['sumber'] ?? '';


// SESSION
if ($sumber == 'session') {

    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    } else {
        $message = "Tiada data dalam Session.";
    }

}


// COOKIES
elseif ($sumber == 'cookies') {

    if (
        isset($_COOKIE['permohonan_nama']) &&
        isset($_COOKIE['permohonan_email']) &&
        isset($_COOKIE['permohonan_tujuan'])
    ) {

        $data['nama'] = $_COOKIE['permohonan_nama'];
        $data['email'] = $_COOKIE['permohonan_email'];
        $data['tujuan'] = $_COOKIE['permohonan_tujuan'];

    } else {
        $message = "Tiada data dalam Cookies.";
    }

}


// MYSQL
elseif ($sumber == 'mysql') {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "borang_permohonan"
    );

    if (!$conn) {
        die("Database connection failed: " .
            mysqli_connect_error());
    }

    $sql = "SELECT * FROM permohonan WHERE id = 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        $message = "Tiada data dalam MySQL.";
    }

    mysqli_close($conn);
}


// Restore previous input if validation failed
if (!empty($old)) {
    $data = array_merge($data, $old);
}

// Load interface
require 'borang.view.php';