<?php
// ==== Konfigurasi Database ====
$host = 'localhost';     // Server database
$user = 'root';          // Username MySQL
$pass = '';              // Password MySQL
$dbname = 'kampus'; // Nama database yang akan dibuat

try {
    // Koneksi tanpa database dulu (untuk membuat database)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Membuat database jika belum ada
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    echo "Database '$dbname' berhasil dibuat atau sudah ada.<br>";

    // Koneksi ke database yang baru dibuat
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Koneksi ke database berhasil!<br>";

    // Membuat tabel contoh (tabel users)
    $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ";
    $pdo->exec($sql);
    echo "Tabel 'users' berhasil dibuat atau sudah ada!<br>";

} catch (PDOException $e) {
    echo "Koneksi atau pembuatan database gagal: " . $e->getMessage();
}