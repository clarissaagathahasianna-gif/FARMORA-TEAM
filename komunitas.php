<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php"); // arahkan ke halaman login
    exit();
}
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
    <link rel="stylesheet" href="komunitas.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
</head>
<body>
  <main>
<?php include 'navbar.php'; ?>

    <section class="hero-section">
      <div class="hero-content-container">
        <div class="hero-text-content">
          <h1>"Berbagi Ilmu, Tumbuh Bersama"</h1>
          <p>"Ruang Hijau hadir menyediakan petani dan pecinta tanaman dalam berbagi pengalaman, berdiskusi, serta menemukan solusi untuk kebun yang lebih baik."</p>
          <a href="tambahPostingan.php" class="cta-button primary-btn">+ Postingan</a>
        </div>

        <div class="hero-image">
          <img src="assets/petaniKomunitas.png" alt="Petani Berbagi Ilmu" class="farmer-img">
        </div>
      </div>

      <div class="container main-content">
        <!-- Navigasi Komunitas -->
        <div class="community-nav">
          <a href="komunitas.php" class="nav-item">
            <img src="assets/DiskusiUmum.png" alt="Diskusi Umum" class="nav-icon"> Diskusi Umum
          </a>
          <a href="masalahsolusi.php" class="nav-item">
            <img src="assets/MasalahdanSolusi.png" alt="Masalah & Solusi" class="nav-icon"> Masalah & Solusi
          </a>
          <a href="tipsberkebun.php" class="nav-item">
            <img src="assets/TipsBerkebun.png" alt="Tips Berkebun" class="nav-icon"> Tips Berkebun
          </a>
        </div>

        <h2 class="section-title">Populer</h2>

        <!-- Area Postingan Komunitas -->
        <div class="post-list">

          <!-- POSTINGAN UTAMA 1 -->
          <article class="post-card">
  <div class="post-header">
    <img src="assets/andini.jpg" alt="Ujang Sukirman Avatar" class="avatar">
    <div class="post-meta">
      <span class="username">Andini Anggota of the month</span>
      <span class="date">22 Oktober 2025</span>
    </div>
    <a href="report.php" class="report-link">
      <img src="assets/Report.png" alt="Laporkan" class="icon-report"> Laporkan
    </a>
  </div>

  <div class="post-body">
    <img src="assets/andi.jpg" alt="Tanaman Cabai Layu" class="post-image">
    <p>"Minimal Mikirrrrrr."</p>
  </div>

  <div class="post-footer">
    <span class="stats like-container" onclick="toggleLike(this)">
      <img src="assets/like.svg" alt="Like" class="icon-like">
      <span class="like-count">999</span>
    </span>

    <span class="stats share-container" onclick="toggleSharePopup(this)">
      <img src="assets/Vector.svg" alt="Share" class="icon-share">
      <span class="share-text">Share</span>

      <div class="share-popup">
        <button onclick="copyLink(event)">🔗 Copy Link</button>
        <button onclick="shareToSocial(event)">📣 Share Social Media</button>
      </div>
    </span>

    <span class="stats comment-container" onclick="toggleComments(this)">
      <img src="assets/commentt.svg" alt="Comment" class="icon-comment">
      <span class="comment-count">23</span>
    </span>
  </div>
</article>

