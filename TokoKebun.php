<?php
session_start();
include 'config.php';

// Cek apakah sudah login
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php");
    exit();
}

// Ambil semua produk dari database
$query = "SELECT * FROM produk ORDER BY created_at DESC";
$result = $conn->query($query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="TokoKebun.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">
    <link rel="stylesheet" href="navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
</head>
<body>
    <main>
    <?php include 'navbar.php'; ?>
    
    <section class="hero-section-wrapper">
        <div class="hero-bottom-image">
            <p class="hero-text-overlay">Dari Kebun ke Meja Anda - Hasil Segar, Harga Bersahabat</p>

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

    <!-- Informasi Penjual -->
<section class="seller-card">
  <!-- Background daun otomatis dari CSS -->
  <div class="seller-left">
    <div class="seller-box">
      <img src="assets/newbgagain.png" alt="Gambar Kebun" class="seller-box-bg">
      <div class="seller-box-content">
        <img src="assets/profiletoko.png" alt="Foto Profil" class="seller-photo">
        <h3>Kebun Sayur Pa Dadang</h3>
        <div class="seller-buttons">
          <button class="btn-follow">+ Ikuti</button>
          <button class="btn-contact">
            <img src="assets/chat1.svg" alt="Chat Icon">
            Hubungi
          </button>
        </div>
      </div>
    </div>

    <div class="seller-extra">
      <p><img src="assets/gabung.svg" alt=""> Bergabung: 1 Tahun yang Lalu</p>
      <p><img src="assets/lokasi.svg" alt=""> Alamat: Jl. Kolonel Masturi No 178 Kabupaten Bandung, Jawa Barat</p>
    </div>
  </div>

  <div class="seller-right">
    <div class="seller-stats">
      <div><img src="assets/produk.svg" alt=""> Produk: 8</div>
      <div><img src="assets/bintang.svg" alt=""> Penilaian: 4,7</div>
      <div><img src="assets/pengikut.svg" alt=""> Pengikut: 1,2 Rb</div>
      <div><img src="assets/mengikuti.svg" alt=""> Mengikuti: 3</div>
    </div>
  </div>
</section>

    <div class="judul">
        <p>Produk Kebun Kami</p>
    </div>
    <div class="search-container">
        <div class="search-filter-integrated">
            <div class="search-box-integrated">
              <img src="assets/search.svg" alt="Search Icon" class="search-icon">
              <input type="text" placeholder="Cari produk yang anda inginkan...">
            </div>
            
            <div class="filter-dropdown-wrapper">
              <button class="filter-btn">
                <span>Urutkan</span>
                <i class="fas fa-angle-down"></i>
              </button>
              
              <div class="dropdown-content" style="display: none;">
                <a href="#">Terlaris</a>
                <a href="#">Harga Tertinggi</a>
                <a href="#">Harga Terendah</a>
                <a href="#">Ulasan Tertinggi</a>
                <a href="#">Terbaru</a>
              </div>
            </div>
        </div>
    </div>

     <div class="produk-container">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php
          $diskon = $row['jumlah_diskon'];
          $harga = $row['harga'];
          $hargaSetelahDiskon = $harga - ($harga * ($diskon / 100));
          $gambar = !empty($row['gambar']) ? 'uploads/produk/' . htmlspecialchars($row['gambar']) : 'assets/noimage.png';
        ?>
        <div class="produk-card">
          <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
          
          <div class="produk-header">
            <h3><?= htmlspecialchars($row['nama_produk']) ?></h3>
            <div class="produk-icons">
              <img src="assets/cart.svg" alt="Keranjang" class="icon-btn">
              <img src="assets/chat.svg" alt="Chat" class="icon-btn">
            </div>
          </div>

          <div class="produk-info">
            <?php if ($row['jumlah_diskon'] > 0): ?>
              <span class="diskon">Diskon <?= $row['jumlah_diskon'] ?>%</span>
            <?php endif; ?>
            <span class="rating">⭐ <?= number_format($row['rating'], 1) ?></span>
          </div>

          <p class="harga">
            Rp<?= number_format($hargaSetelahDiskon, 0, ',', '.') ?>
          </p>
          <?php if ($row['jumlah_diskon'] > 0): ?>
            <p class="harga-coret">Rp<?= number_format($harga, 0, ',', '.') ?></p>
          <?php endif; ?>

          <div class="produk-footer">
            <span><?= number_format($row['terjual']) ?>+ Terjual</span>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="no-produk">Tidak ada produk tersedia saat ini.</p>
    <?php endif; ?>
  </div>
    
    <div class="pagination-container">
        <div class="pagination-controls">
            <a href="#" class="page-link prev disabled">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a href="#" class="page-link next">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>
    </main>

    <script>
        // Kode JavaScript untuk Dropdown Filter
        const filterBtn = document.querySelector('.filter-btn');
        const dropdownContent = document.querySelector('.dropdown-content');

        if (filterBtn && dropdownContent) {
            filterBtn.addEventListener('click', function(e) {
                e.preventDefault(); 
                dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest('.filter-dropdown-wrapper')) {
                    dropdownContent.style.display = 'none';
                }
            });
        }
        
        // Kode JavaScript untuk Pagination
        const paginationControls = document.querySelector('.pagination-controls');
        if (paginationControls) {
            
            let totalPages = 9; 
            let currentPage = 1; 
            const pageRange = 4;

            function renderPagination(page) {
                currentPage = page;
                let startPage = 1;

                if (currentPage > pageRange) {
                    startPage = currentPage - Math.floor(pageRange / 2);
                }
                if (startPage > totalPages - pageRange + 1) {
                    startPage = totalPages - pageRange + 1;
                }
                if (startPage < 1) {
                    startPage = 1;
                }

                const existingLinks = paginationControls.querySelectorAll('.page-link:not(.prev):not(.next), .ellipsis');
                existingLinks.forEach(el => el.remove());

                const prevBtn = paginationControls.querySelector('.page-link.prev');
                const nextBtn = paginationControls.querySelector('.page-link.next');
                prevBtn.classList.toggle('disabled', currentPage === 1);
                nextBtn.classList.toggle('disabled', currentPage === totalPages);

                for (let i = startPage; i < startPage + pageRange && i <= totalPages; i++) {
                    const link = document.createElement('a');
                    link.href = '#';
                    link.className = 'page-link';
                    link.textContent = i;
                    if (i === currentPage) { 
                        link.classList.add('active');
                    }
                    paginationControls.insertBefore(link, nextBtn);
                }

                if (startPage + pageRange < totalPages) {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'ellipsis';
                    ellipsis.textContent = '...';
                    paginationControls.insertBefore(ellipsis, nextBtn);

                    const lastLink = document.createElement('a');
                    lastLink.href = '#';
                    lastLink.className = 'page-link';
                    lastLink.textContent = totalPages;
                    
                    if (totalPages === currentPage) {
                         lastLink.classList.add('active');
                    } else {
                         lastLink.classList.remove('active');
                    }

                    let lastExistingLink = paginationControls.querySelector('.page-link:not(.prev):not(.next):last-of-type');
                    if (!lastExistingLink || parseInt(lastExistingLink.textContent) !== totalPages) {
                        paginationControls.insertBefore(lastLink, nextBtn);
                    }
                }
            }

            function handleDirectionClick(direction) {
                let newPage = currentPage;
                if (direction === 'next' && currentPage < totalPages) {
                    newPage++;
                } else if (direction === 'prev' && currentPage > 1) {
                    newPage--;
                } else {
                    return; 
                }
                renderPagination(newPage);
            }

            paginationControls.querySelector('.page-link.next').addEventListener('click', function(e) {
                e.preventDefault();
                if (!e.currentTarget.classList.contains('disabled')) {
                    handleDirectionClick('next');
                }
            });

            paginationControls.querySelector('.page-link.prev').addEventListener('click', function(e) {
                e.preventDefault();
                if (!e.currentTarget.classList.contains('disabled')) {
                    handleDirectionClick('prev');
                }
            });

            paginationControls.addEventListener('click', function(e) {
                if (e.target.classList.contains('page-link') && !e.target.classList.contains('prev') && !e.target.classList.contains('next')) {
                    e.preventDefault();
                    const clickedPage = parseInt(e.target.textContent);
                    renderPagination(clickedPage);
                }
            });

            renderPagination(currentPage);
        }
        
        // Kode JavaScript untuk Scroll Gambar Hero
        const scrollContainer = document.querySelector('.image-scroll-container');
        const prevBtnHero = document.querySelector('.hero-bottom-image .scroll-btn.prev');
        const nextBtnHero = document.querySelector('.hero-bottom-image .scroll-btn.next');

        if (scrollContainer && prevBtnHero && nextBtnHero) {
            nextBtnHero.addEventListener('click', () => {
                scrollContainer.scrollBy({ left: 400, behavior: 'smooth' });
            });

            prevBtnHero.addEventListener('click', () => {
                scrollContainer.scrollBy({ left: -400, behavior: 'smooth' });
            });
        }
        document.querySelector(".btn-contact").addEventListener("click", function() {
    window.location.href = "chat.php"; 
  });
    </script>
</body>
   <?php include 'footer.php'; ?>
</html>