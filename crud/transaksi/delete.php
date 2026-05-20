<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

$id = $_GET['id'] ?? 0;

try {

    $pdo->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | AMBIL NO NOTA
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT notajl
        FROM tbtrxjual
        WHERE idnotajl = ?
    ");

    $stmt->execute([$id]);

    $trx = $stmt->fetch(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA
    |--------------------------------------------------------------------------
    */

    if (!$trx) {

        throw new Exception('Data transaksi tidak ditemukan');
    }

    $notajl = $trx['notajl'];

    /*
    |--------------------------------------------------------------------------
    | HAPUS DETAIL
    |--------------------------------------------------------------------------
    */

    $stmtDetail = $pdo->prepare("
        DELETE FROM detailjual
        WHERE notajl = ?
    ");

    $stmtDetail->execute([$notajl]);

    /*
    |--------------------------------------------------------------------------
    | HAPUS HEADER
    |--------------------------------------------------------------------------
    */

    $stmtHeader = $pdo->prepare("
        DELETE FROM tbtrxjual
        WHERE idnotajl = ?
    ");

    $stmtHeader->execute([$id]);

    $pdo->commit();

    $_SESSION['success'] = 'Data transaksi berhasil dihapus';
} catch (Exception $e) {

    $pdo->rollBack();

    $_SESSION['error'] = $e->getMessage();
}

header('Location: ' . $_ENV['APP_URL'] . '/transaksi');

exit;
