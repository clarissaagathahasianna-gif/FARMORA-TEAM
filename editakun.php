<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmora - Jadwal</title>

  <!-- CSS -->
  <link rel="stylesheet" href="editakun.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="navbar.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
  <main>
    <!-- ========== NAVBAR ========== -->
<?php include 'navbar.php'; ?>

  <div class="container">
    <div class="profile-card">
    <div class="profile-header">
    <div class="avatar-wrapper">
      <div class="profile-avatar"></div>
      <label for="uploadImage" class="edit-icon">
        <img src="assets/camera.svg" alt="Edit">
      </label>
      <input type="file" id="uploadImage" accept="image/*" hidden>
    </div>
    </div>




  <div class="profile-info">
    <h3>Ujang Suherman1</h3>
    <p>ujang@gmail.com</p>
  </div>

<nav class="profile-menu">
  <a href="editakun.php" class="active">
    <img src="assets/editakun.svg" alt="edit"> Edit Akun
  </a>

  <!-- MENU PENGATURAN DENGAN SUBMENU -->
  <div class="menu-dropdown">
    <a href="pengaturan.php">
      <img src="assets/pengaturan.svg" alt="pengaturan"> Pengaturan
    </a>

<div class="submenu">
  <a href="notifikasi.php" data-submenu="notifikasi">
    <img src="assets/notif.svg" alt="notifikasi"> Notifikasi
  </a>
  <a href="ubahsandi.php" data-submenu="sandi">
    <img src="assets/ubahpw.svg" alt="password"> Ubah Kata Sandi
  </a>
  <a href="privasi.php" data-submenu="privasi">
    <img src="assets/privasi.svg" alt="privasi"> Privasi
  </a>
</div>
  </div>

<!-- MENU PENGATURAN DENGAN SUBMENU -->
  <div class="menu-dropdown">
    <a href="">
      <img src="assets/aktivitas.svg" alt="aktivitas"> Aktivitas
    </a>

<div class="submenu">
  <a href="dikemas.php" data-submenu="dikemas">
    <img src="assets/packing.svg" alt="dikemas"> Dikemas
  </a>
  <a href="perjalanan.php" data-submenu="perjalanan">
    <img src="assets/perjalanan.svg" alt="perjalanan"> Perjalanan
  </a>
  <a href="selesai.php" data-submenu="selesai">
    <img src="assets/selesai.svg" alt="selesai"> Selesai
  </a>
    <a href="dibatalkan.php" data-submenu="dibatalkan">
    <img src="assets/privasi.svg" alt="dibatalkan"> Dibatalkan
  </a>
</div>
  <a href="disimpan.php">
    <img src="assets/disimpan.svg" alt="disimpan"> Disimpan
  </a>
  <a href="#">
    <img src="assets/keluar.svg" alt="keluar"> Keluar
  </a>
</nav>

</div>

<script>
  // Ambil tombol dropdown (yaitu link pengaturan)
  const toggle = document.querySelector('.menu-dropdown > a');
  const submenu = document.querySelector('.submenu');

  if (toggle && submenu) {
    toggle.addEventListener('click', (e) => {
      // Cegah pindah halaman hanya untuk tombol utama
      e.preventDefault();
      submenu.classList.toggle('open');
    });
  }

  // Ambil semua submenu link
  const submenuLinks = document.querySelectorAll('.submenu a');

  submenuLinks.forEach(link => {
    link.addEventListener('click', e => {
      const href = link.getAttribute('href');

      // Kalau href bukan '#' dan bukan kosong → biarkan buka halaman
      if (href && href !== '#') return;

      // Kalau cuma '#', baru dicegah
      e.preventDefault();

      // Atur status aktif submenu
      submenuLinks.forEach(l => l.classList.remove('sub-active'));
      link.classList.add('sub-active');
    });
  });

const uploadInput = document.getElementById('uploadImage');
const profileAvatar = document.querySelector('.profile-avatar');

uploadInput.addEventListener('change', (e) => {
  const file = e.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(event) {
      profileAvatar.style.backgroundImage = `url(${event.target.result})`;
    }
    reader.readAsDataURL(file);
  }
});
</script>

    <!-- Main Content -->
    <main class="main-content">
      <div class="search-bar">
        <input type="text" placeholder="Cari Pengaturan ..." />
      </div>


      <section class="edit-akun">
        <h2>Edit Akun Anda</h2>
        <form>
          <label>Nama Pengguna</label>
          <div class="input-group">
            <img src="assets/pengguna.svg" alt="user">
            <input type="text" placeholder="Nama Lengkap">
          </div>

          <label>Nama Lengkap</label>
          <div class="input-group">
            <img src="assets/pengguna.svg" alt="nama lengkap">
            <input type="text" placeholder="Nama Pengguna">
          </div>

          <label>Email</label>
          <div class="input-group">
            <img src="assets/dashboardEmail.svg" alt="email">
            <input type="email" placeholder="Email">
          </div>

          <label>Nomor Telepon</label>
          <div class="input-group">
            <img src="assets/dashboardTelp.svg" alt="telepon">
            <input type="text" placeholder="Nomor Telepon">
          </div>

          <label>Alamat</label>
          <div class="input-group">
            <img src="assets/dashboardAlamat.svg" alt="alamat">
            <input type="text" placeholder="Alamat">
          </div>

          <button type="submit" class="btn-simpan">Simpan</button>
        </form>
      </section>
    </main>
  </div>

  <!-- ========== FOOTER ========== -->
<?php include 'footer.php'; ?>

  <script src="jadwal.js"></script>
</body>
</html>
