
<?php
session_start();

// Default empty data
$data = [
    'nama' => '',
    'email' => '',
    'tujuan' => ''
];

// Get message and errors
$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// Clear temporary session messages
unset($_SESSION['message']);
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Get selected data source
$sumber = $_GET['sumber'] ?? '';

// Load data from SESSION
if ($sumber == 'session') {

    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }

}

// Load data from COOKIES
elseif ($sumber == 'cookies') {

    $data['nama'] = $_COOKIE['permohonan_nama'] ?? '';
    $data['email'] = $_COOKIE['permohonan_email'] ?? '';
    $data['tujuan'] = $_COOKIE['permohonan_tujuan'] ?? '';

}

// Load data from MYSQL
elseif ($sumber == 'mysql') {

    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "borang_permohonan"
    );

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM permohonan WHERE id = 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    }

    mysqli_close($conn);
}

// Keep submitted values if validation failed
if (!empty($old)) {
    $data = array_merge($data, $old);
}

// Display form
require 'borang.view.php';
?>
