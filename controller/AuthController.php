<?php
session_start();

require_once __DIR__ . '/../model/Auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../auth/form.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: ../auth/form.php?error=empty");
    exit;
}

$auth = new Auth();
$id_pengguna = $auth->login($email, $password);

if ($id_pengguna !== false) {
    session_regenerate_id(true);

    $_SESSION['id_pengguna'] = $id_pengguna;

    header("Location: ../dashboard/index.php");
    exit;
} else {
    header("Location: ../auth/form.php?error=invalid");
    exit;
}