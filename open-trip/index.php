<?php
if (!isset($paketTersedia)) {
    header("Location: ../controller/OpenTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Open Trip - Pesona Indonesia</title>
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
        Pilih paket Open Trip yang tersedia di berbagai destinasi Indonesia. Lihat detail perjalanan dan lakukan pendaftaran langsung tanpa perlu login.
      </p>
    </header>

    <main class="page-main">

      <div class="section-bar">
        <h2>Daftar Paket Open Trip</h2>
        <a href="../index.php" class="back-link">&larr; Kembali ke Beranda</a>
      </div>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'not_available') : ?>
        <div class="alert alert-error">
          Paket perjalanan tidak ditemukan atau sudah tidak tersedia.
        </div>
      <?php endif; ?>

      <?php if (empty($paketTersedia)) : ?>
        <div class="empty-state">
          Saat ini belum ada paket Open Trip yang tersedia.
        </div>
      <?php else : ?>
        <section class="trip-grid" aria-label="Katalog Open Trip">
          <?php foreach ($paketTersedia as $paket) : ?>
            <article class="card">

              <div class="card-media">
                <?php if (!empty($paket['gambar'])) : ?>
                  <img
                    src="../imagesguua/<?= htmlspecialchars($paket['gambar']); ?>"
                    alt="<?= htmlspecialchars($paket['nama_trip']); ?>"
                  >
                <?php else : ?>
                  <div class="card-media-empty">Belum ada foto</div>
                <?php endif; ?>
              </div>

              <span class="dest"><?= htmlspecialchars($paket['destinasi']); ?></span>
              <h3><?= htmlspecialchars($paket['nama_trip']); ?></h3>
              <p class="price">Rp<?= number_format($paket['harga'], 0, ',', '.'); ?> / orang</p>
              <p class="desc">
                Berangkat: <?= htmlspecialchars($paket['tanggal_berangkat']); ?><br>
                Kuota: <?= (int) $paket['kuota']; ?> peserta
              </p>

              <div class="card-actions">
                <a class="btn btn-full" href="OpenTripController.php?action=detail&id=<?= (int) $paket['id_trip']; ?>">
                  lihat detail &amp; daftar
                </a>
              </div>

            </article>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>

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