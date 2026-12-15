<?php

/** @var array $paketTersedia */
if (!isset($paketTersedia)) {
    header("Location: ../controller/OpenTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Open Trip - Pesona Indonesia</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <h1>Pesona Indonesia - Daftar Open Trip</h1>
        <nav>
            <a href="../index.php">Beranda</a> |
            <a href="OpenTripController.php">Paket Open Trip</a> |
            <a href="../auth/form.php">Login Admin</a>
        </nav>
    </header>

    <main>
        <h2>Pilih Paket Perjalanan Anda</h2>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'not_available') : ?>
            <p style="color:red;">Paket perjalanan tidak ditemukan atau sudah tidak tersedia.</p>
        <?php endif; ?>
        <?php if (empty($paketTersedia)) : ?>
            <p>Saat ini belum ada paket Open Trip yang tersedia.</p>
        <?php else : ?>
            <div class="trip-list">
                <?php foreach ($paketTersedia as $paket) : ?>
                    <article class="trip-card" style="border: 1px solid #ccc; padding: 16px; margin-bottom: 16px;">

                        <?php if (!empty($paket['gambar'])) : ?>
                            <img
                                src="../imagesguua/<?= htmlspecialchars($paket['gambar']); ?>"
                                alt="<?= htmlspecialchars($paket['nama_trip']); ?>"
                                style="max-width: 280px; height: auto; display: block; margin-bottom: 10px;">
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($paket['nama_trip']); ?></h3>
                        <p><strong>Destinasi:</strong> <?= htmlspecialchars($paket['destinasi']); ?></p>
                        <p><strong>Tanggal Berangkat:</strong> <?= htmlspecialchars($paket['tanggal_berangkat']); ?></p>
                        <p><strong>Kuota:</strong> <?= (int) $paket['kuota']; ?> peserta</p>
                        <p><strong>Harga:</strong> Rp <?= number_format($paket['harga'], 0, ',', '.'); ?> / orang</p>

                        <a href="OpenTripController.php?action=detail&id=<?= (int) $paket['id_trip']; ?>">
                            Lihat Detail &amp; Daftar
                        </a>

                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>

</html>