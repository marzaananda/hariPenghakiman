<?php
if (session_status() === PHP_SESSION_NONE) {
    header("Location: ../../controller/PaketTripController.php?action=create");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Trip - Pesona Indonesia</title>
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
                    <h1>Tambah Paket Trip</h1>
                    <p class="page-subtitle">Masukkan detail paket perjalanan Open Trip baru yang akan ditawarkan.</p>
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
                        echo "Gagal menyimpan data paket.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <section class="form-card">
                <form action="PaketTripController.php?action=store" method="POST" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="nama_trip">Nama Trip</label>
                        <input type="text" id="nama_trip" name="nama_trip" class="form-control" placeholder="contoh: Open Trip Gunung Bromo" required>
                    </div>

                    <div class="form-group">
                        <label for="destinasi">Destinasi</label>
                        <input type="text" id="destinasi" name="destinasi" class="form-control" placeholder="contoh: Jawa Timur" required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga per Orang (Rp)</label>
                        <input type="number" id="harga" name="harga" class="form-control" min="1" step="0.01" placeholder="contoh: 750000" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_berangkat">Tanggal Keberangkatan</label>
                        <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="kuota">Kuota Peserta</label>
                        <input type="number" id="kuota" name="kuota" class="form-control" min="1" placeholder="contoh: 15" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Perjalanan</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control" placeholder="Tuliskan fasilitas, itinerary singkat, atau titik kumpul..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Foto Destinasi</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <span class="form-help">Format: JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">Simpan Paket</button>
                        <a href="PaketTripController.php" class="btn btn-outline">Batal</a>
                    </div>

                </form>
            </section>

        </main>

    </div>

</body>
</html>