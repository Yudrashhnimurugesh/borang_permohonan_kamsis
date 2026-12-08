<?php

// Database connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan_kamsis"
);

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
