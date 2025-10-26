<?php
session_start();
include 'config.php';

// Jika belum login, arahkan ke halaman masuk
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php");
    exit();
}

// Ambil data produk dari database
$query_produk = "SELECT * FROM produk LIMIT 8";
$result_produk = mysqli_query($conn, $query_produk);

// Ambil data rekomendasi produk (berdasarkan rating tertinggi)
$query_rekomendasi = "SELECT * FROM produk ORDER BY rating DESC LIMIT 8";
$result_rekomendasi = mysqli_query($conn, $query_rekomendasi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmora - Beranda</title>
    <link rel="stylesheet" href="beranda.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="header.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
</head>
<body>
  <main>
   <?php include 'navbar.php'; ?>

    <section class="hero-section">
      <div class="hero-content-container">
        <div class="hero-text-content">
          <h1>"Berkebun, Berdaya, Berkembang"</h1>
          <p>"Farmora hadir untuk membantu petani dan masyarakat dalam merawat tanaman, menghasilkan kebun, dan menciptakan peluang baru."</p>
          <a href="tentang.php" class="cta-button primary-btn">Tentang Kami</a>
        </div>
        <div class="hero-image">
          <img src="assets/petaniHome (2).png" alt="Petani Farmora" class="farmer-img">
        </div>
      </div>

      <!-- Bagian bawah hero langsung ke gambar -->
      <div class="hero-bottom-image">
        <p>Dari Kebun ke Meja Anda - Hasil Segar, Harga Bersahabat</p>

        <!-- Container gambar yang bisa discroll -->
        <div class="image-scroll-container">
          <img src="assets/kebun1.jpg" alt="Lahan 1">
          <img src="assets/kbn2.jpg" alt="Lahan 2">
          <img src="assets/kebun3.jpg" alt="Lahan 3">
          <img src="assets/kbn4.jpg" alt="Lahan 4">
          <img src="assets/kbn5.jpg" alt="Lahan 5">
        </div>

        <button class="scroll-btn prev">&#10094;</button>
        <button class="scroll-btn next">&#10095;</button>
      </div>
    </section>

    <div class="search-container">
      <div class="search-box">
        <img src="assets/search.svg" alt="Search Icon" class="search-icon">
        <input type="text" placeholder="Cari produk yang anda inginkan...">
      </div>
    </div>

    <section class="produk-terlaris">
      <h2>Produk Terlaris</h2>
      <div class="produk-wrapper">
        <button class="scroll-btn prev">&#10094;</button>
        <div class="produk-container">
          <?php if (mysqli_num_rows($result_produk) > 0): ?>
            <?php while ($produk = mysqli_fetch_assoc($result_produk)): ?>
              <div class="produk-card">
                <img src="uploads/produk/<?= $produk['gambar'] ?>" alt="<?= $produk['nama_produk'] ?>">
                <div class="produk-header">
                  <h3><?php echo htmlspecialchars($produk['nama_produk']); ?></h3>
                  <div class="produk-icons">
                    <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                    <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                  </div>
                </div>
                <div class="produk-info">
                  <?php if ($produk['jumlah_diskon'] > 0): ?>
                    <span class="diskon">Diskon <?php echo $produk['jumlah_diskon']; ?>%</span>
                  <?php endif; ?>
                  <span class="rating">⭐ <?php echo number_format($produk['rating'], 1); ?></span>
                </div>
                <p class="harga">
                Rp<?php echo number_format($produk['harga'] - ($produk['harga'] * $produk['jumlah_diskon'] / 100), 0, ',', '.'); ?>
                </p>
                <?php if ($produk['jumlah_diskon'] > 0): ?>
                  <p class="harga-coret">Rp<?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                <?php endif; ?>
                <div class="produk-footer">
                  <span><?php echo number_format($produk['terjual']); ?>+ Terjual</span>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p style="text-align:center; width:100%; padding:20px; color:#666;">
            Tidak ada produk yang tersedia saat ini.
            </p>
          <?php endif; ?>
        </div>
        <button class="scroll-btn next">&#10095;</button>
      </div>
    </section>

    <section class="produk-terlaris">
      <h2>Rekomendasi Untuk Anda</h2>
      <div class="produk-wrapper">
        <button class="scroll-btn prev">&#10094;</button>
        <div class="produk-container">
          <?php if (mysqli_num_rows($result_rekomendasi) > 0): ?>
            <?php while ($produk = mysqli_fetch_assoc($result_rekomendasi)): ?>
              <div class="produk-card">
                <img src="uploads/produk/<?= $produk['gambar'] ?>" alt="<?= $produk['nama_produk'] ?>">
                <div class="produk-header">
                  <h3><?php echo htmlspecialchars($produk['nama_produk']); ?></h3>
                  <div class="produk-icons">
                    <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
                    <img src="assets/chat.svg" alt="Chat" class="icon-btn">
                  </div>
                </div>
                <div class="produk-info">
                  <?php if ($produk['jumlah_diskon'] > 0): ?>
                    <span class="diskon">Diskon <?php echo $produk['jumlah_diskon']; ?>%</span>
                  <?php endif; ?>
                  <span class="rating">⭐ <?php echo number_format($produk['rating'], 1); ?></span>
                </div>
                <p class="harga">
                Rp<?php echo number_format($produk['harga'] - ($produk['harga'] * $produk['jumlah_diskon'] / 100), 0, ',', '.'); ?>
                </p>
                <?php if ($produk['jumlah_diskon'] > 0): ?>
                  <p class="harga-coret">Rp<?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                <?php endif; ?>
                <div class="produk-footer">
                  <span><?php echo number_format($produk['terjual']); ?>+ Terjual</span>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p style="text-align:center; width:100%; padding:20px; color:#666;">
            Belum ada rekomendasi produk untuk saat ini.
            </p>
          <?php endif; ?>
        </div>
        <button class="scroll-btn next">&#10095;</button>
      </div>
    </section>

    <section class="education-section container">
      <div class="education-content-wrapper">
        <div class="education-text-content">
          <h2>"Yuk, Belajar Berkebun!"</h2>
          <p>Dapatkan tips, trik, dan inspirasi agar tanaman Anda tumbuh lebih sehat. Mulai dari perawatan sederhana sampai cara panen yang maksimal, semua ada di sini.</p>
          <a href="#" class="cta-button secondary-btn">Info Hijau</a>
        </div>
        <div class="education-image">
          <img src="assets/petaniBelajar.png" alt="Petani Belajar" class="farmer-book-img">
        </div>
      </div>
    </section>

    <!-- Informasi Terpopuler -->
    <section class="informasi-terpopuler">
      <h2>Informasi Terpopuler</h2>
      <div class="info-wrapper">
        <button class="scroll-btn prev">&#10094;</button>
        <div class="info-container">

          <div class="info-card">
            <img src="assets/blajarkbn.jpg" alt="Belajar Berkebun">
            <h3>Belajar Berkebun sungguh Menyenangkan ...</h3>
            <div class="info-footer">
              <div class="likes">
                <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>

          <div class="info-card">
            <img src="assets/baput.jpg" alt="Bawang Putih">
            <h3>6 Cara Menanam Bawang Putih Pakai Botol ...</h3>
            <div class="info-footer">
              <div class="likes">
                <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>

          <div class="info-card">
            <img src="assets/kkn.jpg" alt="KKN UNDIP">
            <h3>KKN UNDIP: Hidup Lebih Hijau dan Sehat ...</h3>
            <div class="info-footer">
              <div class="likes">
                <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>

          <div class="info-card">
            <img src="assets/ffsik.jpg" alt="Belajar Berkebun">
            <h3>Manfaat Berkebun untuk Kesehatan Mental dan Fisik</h3>
            <div class="info-footer">
              <div class="likes">
              <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>

          <div class="info-card">
            <img src="assets/ttmat.jpg" alt="Tomat">
            <h3>Rahasia Panen Tomat Lebih Banyak dan Berkualitas Tinggi</h3>
            <div class="info-footer">
              <div class="likes">
                <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>

          <div class="info-card">
            <img src="assets/urban.png" alt="Urban Farming">
            <h3>Urban Farming: Solusi Cerdas Bertani di Perkotaan</h3>
            <div class="info-footer">
              <div class="likes">
                <i class="fa-regular fa-heart like-btn"></i> <small class="like-count">1Rb</small>
              </div>
              <div class="actions">
                <i class="fa-regular fa-share-from-square share-btn"></i>
                <i class="fa-regular fa-bookmark bookmark-btn"></i>
              </div>
            </div>
          </div>
          <button class="scroll-btn next">&#10095;</button>
        </div>
      </div>
    </section>
    
    <script src="beranda.js"></script>
  </main>

     <?php include 'footer.php'; ?>
</body>
</html>