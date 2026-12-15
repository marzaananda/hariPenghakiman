<?php

/** @var array $paketTrip */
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
    <title>Daftar Paket Trip</title>
</head>

<body>

    <h1>Daftar Paket Trip</h1>

    <a href="PaketTripController.php?action=create">+ Tambah Paket Trip</a> |
    <a href="../dashboard/index.php">Kembali ke Dashboard</a>

    <?php if (isset($_GET['success'])) : ?>
        <p style="color:green;">
            <?php
            if ($_GET['success'] === 'created') {
                echo "Paket trip berhasil ditambahkan.";
            } elseif ($_GET['success'] === 'updated') {
                echo "Paket trip berhasil diperbarui.";
            }
            ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])) : ?>
        <p style="color:red;">
            <?php
            if ($_GET['error'] === 'invalid_id') {
                echo "ID paket tidak valid.";
            } elseif ($_GET['error'] === 'not_found') {
                echo "Data paket tidak ditemukan.";
            }
            ?>
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['success'])) : ?>
        <p style="color:green;">
            <?php
            if ($_GET['success'] === 'created') {
                echo "Paket trip berhasil ditambahkan.";
            } elseif ($_GET['success'] === 'updated') {
                echo "Paket trip berhasil diperbarui.";
            } elseif ($_GET['success'] === 'deleted') {
                echo "Paket trip berhasil dihapus.";
            }
            ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])) : ?>
        <p style="color:red;">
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
        </p>
    <?php endif; ?>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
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
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_trip']); ?></td>
                        <td><?= htmlspecialchars($row['destinasi']); ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($row['tanggal_berangkat']); ?></td>
                        <td><?= (int) $row['kuota']; ?></td>
                        <td><?= htmlspecialchars($row['status_paket']); ?></td>
                        <td>
                            <a href="PaketTripController.php?action=edit&id=<?= (int) $row['id_trip']; ?>">Edit</a>

                            <form action="PaketTripController.php?action=delete" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
                                <input type="hidden" name="id_trip" value="<?= (int) $row['id_trip']; ?>">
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