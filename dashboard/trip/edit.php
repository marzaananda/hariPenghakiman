<?php
if (!isset($paket)) {
    header("Location: ../../controller/PaketTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Trip</title>
</head>

<body>

    <h1>Edit Paket Trip</h1>

    <a href="PaketTripController.php">Kembali ke Daftar Paket</a>

    <?php if (isset($_GET['error'])) : ?>
        <p style="color:red;">
            <?php
            if ($_GET['error'] === 'empty') {
                echo "Mohon lengkapi data dengan benar.";
            } elseif ($_GET['error'] === 'failed') {
                echo "Gagal memperbarui data paket.";
            }
            ?>
        </p>
    <?php endif; ?>

    <form action="PaketTripController.php?action=update" method="POST">

        <input type="hidden" name="id_trip" value="<?= (int) $paket['id_trip']; ?>">

        <label>Nama Trip</label><br>
        <input type="text" name="nama_trip" value="<?= htmlspecialchars($paket['nama_trip']); ?>" required>
        <br><br>

        <label>Destinasi</label><br>
        <input type="text" name="destinasi" value="<?= htmlspecialchars($paket['destinasi']); ?>" required>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="1" step="0.01" value="<?= htmlspecialchars($paket['harga']); ?>" required>
        <br><br>

        <label>Tanggal Keberangkatan</label><br>
        <input type="date" name="tanggal_berangkat" value="<?= htmlspecialchars($paket['tanggal_berangkat']); ?>" required>
        <br><br>

        <label>Kuota Peserta</label><br>
        <input type="number" name="kuota" min="1" value="<?= htmlspecialchars($paket['kuota']); ?>" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="5"><?= htmlspecialchars($paket['deskripsi'] ?? ''); ?></textarea>
        <br><br>

        <label>Nama File Gambar</label><br>
        <input type="text" name="gambar" value="<?= htmlspecialchars($paket['gambar'] ?? ''); ?>" placeholder="contoh: bromo.jpg">
        <br><br>

        <label>Status Paket</label><br>
        <select name="status_paket" required>
            <option value="Tersedia" <?= $paket['status_paket'] === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
            <option value="Tidak Tersedia" <?= $paket['status_paket'] === 'Tidak Tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

</body>
</html>