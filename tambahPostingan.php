<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Postingan - Farmora</title>
  <link rel="stylesheet" href="tambahPostingan.css" />
  <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="navbar.css">
  <link rel="stylesheet" href="footer.css">
</head>
<body>
<?php include 'navbar.php'; ?>

  <main class="container">
    <div class="card">
      <h2 class="title">Tambah Postingan</h2>
      
      <div class="form-section">
        <div class="dropdown-wrapper">
        <img src="assets/kategori.svg" alt="Kategori Icon" class="icon-select">
            <select class="kategori">
            <option value="" disabled selected>Pilih Kategori Postingan</option>
            <option value="diskusi">Diskusi Umum</option>
            <option value="masalah">Masalah & Solusi</option>
            <option value="tips">Tips Berkebun</option>
            </select>
        </div>
        <div class="upload-section">
        <button class="btn-plus" id="btnPlus">+</button>
        <input type="file" id="fileInput" accept="image/*" multiple hidden>
        <div class="img-preview" id="imgPreview"></div>
        </div>


        <label for="deskripsi" class="label">Deskripsi Postingan</label>
        <textarea id="deskripsi" class="deskripsi"></textarea>

        <button class="btn-kirim">
          <img src="assets/kirim.svg" alt="Send Icon" class="send-icon">
          Kirim
        </button>
      </div>
    </div>
  </main>
  <script>
  const fileInput = document.getElementById('fileInput');
  const btnPlus = document.getElementById('btnPlus');
  const imgPreview = document.getElementById('imgPreview');

  // Klik tombol "+" untuk membuka file chooser
  btnPlus.addEventListener('click', () => {
    fileInput.click();
  });

  // Saat user memilih gambar
  fileInput.addEventListener('change', () => {
    const files = Array.from(fileInput.files);
    if (files.length === 0) return;

    files.forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        // Bungkus setiap gambar dalam container
        const wrapper = document.createElement('div');
        wrapper.classList.add('img-item');

        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = "Preview";

        const removeBtn = document.createElement('button');
        removeBtn.innerHTML = "❌";
        removeBtn.classList.add('remove-btn');

        // Hapus gambar saat tombol ❌ diklik
        removeBtn.addEventListener('click', () => {
          wrapper.remove();
        });

        wrapper.appendChild(img);
        wrapper.appendChild(removeBtn);
        imgPreview.appendChild(wrapper);
      };
      reader.readAsDataURL(file);
    });

    // Supaya user bisa pilih lagi gambar tambahan tanpa menghapus yang sudah ada
    fileInput.value = "";
  });
</script>


<?php include 'footer.php'; ?>
</body>
</html>
