<?php
header("X-Content-Type-Options: nosniff");
include 'koneksi.php';

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($isAjax) {
    header("Content-Type: application/json");
}

function finish_response(bool $success, string $message, array $data = []): void
{
    global $isAjax;

    if ($isAjax) {
        echo json_encode([
            "success" => $success,
            "message" => $message,
            "data" => $data
        ]);
        exit;
    }

    if ($success) {
        header("Location: /Portfolio-Izza/php/sucsess.php?status=success");
    } else {
        header("Location: /Portfolio-Izza/Pages/Contact.html?status=error");
    }
    exit;
}

// Terima request
$nama  = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$pesan = $_POST['pesan'] ?? '';

// Validasi sederhana
if (empty($nama) || empty($email) || empty($pesan)) {
    finish_response(false, "All fields are required");
}

// Escape string
$nama  = pg_escape_string($conn, $nama);
$email = pg_escape_string($conn, $email);
$pesan = pg_escape_string($conn, $pesan);

// Query insert
$query = "INSERT INTO users (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
$result = pg_query($conn, $query);

if ($result) {
    finish_response(true, "Data submitted successfully!", compact("nama", "email", "pesan"));
} else {
    finish_response(false, "Failed to save data: " . pg_last_error($conn));
}
?>