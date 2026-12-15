<?php
/** @var array $paket */
if (!isset($paket)) {
    header("Location: ../controller/OpenTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($paket['nama_trip']); ?> - Pesona Indonesia</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <h1>Pesona Indonesia</h1>
        <nav>
            <a href="../index.php">Beranda</a> |
            <a href="OpenTripController.php">Kembali ke Daftar Paket</a>
        </nav>
    </header>

    <main>
        <article class="trip-detail" style="border: 1px solid #ccc; padding: 20px; max-width: 720px; margin-top: 16px;">

            <h2><?= htmlspecialchars($paket['nama_trip']); ?></h2>

            <?php if (!empty($paket['gambar'])) : ?>
                <img
                    src="../imagesguua/<?= htmlspecialchars($paket['gambar']); ?>"
                    alt="<?= htmlspecialchars($paket['nama_trip']); ?>"
                    style="max-width: 100%; height: auto; display: block; margin-bottom: 16px;"
                >
            <?php endif; ?>

            <p><strong>Destinasi:</strong> <?= htmlspecialchars($paket['destinasi']); ?></p>
            <p><strong>Tanggal Keberangkatan:</strong> <?= htmlspecialchars($paket['tanggal_berangkat']); ?></p>
            <p><strong>Kuota Tersedia:</strong> <?= (int) $paket['kuota']; ?> peserta</p>
            <p><strong>Harga Paket:</strong> Rp <?= number_format($paket['harga'], 0, ',', '.'); ?> / orang</p>
            <p><strong>Status:</strong> <?= htmlspecialchars($paket['status_paket']); ?></p>

            <hr>

            <h3>Deskripsi Perjalanan</h3>
            <p>
                <?= !empty($paket['deskripsi'])
                    ? nl2br(htmlspecialchars($paket['deskripsi']))
                    : 'Belum ada deskripsi untuk paket perjalanan ini.'; ?>
            </p>

            <hr>

            <div style="margin-top: 16px;">
                <a href="OpenTripController.php?action=register&id=<?= (int) $paket['id_trip']; ?>">
                    <strong>Daftar Sekarang</strong>
                </a>
                &nbsp;|&nbsp;
                <a href="OpenTripController.php">Lihat Paket Lainnya</a>
            </div>

        </article>
    </main>

</body>
</html>