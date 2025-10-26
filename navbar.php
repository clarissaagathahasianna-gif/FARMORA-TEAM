  <nav class="navbar">
    <div class="logo">
      <img src="assets/newlogo.svg" alt="Logo Icon">
      <img src="assets/text_logo.png" alt="Logo Icon">
    </div>

    <div class="nav-links">
      <a href="beranda.php" class="<?= basename($_SERVER['PHP_SELF']) == 'beranda.php' ? 'active' : '' ?>">Beranda</a>
      <a href="TokoKebun.php" class="<?= basename($_SERVER['PHP_SELF']) == 'TokoKebun.php' ? 'active' : '' ?>">Pasar Hijau</a>
      <a href="waktuHijau.php" class="<?= basename($_SERVER['PHP_SELF']) == 'waktuHijau.php' ? 'active' : '' ?>">Waktu Hijau</a>
      <a href="artikel.php" class="<?= basename($_SERVER['PHP_SELF']) == 'artikel.php' ? 'active' : '' ?>">Info Hijau</a>
      <a href="komunitas.php" class="<?= basename($_SERVER['PHP_SELF']) == 'komunitas.php' ? 'active' : '' ?>">Ruang Hijau</a>
    </div>

    <div class="nav-menu ">
      <div class="icon" id="cart-icon">
        <a href=""><img src="assets/cart.svg" alt="Cart"></a>
      </div>
      <div class="icon" id="chat-icon">
        <a href=""><img src="assets/chat.svg" alt="Chat"></a>
      </div>
      <div class="icon" id="notifikasi-icon">
        <a href=""><img src="assets/notifikasii.svg" alt="Notifikasi"></a>
      </div>
      <div class="icon" id="setting-icon">
        <a href="editakun.php"><img src="assets/setting.svg" alt="Setting"></a>
      </div>
      <div class="button-masuk">
        <?php if (isset($_SESSION['email'])): ?>
        <form action="logout.php" method="post" style="display:inline;">
        <button type="submit" class="btn-masuk" style="background-color:#e74c3c;">Keluar</button>
        </form>
        <?php else: ?>
        <a href="masuk.php"><button class="btn-masuk">Masuk</button></a>
        <?php endif; ?>
      </div>
    </div>
  </nav>