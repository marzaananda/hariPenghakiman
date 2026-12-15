
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Trip</title>
</head>

<body>

    <h1>Tambah Paket Trip</h1>

    <a href="PaketTripController.php">Kembali ke Daftar Paket</a>

    <?php if (isset($_GET['error'])) : ?>
        <p style="color:red;">
            <?php
            if ($_GET['error'] === 'empty') {
                echo "Mohon lengkapi data dengan benar.";
            } elseif ($_GET['error'] === 'failed') {
                echo "Gagal menyimpan data paket.";
            }
            ?>
        </p>
    <?php endif; ?>

    <form action="PaketTripController.php?action=store" method="POST">

        <label>Nama Trip</label><br>
        <input type="text" name="nama_trip" required>
        <br><br>

        <label>Destinasi</label><br>
        <input type="text" name="destinasi" required>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="1" step="0.01" required>
        <br><br>

        <label>Tanggal Keberangkatan</label><br>
        <input type="date" name="tanggal_berangkat" required>
        <br><br>

        <label>Kuota Peserta</label><br>
        <input type="number" name="kuota" min="1" required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="5"></textarea>
        <br><br>

        <label>Nama File Gambar</label><br>
        <input type="text" name="gambar" placeholder="contoh: bromo.jpg">
        <br><br>

        <button type="submit">Simpan Paket</button>

    </form>

</body>
</html>
