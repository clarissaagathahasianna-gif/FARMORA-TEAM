<?php
include 'config.php';
session_start();

// Jika belum login, sementara gunakan id_pengguna = 1
$id_pengguna = isset($_SESSION['id_pengguna']) ? $_SESSION['id_pengguna'] : 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori_jadwal = $_POST['kategori_jadwal'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $status = isset($_POST['status']) ? $_POST['status'] : 'Belum';
    $nama_tanaman = $_POST['nama_tanaman'];

    $query = "INSERT INTO jadwal (id_pengguna, kategori_jadwal, tanggal, jam, status, nama_tanaman)
              VALUES ('$id_pengguna', '$kategori_jadwal', '$tanggal', '$jam', '$status', '$nama_tanaman')";
    
    if (mysqli_query($conn, $query)) {
        echo "✅ Data jadwal berhasil ditambahkan!";
    } else {
        echo "❌ Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Postingan - Farmora</title>
  <link rel="stylesheet" href="tambahPengingat.css" />
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="footer.css">
</head>
<body>
<?php include 'navbar.php'; ?>

  <main class="container">
    <div class="card">
      <h2 class="title">Tambah Pengingat Jadwal</h2>

  <form action="" method="POST" class="form-grid">
    <div class="form-left">
      <label>Nama Tanaman</label>
      <div class="input-wrapper">
        <img src="assets/iconcabai.svg" alt="Tanaman Icon">
        <input type="text" name="nama_tanaman" placeholder="Nama Tanaman" required>
      </div>

      <label>Jenis Kategori Jadwal</label>
      <div class="input-wrapper">
        <img src="assets/kategori.svg" alt="Kategori Icon">
        <select name="kategori_jadwal" required>
          <option value="" disabled selected>Pilih Jenis/Kategori Jadwal</option>
          <option value="Penyiraman">Penyiraman</option>
          <option value="Pemupukan">Pemupukan</option>
          <option value="Pembersihan">Pembersihan</option>
          <option value="Panen">Panen</option>
        </select>
      </div>
    </div>

    <div class="form-right">
      <label>Hari & Tanggal</label>
      <div class="input-wrapper">
        <img src="assets/haritanggal.svg" alt="Tanggal Icon">
        <input type="date" name="tanggal" required>
      </div>

      <label>Jam</label>
      <div class="input-wrapper">
        <img src="assets/jam.svg" alt="Jam Icon">
        <input type="time" name="jam" required>
      </div>

      <input type="hidden" name="status" value="belum">
    </div>

    <div class="button-container">
      <a href="waktuHijau.php">
        <button type="button" class="btn btn-back">Kembali</button>
      </a>
      <button type="submit" class="btn btn-save">Simpan</button>
    </div>
  </form>
        </a>
      </div>
    </div>
  </main>
 <?php include 'footer.php'; ?>
</body>
</html>
