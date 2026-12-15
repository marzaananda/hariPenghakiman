<?php

require_once __DIR__ . '/../model/PaketTrip.php';
require_once __DIR__ . '/../model/Pendaftaran.php';

$trip = new PaketTrip();
$pendaftaran = new Pendaftaran();

$action = $_GET['action'] ?? 'index';

// 1. Menampilkan halaman detail paket trip
if ($action === 'detail') {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    $paket = $trip->getById($id);

    if (!$paket || $paket['status_paket'] !== 'Tersedia') {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    require_once __DIR__ . '/../open-trip/detail.php';
    exit;
}

// 2. Menampilkan formulir pendaftaran customer
if ($action === 'register') {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    $paket = $trip->getById($id);

    if (!$paket || $paket['status_paket'] !== 'Tersedia' || (int) $paket['kuota'] <= 0) {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    require_once __DIR__ . '/../open-trip/register.php';
    exit;
}

// 3. Memproses dan menyimpan pendaftaran customer
if ($action === 'submit_register' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $idTrip = (int) ($_POST['id_trip'] ?? 0);

    if ($idTrip <= 0) {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    $paket = $trip->getById($idTrip);

    if (!$paket || $paket['status_paket'] !== 'Tersedia') {
        header("Location: OpenTripController.php?error=not_available");
        exit;
    }

    $data = [
        'id_trip' => $idTrip,
        'nama_customer' => trim($_POST['nama_customer'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'no_whatsapp' => trim($_POST['no_whatsapp'] ?? ''),
        'jumlah_peserta' => (int) ($_POST['jumlah_peserta'] ?? 0)
    ];

    if (
        $data['nama_customer'] === '' ||
        $data['email'] === '' ||
        $data['no_whatsapp'] === ''
    ) {
        header("Location: OpenTripController.php?action=register&id=$idTrip&error=empty");
        exit;
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        header("Location: OpenTripController.php?action=register&id=$idTrip&error=invalid_email");
        exit;
    }

    if ($data['jumlah_peserta'] <= 0 || $data['jumlah_peserta'] > (int) $paket['kuota']) {
        header("Location: OpenTripController.php?action=register&id=$idTrip&error=invalid_quota");
        exit;
    }

    if ($pendaftaran->create($data)) {
        header("Location: OpenTripController.php?action=register&id=$idTrip&success=registered");
        exit;
    }

    header("Location: OpenTripController.php?action=register&id=$idTrip&error=failed");
    exit;
}

// 4. Menampilkan daftar paket Open Trip yang tersedia untuk customer
$paketTersedia = $trip->getAvailable();

require_once __DIR__ . '/../open-trip/index.php';