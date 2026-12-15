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

    $statusAllowed = ['Tersedia', 'Tidak Tersedia'];
    $statusPaket = $_POST['status_paket'] ?? 'Tersedia';
    if (!in_array($statusPaket, $statusAllowed, true)) {
        $statusPaket = 'Tersedia';
    }

    $data = [
        'nama_trip' => trim($_POST['nama_trip'] ?? ''),
        'destinasi' => trim($_POST['destinasi'] ?? ''),
        'harga' => (float) ($_POST['harga'] ?? 0),
        'tanggal_berangkat' => $_POST['tanggal_berangkat'] ?? '',
        'kuota' => (int) ($_POST['kuota'] ?? 0),
        'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        'gambar' => trim($_POST['gambar'] ?? ''),
        'status_paket' => $statusPaket
    ];

    if (
        $data['nama_trip'] === '' ||
        $data['destinasi'] === '' ||
        $data['harga'] <= 0 ||
        $data['tanggal_berangkat'] === '' ||
        $data['kuota'] <= 0
    ) {
        header("Location: PaketTripController.php?action=edit&id=$id&error=empty");
        exit;
    }

    if ($trip->update($id, $data)) {
        header("Location: PaketTripController.php?success=updated");
        exit;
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