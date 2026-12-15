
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

    $data = [
        'nama_trip' => trim($_POST['nama_trip'] ?? ''),
        'destinasi' => trim($_POST['destinasi'] ?? ''),
        'harga' => (float) ($_POST['harga'] ?? 0),
        'tanggal_berangkat' => $_POST['tanggal_berangkat'] ?? '',
        'kuota' => (int) ($_POST['kuota'] ?? 0),
        'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        'gambar' => trim($_POST['gambar'] ?? '')
    ];

    if (
        $data['nama_trip'] === '' ||
        $data['destinasi'] === '' ||
        $data['harga'] <= 0 ||
        $data['tanggal_berangkat'] === '' ||
        $data['kuota'] <= 0
    ) {
        header("Location: PaketTripController.php?action=create&error=empty");
        exit;
    }

    if ($trip->create($data)) {
        header("Location: PaketTripController.php?success=created");
        exit;
    }

    header("Location: PaketTripController.php?action=create&error=failed");
    exit;
}

// Menampilkan daftar paket
$paketTrip = $trip->getAll();

require_once __DIR__ . '/../dashboard/trip/index.php';
