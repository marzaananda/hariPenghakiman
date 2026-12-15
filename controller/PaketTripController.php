<?php

session_start();

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../auth/form.php");
    exit;
}

require_once __DIR__ . '/../model/PaketTrip.php';

$trip = new PaketTrip();

$action = $_GET['action'] ?? 'index';

// Menampilkan formulir tambah paket
if ($action === 'create') {
    require_once __DIR__ . '/../dashboard/trip/create.php';
    exit;
}

// Menyimpan data paket
if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $namaTrip         = trim($_POST['nama_trip'] ?? '');
    $destinasi        = trim($_POST['destinasi'] ?? '');
    $harga            = (float) ($_POST['harga'] ?? 0);
    $tanggalBerangkat = $_POST['tanggal_berangkat'] ?? '';
    $kuota            = (int) ($_POST['kuota'] ?? 0);
    $deskripsi        = trim($_POST['deskripsi'] ?? '');

    // 1. Validasi input teks terlebih dahulu sebelum memproses file
    if (
        $namaTrip === '' ||
        $destinasi === '' ||
        $harga <= 0 ||
        $tanggalBerangkat === '' ||
        $kuota <= 0
    ) {
        header("Location: PaketTripController.php?action=create&error=empty");
        exit;
    }

    // 2. Proses upload gambar jika admin memilih file
    $namaGambar   = '';
    $tujuanUpload = '';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            header("Location: PaketTripController.php?action=create&error=upload_failed");
            exit;
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $fileName   = $_FILES['gambar']['name'];
        $fileSize   = $_FILES['gambar']['size'];
        $fileTmp    = $_FILES['gambar']['tmp_name'];
        $ext        = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Cek ekstensi file
        if (!in_array($ext, $allowedExt, true)) {
            header("Location: PaketTripController.php?action=create&error=invalid_image");
            exit;
        }

        // Cek ukuran maksimal 2 MB (2 * 1024 * 1024 byte)
        if ($fileSize > 2097152) {
            header("Location: PaketTripController.php?action=create&error=file_too_large");
            exit;
        }

        // Buat nama file unik agar file dengan nama sama tidak saling menimpa
        $namaGambar   = uniqid('trip_') . '.' . $ext;
        $tujuanUpload = __DIR__ . '/../imagesguua/' . $namaGambar;

        if (!move_uploaded_file($fileTmp, $tujuanUpload)) {
            header("Location: PaketTripController.php?action=create&error=upload_failed");
            exit;
        }
    }

    $data = [
        'nama_trip'         => $namaTrip,
        'destinasi'         => $destinasi,
        'harga'             => $harga,
        'tanggal_berangkat' => $tanggalBerangkat,
        'kuota'             => $kuota,
        'deskripsi'         => $deskripsi,
        'gambar'            => $namaGambar
    ];

    if ($trip->create($data)) {
        header("Location: PaketTripController.php?success=created");
        exit;
    }

    // Hapus file jika ternyata query database gagal
    if ($tujuanUpload !== '' && file_exists($tujuanUpload)) {
        unlink($tujuanUpload);
    }

    header("Location: PaketTripController.php?action=create&error=failed");
    exit;
}

// Menampilkan formulir edit paket
if ($action === 'edit') {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header("Location: PaketTripController.php?error=invalid_id");
        exit;
    }

    $paket = $trip->getById($id);

    if (!$paket) {
        header("Location: PaketTripController.php?error=not_found");
        exit;
    }

    require_once __DIR__ . '/../dashboard/trip/edit.php';
    exit;
}

