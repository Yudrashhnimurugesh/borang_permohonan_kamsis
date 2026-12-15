
<?php
session_start();

// Database connection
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


// Get form data
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

$sumber = $_POST['sumber'] ?? '';


// Create error array
$errors = [];


// Validate nama
if ($nama == "") {
    $errors['nama'] = "Sila masukkan nama anda.";
}


// Validate email
if ($email == "") {

    $errors['email'] = "Sila masukkan email anda.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors['email'] = "Format email tidak sah.";

}


// Validate tujuan
if ($tujuan == "") {
    $errors['tujuan'] = "Sila masukkan tujuan permohonan.";
}


// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = [
        'nama' => $nama,
        'email' => $email,
        'tujuan' => $tujuan
    ];

    $_SESSION['message'] =
        "Sila betulkan maklumat yang tidak sah.";

    mysqli_close($conn);

    $allowedSources = ['session', 'cookies', 'mysql'];

    if (!in_array($sumber, $allowedSources)) {
        $sumber = '';
    }

    header("Location: index.php?sumber=" .
        urlencode($sumber));
    exit();

}


// Check existing record
$check = mysqli_query(
    $conn,
    "SELECT id FROM permohonan WHERE id = 1"
);

if (!$check) {
    die("Database error: " . mysqli_error($conn));
}


// INSERT if first time
if (mysqli_num_rows($check) == 0) {

    $sql = "INSERT INTO permohonan
            (id, nama, email, tujuan)
            VALUES (1, ?, ?, ?)";

} else {

    // UPDATE if record already exists
    $sql = "UPDATE permohonan
            SET nama = ?, email = ?, tujuan = ?
            WHERE id = 1";

}


// Prepare SQL
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL preparation failed: " . mysqli_error($conn));
}


// Bind parameters
mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nama,
    $email,
    $tujuan
);


// Execute SQL
if (mysqli_stmt_execute($stmt)) {

    // Store data in Session
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'email' => $email,
        'tujuan' => $tujuan
    ];


    // Store Cookies for 1 hour
    $expiry = time() + 3600;

    setcookie("permohonan_nama", $nama, $expiry, "/");
    setcookie("permohonan_email", $email, $expiry, "/");
    setcookie("permohonan_tujuan", $tujuan, $expiry, "/");


    $_SESSION['message'] =
        "Maklumat berjaya disimpan!";

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php?sumber=mysql");
    exit();

} else {

    $_SESSION['message'] =
        "Gagal menyimpan maklumat!";

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit();

}

?>
