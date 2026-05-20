<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

if (!isset($_GET['id'])) {

    header('Location: ' . $_ENV['APP_URL'] . '/pengguna');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM tbuser
    WHERE iduser = :iduser
");

$stmt->execute([
    'iduser' => $id
]);

$_SESSION['success'] = 'Data pengguna berhasil dihapus';

header('Location: ' . $_ENV['APP_URL'] . '/pengguna');
exit;
