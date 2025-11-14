<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$dbname   = 'bioskop';

$koneksi = new mysqli($hostname, $username, $password, $dbname);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

session_start();
?>