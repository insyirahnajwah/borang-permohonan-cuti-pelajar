<?php
session_start();

// Database connection
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Default data
$data = [
    "nama" => "",
    "no_pendaftaran" => "",
    "ic" => "",
    "kelas" => "",
    "email" => "",
    "jenis_cuti" => "",
    "tarikh_mula" => "",
    "tarikh_akhir" => "",
    "sebab" => ""
];

// Default errors and message
$errors = [];
$message = "";

// Retrieve validation errors
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}

// Retrieve old form data
if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
    unset($_SESSION['old']);
}

// Select data source
$source = $_GET['source'] ?? "";

// Load Session
if ($source == "session") {
    if (isset($_SESSION['permohonan'])) {
        $data = array_merge($data, $_SESSION['permohonan']);
    } else {
        $message = "Tiada data Session dijumpai.";
    }
}

// Load Cookies
elseif ($source == "cookies") {
    if (isset($_COOKIE['permohonan'])) {
        $cookieData = json_decode($_COOKIE['permohonan'], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        } else {
            $message = "Data Cookies tidak sah.";
        }
    } else {
        $message = "Data Cookies tidak dijumpai atau telah tamat tempoh.";
    }
}

// Load MySQL
elseif ($source == "mysql") {
    $sql = "SELECT * FROM permohonan WHERE id = 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $mysqlData = $result->fetch_assoc();
        $data = array_merge($data, $mysqlData);
    } else {
        $message = "Tiada rekod dijumpai dalam MySQL.";
    }
}

// Success message
if (isset($_GET['success'])) {
    $message = "Permohonan berjaya disimpan!";
}

// Function to display old values
function old($field, $data) {
    return htmlspecialchars(
        (string)($data[$field] ?? ""),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Close database connection
$conn->close();

// Display form
require 'borang.view.php';
?>