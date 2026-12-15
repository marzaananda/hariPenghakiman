<?php
if (!isset($paket)) {
    header("Location: ../controller/OpenTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran <?= htmlspecialchars($paket['nama_trip']); ?> - Pesona Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../open-trip/open-trip.css">
</head>

<body>
  <p class="credit">© BY MARZA</p>

  <div class="frame finisher-header">

    <header class="top-header">
      <div>
        <h1>PESONA INDONESIA</h1>
        <nav class="top-nav" aria-label="Navigasi utama">
          <ul>
            <li><a href="../index.php">BERANDA</a></li>
            <li><a href="OpenTripController.php" class="active">OPEN TRIP</a></li>
            <li><a href="../auth/form.php">OPEN TRIP (ADMIN)</a></li>
          </ul>
        </nav>
      </div>
      <p class="header-desc">
        Isi formulir pendaftaran di bawah ini. Admin kami akan menghubungi Anda secara manual melalui email untuk konfirmasi selanjutnya.
      </p>
    </header>

    <main class="page-main">

      <div class="section-bar">
        <h2>Formulir Pendaftaran</h2>
        <a href="OpenTripController.php?action=detail&id=<?= (int) $paket['id_trip']; ?>" class="back-link">
          &larr; Kembali ke Detail Paket
        </a>
      </div>

      <?php if (isset($_GET['success']) && $_GET['success'] === 'registered') : ?>
        <div class="alert alert-success">
          <strong>Pendaftaran Berhasil Dikirim!</strong><br>
          Data pendaftaran Anda berstatus <strong>Menunggu</strong>. Admin kami akan menghubungi Anda melalui email untuk konfirmasi selanjutnya.<br>
          <a href="OpenTripController.php">Lihat Paket Open Trip Lainnya</a>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['error'])) : ?>
        <div class="alert alert-error">
          <?php
          if ($_GET['error'] === 'empty') {
              echo "Mohon lengkapi seluruh kolom wajib.";
          } elseif ($_GET['error'] === 'invalid_email') {
              echo "Format alamat email tidak valid.";
          } elseif ($_GET['error'] === 'invalid_quota') {
              echo "Jumlah peserta harus minimal 1 dan tidak melebihi kuota tersedia.";
          } elseif ($_GET['error'] === 'failed') {
              echo "Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.";
          }
          ?>
        </div>
      <?php endif; ?>

      <div class="register-layout">

        <aside class="panel-box">
          <h3>Paket Dipilih</h3>
          <ul class="summary-list">
            <li>
              <span>Nama Trip</span>
              <span><?= htmlspecialchars($paket['nama_trip']); ?></span>
            </li>
            <li>
              <span>Destinasi</span>
              <span><?= htmlspecialchars($paket['destinasi']); ?></span>
            </li>
            <li>
              <span>Keberangkatan</span>
              <span><?= htmlspecialchars($paket['tanggal_berangkat']); ?></span>
            </li>
            <li>
              <span>Harga / Orang</span>
              <span>Rp<?= number_format($paket['harga'], 0, ',', '.'); ?></span>
            </li>
            <li>
              <span>Maks. Kuota</span>
              <span><?= (int) $paket['kuota']; ?> peserta</span>
            </li>
          </ul>
        </aside>

        <section class="panel-box">
          <h3>Data Peserta</h3>

          <form action="OpenTripController.php?action=submit_register" method="POST">

            <input type="hidden" name="id_trip" value="<?= (int) $paket['id_trip']; ?>">

            <div class="form-group">
              <label for="nama_customer">Nama Lengkap</label>
              <input type="text" id="nama_customer" name="nama_customer" class="form-control" required>
            </div>

            <div class="form-group">
              <label for="email">Alamat Email</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="contoh: budi@email.com" required>
            </div>

            <div class="form-group">
              <label for="no_whatsapp">Nomor WhatsApp</label>
              <input type="text" id="no_whatsapp" name="no_whatsapp" class="form-control" placeholder="contoh: 081234567890" required>
            </div>

            <div class="form-group">
              <label for="jumlah_peserta">Jumlah Peserta</label>
              <input type="number" id="jumlah_peserta" name="jumlah_peserta" class="form-control" min="1" max="<?= (int) $paket['kuota']; ?>" value="1" required>
              <span class="form-help">Maksimal <?= (int) $paket['kuota']; ?> peserta untuk paket ini.</span>
            </div>

            <button type="submit" class="btn btn-solid btn-full">Kirim Pendaftaran</button>

          </form>
        </section>

      </div>

    </main>

    <footer>
      <h1>PESONA INDONESIA</h1>
      <nav aria-label="Navigasi footer">
        <ul>
          <li><a href="../index.php#tours">TOURS</a></li>
          <li><a href="OpenTripController.php">OPEN TRIP</a></li>
          <li><a href="../index.php#gallery">GALLERY</a></li>
          <li><a href="../index.php#shop">SHOP</a></li>
        </ul>
      </nav>
    </footer>

  </div>

  <script src="../finisher-header.es5.min.js"></script>
  <script type="text/javascript">
    new FinisherHeader({
      "count": 200,
      "size": { "min": 2, "max": 8, "pulse": 0 },
      "speed": { "x": { "min": 0, "max": 0.4 }, "y": { "min": 0, "max": 0.6 } },
      "colors": { "background": "#000000", "particles": ["#ffffff"] },
      "blending": "overlay",
      "opacity": { "center": 1, "edge": 0 },
      "skew": -2,
      "shapes": ["c"]
    });
  </script>
</body>

</html>