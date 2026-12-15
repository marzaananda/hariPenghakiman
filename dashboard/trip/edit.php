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
    <title>Edit Paket Trip - Pesona Indonesia</title>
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
                    <h1>Edit Paket Trip</h1>
                    <p class="page-subtitle">Perbarui informasi, kuota, status ketersediaan, atau foto destinasi paket.</p>
                </div>
                <a href="PaketTripController.php" class="btn btn-outline">&larr; Kembali ke Daftar Paket</a>
            </div>

            <?php if (isset($_GET['error'])) : ?>
                <div class="alert alert-error">
                    <?php
                    if ($_GET['error'] === 'empty') {
                        echo "Mohon lengkapi data wajib dengan benar.";
                    } elseif ($_GET['error'] === 'invalid_image') {
                        echo "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
                    } elseif ($_GET['error'] === 'file_too_large') {
                        echo "Ukuran gambar maksimal 2 MB.";
                    } elseif ($_GET['error'] === 'upload_failed') {
                        echo "Gagal mengunggah file gambar ke server.";
                    } elseif ($_GET['error'] === 'failed') {
                        echo "Gagal memperbarui data paket.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <section class="form-card">
                <form action="PaketTripController.php?action=update" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id_trip" value="<?= (int) $paket['id_trip']; ?>">

                    <div class="form-group">
                        <label for="nama_trip">Nama Trip</label>
                        <input type="text" id="nama_trip" name="nama_trip" class="form-control" value="<?= htmlspecialchars($paket['nama_trip']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="destinasi">Destinasi</label>
                        <input type="text" id="destinasi" name="destinasi" class="form-control" value="<?= htmlspecialchars($paket['destinasi']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga per Orang (Rp)</label>
                        <input type="number" id="harga" name="harga" class="form-control" min="1" step="0.01" value="<?= htmlspecialchars($paket['harga']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_berangkat">Tanggal Keberangkatan</label>
                        <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" class="form-control" value="<?= htmlspecialchars($paket['tanggal_berangkat']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="kuota">Kuota Peserta</label>
                        <input type="number" id="kuota" name="kuota" class="form-control" min="1" value="<?= htmlspecialchars($paket['kuota']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Perjalanan</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control"><?= htmlspecialchars($paket['deskripsi'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <?php if (!empty($paket['gambar'])) : ?>
                            <img
                                src="../imagesguua/<?= htmlspecialchars($paket['gambar']); ?>"
                                alt="<?= htmlspecialchars($paket['nama_trip']); ?>"
                                class="img-preview"
                            >
                            <span class="form-help">File tersimpan: <?= htmlspecialchars($paket['gambar']); ?></span>
                        <?php else : ?>
                            <span class="form-help">Belum ada foto untuk paket ini.</span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Ganti Foto Destinasi (Opsional)</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <span class="form-help">Biarkan kosong jika tidak ingin mengganti foto. Maksimal 2 MB (JPG/PNG/WEBP).</span>
                    </div>

                    <div class="form-group">
                        <label for="status_paket">Status Paket</label>
                        <select id="status_paket" name="status_paket" class="form-control" required>
                            <option value="Tersedia" <?= $paket['status_paket'] === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="Tidak Tersedia" <?= $paket['status_paket'] === 'Tidak Tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">Simpan Perubahan</button>
                        <a href="PaketTripController.php" class="btn btn-outline">Batal</a>
                    </div>

                </form>
            </section>

        </main>

    </div>

</body>
</html>