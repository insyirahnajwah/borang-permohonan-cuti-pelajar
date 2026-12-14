<?php
session_start();

// Database connection
$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Form fields
$fields = [
    'nama',
    'no_pendaftaran',
    'ic',
    'kelas',
    'email',
    'jenis_cuti',
    'tarikh_mula',
    'tarikh_akhir',
    'sebab'
];

// Receive form data
$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$errors = [];

// Validate name
if ($data['nama'] === '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

// Validate registration number
if ($data['no_pendaftaran'] === '') {
    $errors['no_pendaftaran'] = 'Sila isi nombor pendaftaran pelajar.';
}

// Validate IC
if ($data['ic'] === '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['ic'])) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['ic']) !== 12) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

// Validate class
if ($data['kelas'] === '') {
    $errors['kelas'] = 'Sila isi kelas.';
}

// Validate email
if ($data['email'] === '') {
    $errors['email'] = 'E-mel anda tidak lengkap.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Sila masukkan alamat e-mel yang sah.';
}

// Validate leave type
$jenisCuti = [
    'Cuti Sakit',
    'Cuti Kecemasan',
    'Cuti Urusan Keluarga',
    'Cuti Peribadi'
];

if (!in_array($data['jenis_cuti'], $jenisCuti, true)) {
    $errors['jenis_cuti'] = 'Sila pilih jenis cuti yang sah.';
}

// Validate start date
if ($data['tarikh_mula'] === '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

// Validate end date
if ($data['tarikh_akhir'] === '') {
    $errors['tarikh_akhir'] = 'Sila pilih tarikh akhir cuti.';
}

// Check date validity
function validDate($date) {
    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    return $dateObject &&
           $dateObject->format('Y-m-d') === $date;
}

if ($data['tarikh_mula'] !== '' &&
    !validDate($data['tarikh_mula'])) {

    $errors['tarikh_mula'] = 'Sila masukkan tarikh mula yang sah.';
}

if ($data['tarikh_akhir'] !== '' &&
    !validDate($data['tarikh_akhir'])) {

    $errors['tarikh_akhir'] = 'Sila masukkan tarikh akhir yang sah.';
}

// Validate date order
if (
    $data['tarikh_mula'] !== '' &&
    $data['tarikh_akhir'] !== '' &&
    validDate($data['tarikh_mula']) &&
    validDate($data['tarikh_akhir'])
) {
    if ($data['tarikh_akhir'] < $data['tarikh_mula']) {
        $errors['tarikh_akhir'] =
            'Tarikh akhir tidak boleh lebih awal daripada tarikh mula.';
    }
}

// Validate reason
if ($data['sebab'] === '') {
    $errors['sebab'] = 'Sila nyatakan sebab permohonan cuti.';
}

// If validation fails
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header('Location: index.php');
    exit;
}

// 1. Store data in Session
$_SESSION['permohonan'] = $data;

// 2. Store data in Cookies for 2 minutes
setcookie(
    'permohonan',
    json_encode($data, JSON_UNESCAPED_UNICODE),
    time() + 120,
    '/'
);

// 3. Store data in MySQL

// Check whether record ID 1 already exists
$check = $pdo->prepare(
    "SELECT id FROM permohonan WHERE id = 1"
);

$check->execute();

$existingRecord = $check->fetch(PDO::FETCH_ASSOC);

if ($existingRecord) {

    // Update existing record
    $sql = "UPDATE permohonan SET
            nama = :nama,
            no_pendaftaran = :no_pendaftaran,
            ic = :ic,
            kelas = :kelas,
            email = :email,
            jenis_cuti = :jenis_cuti,
            tarikh_mula = :tarikh_mula,
            tarikh_akhir = :tarikh_akhir,
            sebab = :sebab
            WHERE id = 1";

} else {

    // Insert record if ID 1 does not exist
    $sql = "INSERT INTO permohonan
            (id, nama, no_pendaftaran, ic, kelas, email,
             jenis_cuti, tarikh_mula, tarikh_akhir, sebab)
            VALUES
            (1, :nama, :no_pendaftaran, :ic, :kelas, :email,
             :jenis_cuti, :tarikh_mula, :tarikh_akhir, :sebab)";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($data);

// Redirect after successful submission
header('Location: index.php?source=session&success=1');
exit;
?>