// Menyimpan perubahan data paket
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id_trip'] ?? 0);

    if ($id <= 0) {
        header("Location: PaketTripController.php?error=invalid_id");
        exit;
    }

    // Ambil data lama untuk mengecek keberadaan paket dan nama file gambar lama
    $paketLama = $trip->getById($id);

    if (!$paketLama) {
        header("Location: PaketTripController.php?error=not_found");
        exit;
    }

    $statusAllowed = ['Tersedia', 'Tidak Tersedia'];
    $statusPaket = $_POST['status_paket'] ?? 'Tersedia';
    if (!in_array($statusPaket, $statusAllowed, true)) {
        $statusPaket = 'Tersedia';
    }

    $namaTrip         = trim($_POST['nama_trip'] ?? '');
    $destinasi        = trim($_POST['destinasi'] ?? '');
    $harga            = (float) ($_POST['harga'] ?? 0);
    $tanggalBerangkat = $_POST['tanggal_berangkat'] ?? '';
    $kuota            = (int) ($_POST['kuota'] ?? 0);
    $deskripsi        = trim($_POST['deskripsi'] ?? '');

    if (
        $namaTrip === '' ||
        $destinasi === '' ||
        $harga <= 0 ||
        $tanggalBerangkat === '' ||
        $kuota <= 0
    ) {
        header("Location: PaketTripController.php?action=edit&id=$id&error=empty");
        exit;
    }

    // Default gunakan nama gambar lama
    $gambarLama         = $paketLama['gambar'] ?? '';
    $namaGambar         = $gambarLama;
    $tujuanUpload       = '';
    $gambarBaruDiunggah = false;

    // Cek apakah admin memilih file gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            header("Location: PaketTripController.php?action=edit&id=$id&error=upload_failed");
            exit;
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $fileName   = $_FILES['gambar']['name'];
        $fileSize   = $_FILES['gambar']['size'];
        $fileTmp    = $_FILES['gambar']['tmp_name'];
        $ext        = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt, true)) {
            header("Location: PaketTripController.php?action=edit&id=$id&error=invalid_image");
            exit;
        }

        if ($fileSize > 2097152) {
            header("Location: PaketTripController.php?action=edit&id=$id&error=file_too_large");
            exit;
        }

        $namaGambar         = uniqid('trip_') . '.' . $ext;
        $tujuanUpload       = __DIR__ . '/../imagesguua/' . $namaGambar;
        $gambarBaruDiunggah = true;

        if (!move_uploaded_file($fileTmp, $tujuanUpload)) {
            header("Location: PaketTripController.php?action=edit&id=$id&error=upload_failed");
            exit;
        }
    }

    $data = [
        'nama_trip'         => $namaTrip,
        'destinasi'         => $destinasi,
        'harga'             => $harga,
        'tanggal_berangkat' => $tanggalBerangkat,
        'kuota'             => $kuota,
        'deskripsi'         => $deskripsi,
        'gambar'            => $namaGambar,
        'status_paket'      => $statusPaket
    ];

    if ($trip->update($id, $data)) {
        // Jika upload foto baru berhasil, hapus file foto lama dari folder imagesguua
        if ($gambarBaruDiunggah && $gambarLama !== '') {
            $pathGambarLama = __DIR__ . '/../imagesguua/' . $gambarLama;
            if (file_exists($pathGambarLama)) {
                unlink($pathGambarLama);
            }
        }

        header("Location: PaketTripController.php?success=updated");
        exit;
    }

    // Jika query update gagal, hapus foto baru yang terlanjur diunggah
    if ($gambarBaruDiunggah && $tujuanUpload !== '' && file_exists($tujuanUpload)) {
        unlink($tujuanUpload);
    }

    header("Location: PaketTripController.php?action=edit&id=$id&error=failed");
    exit;
}

// Menghapus data paket
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id_trip'] ?? 0);

    if ($id <= 0) {
        header("Location: PaketTripController.php?error=invalid_id");
        exit;
    }

    $status = $trip->delete($id);

    if ($status === 'deleted') {
        header("Location: PaketTripController.php?success=deleted");
        exit;
    }

    if ($status === 'in_use') {
        header("Location: PaketTripController.php?error=in_use");
        exit;
    }

    if ($status === 'not_found') {
        header("Location: PaketTripController.php?error=not_found");
        exit;
    }

    header("Location: PaketTripController.php?error=delete_failed");
    exit;
}

// Menampilkan daftar paket
$paketTrip = $trip->getAll();

require_once __DIR__ . '/../dashboard/trip/index.php';
