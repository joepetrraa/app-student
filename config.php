<?php
$host = 'mysqlmahasiswa.mysql.database.azure.com'; // ganti dengan server kamu
$user = 'azureuser';               // ganti dengan username kamu
$pass = 'Sayajoe26';                          // ganti password
$db   = 'mahasiswa_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
