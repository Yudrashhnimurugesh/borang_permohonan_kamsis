<?php
session_start();

// Default form data
$data = [
    'nama' => '',
    'email' => '',
    'tujuan' => ''
];

$message = "";
$alertType = "info";

// Get selected data source
$sumber = $_GET['sumber'] ?? '';

// Display session message
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// SESSION
if ($sumber == "session") {

    if (isset($_SESSION['permohonan'])) {

        $data = $_SESSION['permohonan'];
        $message = "Data berjaya dipaparkan daripada Session!";
        $alertType = "success";

    } else {

        $message = "Tiada data dalam Session.";

    }
}

// COOKIES
elseif ($sumber == "cookies") {

    if (
        isset($_COOKIE['permohonan_nama']) &&
        isset($_COOKIE['permohonan_email']) &&
        isset($_COOKIE['permohonan_tujuan'])
    ) {

        $data['nama'] = $_COOKIE['permohonan_nama'];
        $data['email'] = $_COOKIE['permohonan_email'];
        $data['tujuan'] = $_COOKIE['permohonan_tujuan'];

        $message = "Data berjaya dipaparkan daripada Cookies!";
        $alertType = "success";

    } else {

        $message = "Tiada data dalam Cookies.";

    }
}

// MYSQL
elseif ($sumber == "mysql") {

    require 'database.php';

    $sql = "SELECT * FROM permohonan WHERE id = 1";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);

        $message = "Data berjaya dipaparkan daripada MySQL!";
        $alertType = "success";

    } else {

        $message = "Tiada data dalam MySQL.";

    }

    mysqli_close($conn);
}

// Load interface
require 'borang.view.php';
