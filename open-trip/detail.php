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
  <title><?= htmlspecialchars($paket['nama_trip']); ?> - Pesona Indonesia</title>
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
        Detail informasi perjalanan, jadwal keberangkatan, kuota peserta, dan harga paket Open Trip.
      </p>
    </header>

    <main class="page-main">

      <div class="section-bar">
        <h2><?= htmlspecialchars($paket['nama_trip']); ?></h2>
        <a href="OpenTripController.php" class="back-link">&larr; Kembali ke Daftar Paket</a>
      </div>

      <div class="split-layout">

        <div class="panel-box">
          <?php if (!empty($paket['gambar'])) : ?>
            <img
              src="../imagesguua/<?= htmlspecialchars($paket['gambar']); ?>"
              alt="<?= htmlspecialchars($paket['nama_trip']); ?>"
              class="detail-image"
            >
          <?php else : ?>
            <div class="card-media" style="margin-bottom: 20px;">
              <div class="card-media-empty">Belum ada foto destinasi</div>
            </div>
          <?php endif; ?>

          <h3>Deskripsi Perjalanan</h3>
          <p class="detail-text">
            <?= !empty($paket['deskripsi'])
              ? nl2br(htmlspecialchars($paket['deskripsi']))
              : 'Belum ada deskripsi untuk paket perjalanan ini.'; ?>
          </p>
        </div>

        <aside class="panel-box">
          <h3>Ringkasan Paket</h3>

          <ul class="summary-list">
            <li>
              <span>Destinasi</span>
              <span><?= htmlspecialchars($paket['destinasi']); ?></span>
            </li>
            <li>
              <span>Keberangkatan</span>
              <span><?= htmlspecialchars($paket['tanggal_berangkat']); ?></span>
            </li>
            <li>
              <span>Kuota Tersedia</span>
              <span><?= (int) $paket['kuota']; ?> peserta</span>
            </li>
            <li>
              <span>Status</span>
              <span class="badge"><?= htmlspecialchars($paket['status_paket']); ?></span>
            </li>
            <li>
              <span>Harga / Orang</span>
              <span>Rp<?= number_format($paket['harga'], 0, ',', '.'); ?></span>
            </li>
          </ul>

          <a href="OpenTripController.php?action=register&id=<?= (int) $paket['id_trip']; ?>" class="btn btn-solid btn-full">
            Daftar Sekarang
          </a>
        </aside>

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