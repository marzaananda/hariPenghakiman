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
    <title>Pendaftaran <?= htmlspecialchars($paket['nama_trip']); ?> - Pesona Indonesia</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <h1>Formulir Pendaftaran Open Trip</h1>
        <nav>
            <a href="../index.php">Beranda</a> |
            <a href="OpenTripController.php?action=detail&id=<?= (int) $paket['id_trip']; ?>">Kembali ke Detail Paket</a> |
            <a href="OpenTripController.php">Daftar Paket</a>
        </nav>
    </header>

    <main style="max-width: 640px; margin-top: 16px;">

        <section style="border: 1px solid #ccc; padding: 14px; margin-bottom: 16px;">
            <h3>Ringkasan Paket Dipilih</h3>
            <p><strong>Nama Trip:</strong> <?= htmlspecialchars($paket['nama_trip']); ?></p>
            <p><strong>Destinasi:</strong> <?= htmlspecialchars($paket['destinasi']); ?></p>
            <p><strong>Tanggal Berangkat:</strong> <?= htmlspecialchars($paket['tanggal_berangkat']); ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($paket['harga'], 0, ',', '.'); ?> / orang</p>
            <p><strong>Kuota Maksimal:</strong> <?= (int) $paket['kuota']; ?> peserta</p>
        </section>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'registered') : ?>
            <div style="border: 1px solid green; padding: 14px; margin-bottom: 16px; color: green;">
                <strong>Pendaftaran Berhasil Dikirim!</strong>
                <p>Data pendaftaran Anda berstatus <strong>Menunggu</strong>. Admin kami akan menghubungi Anda melalui email untuk konfirmasi selanjutnya.</p>
                <a href="OpenTripController.php">Lihat Paket Open Trip Lainnya</a>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])) : ?>
            <p style="color: red;">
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
            </p>
        <?php endif; ?>

        <form action="OpenTripController.php?action=submit_register" method="POST">

            <input type="hidden" name="id_trip" value="<?= (int) $paket['id_trip']; ?>">

            <label>Nama Lengkap</label><br>
            <input type="text" name="nama_customer" required>
            <br><br>

            <label>Alamat Email</label><br>
            <input type="email" name="email" placeholder="contoh: budi@email.com" required>
            <br><br>

            <label>Nomor WhatsApp</label><br>
            <input type="text" name="no_whatsapp" placeholder="contoh: 081234567890" required>
            <br><br>

            <label>Jumlah Peserta</label><br>
            <input type="number" name="jumlah_peserta" min="1" max="<?= (int) $paket['kuota']; ?>" value="1" required>
            <br><br>

            <button type="submit">Kirim Pendaftaran</button>

        </form>

    </main>

</body>
</html>