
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
    die("Database connection failed: " . mysqli_connect_error());
}

// Check form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get form data
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');
    $sumber = $_POST['sumber'] ?? '';

    // Store errors
    $errors = [];

    // Validate name
    if (empty($nama)) {
        $errors['nama'] = "Sila masukkan nama anda.";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Sila masukkan email anda.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak sah.";
    }

    // Validate purpose
    if (empty($tujuan)) {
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

        $_SESSION['message'] = "Sila semak semula maklumat anda.";

        mysqli_close($conn);

        header("Location: index.php?sumber=" . urlencode($sumber));
        exit();
    }

    // Check whether record already exists
    $check = mysqli_query(
        $conn,
        "SELECT id FROM permohonan WHERE id = 1"
    );

    if (mysqli_num_rows($check) == 0) {

        // First submission: INSERT
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO permohonan (id, nama, email, tujuan)
             VALUES (1, ?, ?, ?)"
        );

    } else {

        // Next submission: UPDATE
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE permohonan
             SET nama = ?, email = ?, tujuan = ?
             WHERE id = 1"
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $nama,
        $email,
        $tujuan
    );

    // Save data
    if (mysqli_stmt_execute($stmt)) {

        // Save data in SESSION
        $_SESSION['permohonan'] = [
            'nama' => $nama,
            'email' => $email,
            'tujuan' => $tujuan
        ];

        // Save data in COOKIES for 5 minutes
        setcookie(
            'permohonan_nama',
            $nama,
            time() + (5 * 60),
            '/'
        );

        setcookie(
            'permohonan_email',
            $email,
            time() + (5 * 60),
            '/'
        );

        setcookie(
            'permohonan_tujuan',
            $tujuan,
            time() + (5 * 60),
            '/'
        );

        $_SESSION['message'] = "Maklumat berjaya disimpan!";

    } else {

        $_SESSION['message'] = "Ralat: Maklumat gagal disimpan.";

    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php?sumber=mysql");
    exit();
}

mysqli_close($conn);
header("Location: index.php");
exit();
?>
