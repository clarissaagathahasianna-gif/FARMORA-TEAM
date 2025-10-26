<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmora - Notifikasi</title>

  <!-- CSS -->
  <link rel="stylesheet" href="disimpan.css">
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
  <a href="disimpan.php" class="active">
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
    <span class="title-sub">Artikel Disimpan</span>
  </h2>

  <div class="saved-articles">
    <div class="article-card">
      <img src="assets/disimpan1.png" alt="Artikel Gambar" class="article-image">
      <div class="article-content">
        <h3>9 Tanaman Indoor Anti Ribet untuk Apartemen</h3>
        <p class="time">5 menit yang lalu</p>
        <div class="article-icons">
          <div><img src="assets/like.svg" alt="view"> <span>550</span></div>
          <div><img src="assets/comment.svg" alt="comment"> <span>5</span></div>
          <div><img src="assets/disimpan.svg" alt="save" class="save-icons"></div>
        </div>
      </div>
    </div>

    <div class="article-card">
      <img src="assets/disimpan1.png" alt="Artikel Gambar" class="article-image">
      <div class="article-content">
        <h3>9 Tanaman Indoor Anti Ribet untuk Apartemen</h3>
        <p class="time">5 menit yang lalu</p>
        <div class="article-icons">
          <div><img src="assets/like.svg" alt="view"> <span>550</span></div>
          <div><img src="assets/comment.svg" alt="comment"> <span>5</span></div>
          <div><img src="assets/disimpan.svg" alt="save" class="save-icons"></div>
        </div>
      </div>
    </div>

        <div class="pagination">
  <a href="#" class="prev">&lt;</a>
  <a href="#" class="active">1</a>
  <a href="#">2</a>
  <a href="#">3</a>
  <a href="#">4</a>
  <a href="#">5</a>
  <span>...</span>
  <a href="#" class="next">&gt;</a>
</div>
  </div>
</section>

      </section>
    </main>
  </div>

  <!-- ========== FOOTER ========== -->
 <?php include 'footer.php'; ?>
</body>
</html>