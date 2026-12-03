<?php
// SOAL 1 - Koneksi database dengan PDO
$host = "localhost";
$db   = "db_uas";
$user = "root";
$pass = "";

try {
    // TODO 1: buat objek PDO dengan DSN mysql (host, dbname, charset=utf8mb4)
    $pdo = ........................................;

    // TODO 2: set atribut ERRMODE agar melempar exception
    $pdo->setAttribute(........................................);
} catch (........................ $e) {
    die("Koneksi gagal: " . $e->getMessage());
}