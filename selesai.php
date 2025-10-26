<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmora - Perjalanan</title>

  <!-- CSS -->
  <link rel="stylesheet" href="selesai.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="navbar.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="pengaturan-page">

  <main>
    <!-- ========== NAVBAR ========== -->
<?php include 'navbar.php'; ?>

  <div class="container">
    <div class="profile-card">
    <div class="profile-header">
    <div class="avatar-wrapper">
      <div class="profile-avatar"></div>
    </div>
    </div>

  <div class="profile-info">
    <h3>Ujang Suherman1</h3>
    <p>ujang@gmail.com</p>
  </div>

<nav class="profile-menu">
  <a href="editakun.php">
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
    <a href="" class="active">
      <img src="assets/aktivitas.svg" alt="aktivitas"> Aktivitas
    </a>

<div class="submenu">
  <a href="dikemas.php" data-submenu="dikemas">
    <img src="assets/packing.svg" alt="dikemas"> Dikemas
  </a>
  <a href="perjalanan.php" data-submenu="perjalanan">
    <img src="assets/perjalanan.svg" alt="perjalanan"> Perjalanan
  </a>
  <a href="selesai.php" data-submenu="selesai" class="active">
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
</script>

    <!-- Main Content -->
    <main class="main-content">
      <div class="search-bar">
        <input type="text" placeholder="Cari Pengaturan ..." />
      </div>

      
<section class="pengaturan-section">
<h2 class="title-section">
  <a href="aktivitas.php" class="title-main">Aktivitas</a>
  <span class="title-arrow">></span>
  <span class="title-sub">Selesai</span>
</h2>


  <!-- CARD SELESAI -->
  <div class="order-card">
    <div class="order-header">
      <h3>Kebun Jaya Abadi</h3>
      <div class="order-actions">
        <button class="btn-secondary">
          <img src="assets/hubungi.svg" alt="Hubungi"> Hubungi
        </button>
        <button class="btn-primary">Kunjungi Kebun</button>
      </div>
    </div>

    <div class="order-body">
      <img src="assets/benihjagung.png" alt="Benih Jagung" class="product-image">
      <div class="product-info">
        <h4>Benih Jagung</h4>
        <p>Variasi: 500 gram</p>
        <p>x1</p>
      </div>
      <div class="product-price">
        <p>Rp20.000</p>
      </div>
    </div>

    <div class="order-total">
      <span>Total:</span>
      <div class="total-box">Rp26.000</div>
    </div>

    <div class="order-status">
      <img src="assets/cekliss.svg" alt="Status">
      <p>Pesanan Telah Tiba di tempat Tujuan</p>
    </div>

    <p class="order-date">09 Oktober 2025</p>

    <div class="order-footer">
      <button class="btn-return">Ajukan Pengembalian</button>
      <button class="btn-review">
        <img src="assets/stars.svg" alt="Bintang"> Beri Ulasan
      </button>
    </div>
  </div>

  <!-- Duplikat jika ingin 2 card -->
  <div class="order-card">
    <div class="order-header">
      <h3>Kebun Jaya Abadi</h3>
      <div class="order-actions">
        <button class="btn-secondary">
          <img src="assets/hubungi.svg" alt="Hubungi"> Hubungi
        </button>
        <button class="btn-primary">Kunjungi Kebun</button>
      </div>
    </div>

    <div class="order-body">
      <img src="assets/benihjagung.png" alt="Benih Jagung" class="product-image">
      <div class="product-info">
        <h4>Benih Jagung</h4>
        <p>Variasi: 500 gram</p>
        <p>x1</p>
      </div>
      <div class="product-price">
        <p>Rp20.000</p>
      </div>
    </div>

    <div class="order-total">
      <span>Total:</span>
      <div class="total-box">Rp26.000</div>
    </div>

    <div class="order-status">
      <img src="assets/cekliss.svg" alt="Status">
      <p>Pesanan Telah Tiba di tempat Tujuan</p>
    </div>

    <p class="order-date">09 Oktober 2025</p>

    <div class="order-footer">
      <button class="btn-return">Ajukan Pengembalian</button>
      <button class="btn-review">
        <img src="assets/stars.svg" alt="Bintang"> Beri Ulasan
      </button>
    </div>
  </div>
</section>
    </main>
  </div>

  <!-- ========== FOOTER ========== -->
<?php include 'footer.php'; ?>
</body>
</html>