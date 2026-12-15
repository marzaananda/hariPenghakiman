<?php

session_start();

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../auth/form.php");
    exit;
}

require_once __DIR__ . '/../model/Pendaftaran.php';

$pendaftaran = new Pendaftaran();

$action = $_GET['action'] ?? 'index';

// 1. Mengubah status pendaftaran
if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id_pendaftaran'] ?? 0);
    $status = $_POST['status'] ?? '';

    $allowedStatus = ['Menunggu', 'Dikonfirmasi', 'Ditolak'];

    if ($id <= 0 || !in_array($status, $allowedStatus, true)) {
        header("Location: PendaftaranController.php?error=invalid_input");
        exit;
    }

    if ($pendaftaran->updateStatus($id, $status)) {
        header("Location: PendaftaranController.php?success=status_updated");
        exit;
    }

    header("Location: PendaftaranController.php?error=update_failed");
    exit;
}

// 2. Menghapus data pendaftaran
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id_pendaftaran'] ?? 0);

    if ($id <= 0) {
        header("Location: PendaftaranController.php?error=invalid_input");
        exit;
    }

    if ($pendaftaran->delete($id)) {
        header("Location: PendaftaranController.php?success=deleted");
        exit;
    }

    header("Location: PendaftaranController.php?error=delete_failed");
    exit;
}

// 3. Menampilkan seluruh data pendaftaran
$daftarPendaftaran = $pendaftaran->getAllWithTrip();

require_once __DIR__ . '/../dashboard/pendaftaran/index.php';