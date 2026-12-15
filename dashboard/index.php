<?php
session_start();

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../auth/form.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pesona Indonesia</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div>
                <div class="sidebar-brand">
                    <a href="index.php">Pesona Indonesia</a>
                    <small>Admin Panel</small>
                </div>

                <nav class="sidebar-nav">
                    <a href="index.php" class="active">Dashboard</a>
                    <a href="../controller/PaketTripController.php">Kelola Paket Trip</a>
                    <a href="../controller/PendaftaranController.php">Kelola Pendaftaran</a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <a href="../controller/OpenTripController.php" target="_blank">Lihat Website</a>
                <a href="../controller/LogoutController.php">Logout</a>
            </div>
        </aside>

        <main class="main-content">

            <div class="page-header">
                <div>
                    <h1>Dashboard Admin</h1>
                    <p class="page-subtitle">Ringkasan navigasi untuk mengelola paket Open Trip dan pendaftaran customer.</p>
                </div>
            </div>

            <section class="card-grid">

                <div class="card">
                    <div>
                        <h2>Kelola Paket Trip</h2>
                        <p>Tambah paket perjalanan baru, perbarui harga, kuota, foto destinasi, atau atur ketersediaan paket.</p>
                    </div>
                    <div>
                        <a href="../controller/PaketTripController.php" class="btn">Buka Paket Trip</a>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <h2>Kelola Pendaftaran</h2>
                        <p>Lihat daftar customer yang mendaftar, cek kontak email atau WhatsApp, dan ubah status konfirmasi.</p>
                    </div>
                    <div>
                        <a href="../controller/PendaftaranController.php" class="btn">Buka Pendaftaran</a>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <h2>Halaman Customer</h2>
                        <p>Tinjau langsung tampilan katalog paket Open Trip sebagaimana dilihat oleh pengunjung website.</p>
                    </div>
                    <div>
                        <a href="../controller/OpenTripController.php" target="_blank" class="btn btn-outline">Buka Katalog</a>
                    </div>
                </div>

            </section>

        </main>

    </div>

</body>
</html>