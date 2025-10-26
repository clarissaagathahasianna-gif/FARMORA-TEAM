<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: masuk.php");
    exit;
}

if (isset($_GET['id_jadwal'])) {
    $id_jadwal = $_GET['id_jadwal'];

    // cek apakah data pertanyaan sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM pertanyaan WHERE id_jadwal='$id_jadwal'");
    if (mysqli_num_rows($cek) > 0) {
        // update status jadi selesai
        mysqli_query($conn, "UPDATE pertanyaan SET status='selesai' WHERE id_jadwal='$id_jadwal'");
    } else {
        // kalau belum ada, buat baru dengan status selesai
        mysqli_query($conn, "INSERT INTO pertanyaan (id_jadwal, status) VALUES ('$id_jadwal', 'selesai')");
    }

    // kembali ke halaman jadwal
    header("Location: jadwal.php");
    exit;
}
?>
    