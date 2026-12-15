<?php
// Proteksi jika View dibuka secara langsung
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../../auth/form.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Trip</title>
</head>

<body>

    <h1>Kelola Paket Trip</h1>
    <a href="PaketTripController.php?action=create">
        + Tambah Paket Trip
    </a>
    <p>Berikut adalah daftar paket perjalanan Pesona Indonesia.</p>

    <a href="../index.php">Kembali ke Dashboard</a>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Trip</th>
                <th>Destinasi</th>
                <th>Harga</th>
                <th>Tanggal Berangkat</th>
                <th>Kuota</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($paketTrip)) : ?>

                <?php foreach ($paketTrip as $trip) : ?>

                    <tr>
                        <td><?= htmlspecialchars($trip['id_trip']) ?></td>
                        <td><?= htmlspecialchars($trip['nama_trip']) ?></td>
                        <td><?= htmlspecialchars($trip['destinasi']) ?></td>
                        <td>Rp <?= number_format($trip['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($trip['tanggal_berangkat']) ?></td>
                        <td><?= htmlspecialchars($trip['kuota']) ?></td>
                        <td><?= htmlspecialchars($trip['status_paket']) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else : ?>

                <tr>
                    <td colspan="7">Belum ada data paket trip.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>