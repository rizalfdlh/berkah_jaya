<?php

session_start();

require_once '../../config/connection.php';

$id = $_GET['id'] ?? 0;

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    DELETE FROM tbbarang
    WHERE idbarang = :id
");

$stmt->execute([
    ':id' => $id
]);

$_SESSION['success'] = 'Data barang berhasil dihapus';

header('Location: ../../barang');
exit;