<!-- KOMENTAR BALASAN UNTUK POSTINGAN 1 -->
<div class="comment-list-container" style="display:none;">
  <h3 class="comment-title">Balasan (15)</h3>

  <div class="comment-card">
    <div class="comment-header">
      <img src="https://placehold.co/30x30/6B7280/ffffff?text=A" alt="Asep Holik Avatar" class="avatar">
      <div class="comment-meta">
        <span class="username">Situmorang Grandy</span>
        <span class="date">22 Oktober 2025</span>
      </div>
      <a href="report.php" class="report-link small">
        <img src="assets/Report.png" alt="Laporkan" class="icon-report small"> Laporkan
      </a>
    </div>
    <p>Atur atur weee</p>
    <div class="post-footer">
      <span class="stats like-container">
        <img src="assets/like.svg" alt="Like" class="icon-like">
        <span class="like-count">1Rb</span>
      </span>
    </div>
  </div>

  <div class="comment-card">
    <div class="comment-header">
      <img src="https://placehold.co/30x30/6B7280/ffffff?text=E" alt="Encep Permana Avatar" class="avatar">
      <div class="comment-meta">
        <span class="username">Aziz Dingin</span>
        <span class="date">23 Oktober 2025</span>
      </div>
      <a href="#" class="report-link small">
        <img src="assets/Report.png" alt="Laporkan" class="icon-report small"> Laporkan
      </a>
    </div>
    <p>ini musang jenis apa?</p>
    <div class="post-footer">
      <span class="stats like-container">
        <img src="assets/like.svg" alt="Like" class="icon-like">
        <span class="like-count">1Rb</span>
      </span>
    </div>
  </div>

  <div class="send-reply-area">
    <form action="#" method="POST">
      <textarea placeholder="Kirim balasan Anda..." required></textarea>
      <div class="send-reply-button-container">
        <button type="submit" class="send-reply-button">
          <img src="assets/kirim.svg" alt="Kirim"> Kirim Balasan
        </button>
      </div>
    </form>
  </div>
  </div>

          <!-- PAGINASI -->
          <div class="pagination">
            <a href="komunitas.php" class="page-link active">1</a>
            <a href="komunitas.php" class="page-link">2</a>
            <a href="komunitas.php" class="page-link">3</a>
            <a href="komunitas.php" class="page-link">4</a>
            <a href="komunitas.php" class="page-link">5</a>
            <span class="page-link">...</span>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script src="script.js"></script>

  <!-- SCRIPT -->
  <script>
  function toggleLike(el) {
    const countEl = el.querySelector('.like-count');
    let count = parseInt(countEl.textContent.replace(/\D/g, '')) || 0;

    if (el.classList.contains('liked')) {
      el.classList.remove('liked');
      countEl.textContent = count - 1;
    } else {
      el.classList.add('liked');
      countEl.textContent = count + 1;

      // efek sparkle multi-particle (warna hijau)
      for (let i = 0; i < 6; i++) {
        const sparkle = document.createElement('div');
        sparkle.classList.add('sparkle');
        const angle = Math.random() * 2 * Math.PI;
        const distance = 20 + Math.random() * 20;
        sparkle.style.setProperty('--x', `${Math.cos(angle) * distance}px`);
        sparkle.style.setProperty('--y', `${Math.sin(angle) * distance}px`);
        sparkle.style.background = `radial-gradient(circle, hsl(${Math.random() * 40 + 100}, 80%, 50%), transparent)`;
        el.appendChild(sparkle);
        setTimeout(() => sparkle.remove(), 800);
      }
    }
  }

  function toggleSharePopup(el) {
    const popup = el.querySelector('.share-popup');
    const allPopups = document.querySelectorAll('.share-popup');
    allPopups.forEach(p => { if (p !== popup) p.classList.remove('show-popup'); });
    popup.classList.toggle('show-popup');
  }

  document.addEventListener('click', function(e) {
    const isShareButton = e.target.closest('.share-container');
    const isPopup = e.target.closest('.share-popup');
    if (!isShareButton && !isPopup) {
      document.querySelectorAll('.share-popup').forEach(p => p.classList.remove('show-popup'));
    }
  });

  function copyLink(e) {
    e.stopPropagation();
    navigator.clipboard.writeText(window.location.href);
    alert('Link berhasil disalin!');
  }

  function shareToSocial(e) {
    e.stopPropagation();
    const shareData = {
      title: document.title,
      text: 'Cek postingan ini di Farmora!',
      url: window.location.href
    };
    if (navigator.share) {
      navigator.share(shareData).catch(() => alert('Gagal membuka share.'));
    } else {
      alert('Browser tidak mendukung fitur Share API.' );
    }
  }

  // Komentar langsung tampil
  function toggleComments(el) {
    const postCard = el.closest('.post-card');
    const nextCommentSection = postCard.nextElementSibling;
    if (nextCommentSection && nextCommentSection.classList.contains('comment-list-container')) {
      nextCommentSection.style.display =
        nextCommentSection.style.display === 'none' ? 'block' : 'none';
    }
  }
  </script>
<?php include 'footer.php'; ?>
</body>
</html>