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
    <title>Dashboard Sementara</title>
</head>

<body>

    <h1>Login Berhasil!</h1>

    <p>
        Selamat datang. Anda berhasil masuk ke dashboard.
    </p>

    <p>
        ID Pengguna:
        <?php echo htmlspecialchars((string) $_SESSION['id_pengguna']); ?>
    </p>
    <a href="../controller/PaketTripController.php">
        Kelola Paket Trip
    </a>
    <a href="../controller/PendaftaranController.php">Kelola Pendaftaran</a>
    <form action="../controller/LogoutController.php" method="POST">
        <button type="submit">Logout</button>
    </form>

</body>

</html>