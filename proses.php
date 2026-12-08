<?php
session_start();

require 'database.php';

// Check form submission
if (isset($_POST['submit'])) {

    // Get form data
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');

    // Check empty fields
    if ($nama == "" || $email == "" || $tujuan == "") {

        $_SESSION['message'] = "Sila isi semua maklumat!";

        header("Location: index.php");
        exit();

    }

    // Check whether a record already exists
    $check = mysqli_query(
        $conn,
        "SELECT id FROM permohonan WHERE id = 1"
    );

    if (!$check) {
        die("Database error: " . mysqli_error($conn));
    }

    // First time: INSERT
    if (mysqli_num_rows($check) == 0) {

        $sql = "INSERT INTO permohonan
                (id, nama, email, tujuan)
                VALUES (1, ?, ?, ?)";

    }

    // Next time: UPDATE
    else {

        $sql = "UPDATE permohonan
                SET nama = ?, email = ?, tujuan = ?
                WHERE id = 1";

    }

    // Prepare SQL statement
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL error: " . mysqli_error($conn));
    }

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

        // Store data in Cookies for 7 days
        setcookie(
            "permohonan_nama",
            $nama,
            time() + (7 * 24 * 60 * 60),
            "/"
        );

        setcookie(
            "permohonan_email",
            $email,
            time() + (7 * 24 * 60 * 60),
            "/"
        );

        setcookie(
            "permohonan_tujuan",
            $tujuan,
            time() + (7 * 24 * 60 * 60),
            "/"
        );

        $_SESSION['message'] = "Maklumat berjaya disimpan!";

        header("Location: index.php?sumber=mysql");
        exit();

    } else {

        $_SESSION['message'] = "Gagal menyimpan maklumat!";

        header("Location: index.php");
        exit();

    }

    mysqli_stmt_close($stmt);

}

mysqli_close($conn);
?>
