<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

if (!isset($_GET['id'])) {

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM tbkategori
    WHERE idkategori = :idkategori
");

$stmt->execute([

    ':idkategori' => $_GET['id']

]);

$_SESSION['success'] = 'Data kategori berhasil dihapus';

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
