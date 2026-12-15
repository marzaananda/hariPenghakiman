<?php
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
    <title>Kelola Pendaftaran - Pesona Indonesia</title>
    <link rel="stylesheet" href="../dashboard/admin.css">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div>
                <div class="sidebar-brand">
                    <a href="../dashboard/index.php">Pesona Indonesia</a>
                    <small>Admin Panel</small>
                </div>

                <nav class="sidebar-nav">
                    <a href="../dashboard/index.php">Dashboard</a>
                    <a href="PaketTripController.php">Kelola Paket Trip</a>
                    <a href="PendaftaranController.php" class="active">Kelola Pendaftaran</a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <a href="OpenTripController.php" target="_blank">Lihat Website</a>
                <a href="LogoutController.php">Logout</a>
            </div>
        </aside>

        <main class="main-content">

            <div class="page-header">
                <div>
                    <h1>Kelola Pendaftaran Customer</h1>
                    <p class="page-subtitle">Pantau data pendaftar yang masuk dan perbarui status konfirmasi perjalanan.</p>
                </div>
            </div>

            <?php if (isset($_GET['success'])) : ?>
                <div class="alert alert-success">
                    <?php
                    if ($_GET['success'] === 'status_updated') {
                        echo "Status pendaftaran berhasil diperbarui.";
                    } elseif ($_GET['success'] === 'deleted') {
                        echo "Data pendaftaran berhasil dihapus.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])) : ?>
                <div class="alert alert-error">
                    <?php
                    if ($_GET['error'] === 'invalid_input') {
                        echo "Data atau status yang dipilih tidak valid.";
                    } elseif ($_GET['error'] === 'update_failed') {
                        echo "Gagal memperbarui status pendaftaran.";
                    } elseif ($_GET['error'] === 'delete_failed') {
                        echo "Gagal menghapus data pendaftaran.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-wrap">
                <table>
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
                                <?php
                                $totalHarga = (float) $row['harga'] * (int) $row['jumlah_peserta'];
                                $badgeClass = $row['status'] === 'Dikonfirmasi' ? 'badge-solid' : 'badge-outline';
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['tanggal_daftar']); ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_trip']); ?></strong><br>
                                        <span class="text-muted">
                                            <?= htmlspecialchars($row['destinasi']); ?> |
                                            Berangkat: <?= htmlspecialchars($row['tanggal_berangkat']); ?>
                                        </span>
                                    </td>
                                    <td><strong><?= htmlspecialchars($row['nama_customer']); ?></strong></td>
                                    <td>
                                        <a class="link-underline" href="mailto:<?= htmlspecialchars($row['email']); ?>?subject=Konfirmasi%20Open%20Trip%20<?= rawurlencode($row['nama_trip']); ?>">
                                            <?= htmlspecialchars($row['email']); ?>
                                        </a><br>
                                        <span class="text-muted">WA: <?= htmlspecialchars($row['no_whatsapp']); ?></span>
                                    </td>
                                    <td>
                                        <?= (int) $row['jumlah_peserta']; ?> orang<br>
                                        <strong>Rp <?= number_format($totalHarga, 0, ',', '.'); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass; ?>">
                                            <?= htmlspecialchars($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <form action="PendaftaranController.php?action=update_status" method="POST" class="action-group">
                                                <input type="hidden" name="id_pendaftaran" value="<?= (int) $row['id_pendaftaran']; ?>">
                                                <select name="status" class="select-sm">
                                                    <option value="Menunggu" <?= $row['status'] === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                                    <option value="Dikonfirmasi" <?= $row['status'] === 'Dikonfirmasi' ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                                    <option value="Ditolak" <?= $row['status'] === 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                </select>
                                                <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                            </form>

                                            <form action="PendaftaranController.php?action=delete" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pendaftaran ini?');">
                                                <input type="hidden" name="id_pendaftaran" value="<?= (int) $row['id_pendaftaran']; ?>">
                                                <button type="submit" class="btn btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>

    </div>

</body>
</html>