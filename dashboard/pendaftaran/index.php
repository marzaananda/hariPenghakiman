<?php
/** @var array $daftarPendaftaran */
if (!isset($daftarPendaftaran)) {
    header("Location: ../../controller/PendaftaranController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pendaftaran Customer</title>
</head>

<body>

    <h1>Kelola Pendaftaran Customer</h1>

    <a href="../dashboard/index.php">Kembali ke Dashboard</a> |
    <a href="PaketTripController.php">Kelola Paket Trip</a>

    <?php if (isset($_GET['success'])) : ?>
        <p style="color: green;">
            <?php
            if ($_GET['success'] === 'status_updated') {
                echo "Status pendaftaran berhasil diperbarui.";
            } elseif ($_GET['success'] === 'deleted') {
                echo "Data pendaftaran berhasil dihapus.";
            }
            ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])) : ?>
        <p style="color: red;">
            <?php
            if ($_GET['error'] === 'invalid_input') {
                echo "Data atau status yang dipilih tidak valid.";
            } elseif ($_GET['error'] === 'update_failed') {
                echo "Gagal memperbarui status pendaftaran.";
            } elseif ($_GET['error'] === 'delete_failed') {
                echo "Gagal menghapus data pendaftaran.";
            }
            ?>
        </p>
    <?php endif; ?>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Daftar</th>
                <th>Paket Trip</th>
                <th>Customer</th>
                <th>Kontak</th>
                <th>Peserta &amp; Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarPendaftaran)) : ?>
                <tr>
                    <td colspan="8">Belum ada pendaftaran customer yang masuk.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($daftarPendaftaran as $row) : ?>
                    <?php $totalHarga = (float) $row['harga'] * (int) $row['jumlah_peserta']; ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['tanggal_daftar']); ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama_trip']); ?></strong><br>
                            <small>
                                <?= htmlspecialchars($row['destinasi']); ?> |
                                Berangkat: <?= htmlspecialchars($row['tanggal_berangkat']); ?>
                            </small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_customer']); ?></td>
                        <td>
                            Email:
                            <a href="mailto:<?= htmlspecialchars($row['email']); ?>?subject=Konfirmasi%20Open%20Trip%20<?= rawurlencode($row['nama_trip']); ?>">
                                <?= htmlspecialchars($row['email']); ?>
                            </a><br>
                            WA: <?= htmlspecialchars($row['no_whatsapp']); ?>
                        </td>
                        <td>
                            <?= (int) $row['jumlah_peserta']; ?> orang<br>
                            <strong>Rp <?= number_format($totalHarga, 0, ',', '.'); ?></strong>
                        </td>
                        <td><strong><?= htmlspecialchars($row['status']); ?></strong></td>
                        <td>
                            <form action="PendaftaranController.php?action=update_status" method="POST" style="display:inline;">
                                <input type="hidden" name="id_pendaftaran" value="<?= (int) $row['id_pendaftaran']; ?>">
                                <select name="status">
                                    <option value="Menunggu" <?= $row['status'] === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="Dikonfirmasi" <?= $row['status'] === 'Dikonfirmasi' ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                    <option value="Ditolak" <?= $row['status'] === 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                                <button type="submit">Simpan</button>
                            </form>

                            <form action="PendaftaranController.php?action=delete" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data pendaftaran ini?');">
                                <input type="hidden" name="id_pendaftaran" value="<?= (int) $row['id_pendaftaran']; ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>