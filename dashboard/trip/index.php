<?php
if (!isset($paketTrip)) {
    header("Location: ../../controller/PaketTripController.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Paket Trip - Pesona Indonesia</title>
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
                    <a href="PaketTripController.php" class="active">Kelola Paket Trip</a>
                    <a href="PendaftaranController.php">Kelola Pendaftaran</a>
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
                    <h1>Kelola Paket Trip</h1>
                    <p class="page-subtitle">Daftar seluruh paket perjalanan Open Trip yang terdaftar di sistem.</p>
                </div>
                <a href="PaketTripController.php?action=create" class="btn">+ Tambah Paket Trip</a>
            </div>

            <?php if (isset($_GET['success'])) : ?>
                <div class="alert alert-success">
                    <?php
                    if ($_GET['success'] === 'created') {
                        echo "Paket trip berhasil ditambahkan.";
                    } elseif ($_GET['success'] === 'updated') {
                        echo "Paket trip berhasil diperbarui.";
                    } elseif ($_GET['success'] === 'deleted') {
                        echo "Paket trip berhasil dihapus.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])) : ?>
                <div class="alert alert-error">
                    <?php
                    if ($_GET['error'] === 'invalid_id') {
                        echo "ID paket tidak valid.";
                    } elseif ($_GET['error'] === 'not_found') {
                        echo "Data paket tidak ditemukan.";
                    } elseif ($_GET['error'] === 'in_use') {
                        echo "Paket tidak dapat dihapus karena sudah memiliki data pendaftaran. Ubah status paket menjadi Tidak Tersedia melalui menu Edit.";
                    } elseif ($_GET['error'] === 'delete_failed') {
                        echo "Gagal menghapus data paket.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Trip</th>
                            <th>Destinasi</th>
                            <th>Harga</th>
                            <th>Tanggal Berangkat</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paketTrip)) : ?>
                            <tr>
                                <td colspan="8">Belum ada data paket trip.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($paketTrip as $row) : ?>
                                <?php $badgeClass = $row['status_paket'] === 'Tersedia' ? 'badge-solid' : 'badge-outline'; ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><strong><?= htmlspecialchars($row['nama_trip']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['destinasi']); ?></td>
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    <td><?= htmlspecialchars($row['tanggal_berangkat']); ?></td>
                                    <td><?= (int) $row['kuota']; ?> org</td>
                                    <td>
                                        <span class="badge <?= $badgeClass; ?>">
                                            <?= htmlspecialchars($row['status_paket']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <a href="PaketTripController.php?action=edit&id=<?= (int) $row['id_trip']; ?>" class="btn btn-outline btn-sm">Edit</a>

                                            <form action="PaketTripController.php?action=delete" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
                                                <input type="hidden" name="id_trip" value="<?= (int) $row['id_trip']; ?>">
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