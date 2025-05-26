<?php
// Mendeklarasikan variable koneksi untuk database MySQL

// Deteksi environment (Laragon vs Server)
$current_host = $_SERVER['HTTP_HOST'];

if (
    $current_host == 'psb_santri.rizqi.com' ||
    strpos($current_host, 'localhost') !== false ||
    strpos($current_host, '127.0.0.1') !== false ||
    strpos($current_host, '.test') !== false ||
    strpos($current_host, 'rizqi.com') !== false
) {

    // LOCAL CONFIG (Laragon)
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'db_psb';

} else {

    // SERVER CONFIG (Production)
    $host = 'database';
    $user = 'root';
    $pass = 'rizqi123';
    $db = 'db_psb';
}

// Membuat variable $conn untuk membuat koneksi database MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Jika databasenya tidak terkoneksi maka tampilkan error
if (!$conn) {
    echo 'Error : ' . mysqli_connect_error($conn);
}
?>