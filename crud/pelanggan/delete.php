<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

if (!isset($_GET['id'])) {

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM tbpelanggan
    WHERE idpelanggan = :idpelanggan
");

$stmt->execute([

    ':idpelanggan' => $_GET['id']

]);

$_SESSION['success'] = 'Data pelanggan berhasil dihapus';

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
