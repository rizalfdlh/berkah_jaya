<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| VALIDASI METHOD
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ' . $_ENV['APP_URL'] . '/transaksi');
    exit;
}

try {

    /*
    |--------------------------------------------------------------------------
    | START TRANSACTION
    |--------------------------------------------------------------------------
    */

    $pdo->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | HEADER TRANSAKSI
    |--------------------------------------------------------------------------
    */

    $notajl = is_array($_POST['notajl'] ?? null)
        ? ($_POST['notajl'][0] ?? '')
        : ($_POST['notajl'] ?? '');

    $tgjul = is_array($_POST['tgjul'] ?? null)
        ? ($_POST['tgjul'][0] ?? '')
        : ($_POST['tgjul'] ?? '');

    $tgltempo = is_array($_POST['tgltempo'] ?? null)
        ? ($_POST['tgltempo'][0] ?? '')
        : ($_POST['tgltempo'] ?? '');

    $kdpelanggan = trim($_POST['kdpelanggan'] ?? '');

    $kduser = $_SESSION['kduser'] ?? 'SYSTEM';

    /*
    |--------------------------------------------------------------------------
    | VALIDASI HEADER
    |--------------------------------------------------------------------------
    */

    if (empty($notajl)) {
        throw new Exception('No nota tidak boleh kosong');
    }

    if (empty($tgjul)) {
        throw new Exception('Tanggal jual tidak boleh kosong');
    }

    if (empty($kdpelanggan)) {
        throw new Exception('Pelanggan tidak boleh kosong');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL
    |--------------------------------------------------------------------------
    */

    $kdbarangList  = $_POST['kdbarang'] ?? [];
    $qtyList       = $_POST['qty'] ?? [];
    $hargajualList = $_POST['hargajual'] ?? [];
    $subtotalList  = $_POST['subtotal'] ?? [];

    if (empty($kdbarangList)) {

        throw new Exception('Detail barang kosong');
    }

    /*
    |--------------------------------------------------------------------------
    | GRAND TOTAL
    |--------------------------------------------------------------------------
    */

    $grandtotal = 0;

    foreach ($qtyList as $index => $qty) {

        $harga = preg_replace(
            '/[^0-9]/',
            '',
            $hargajualList[$index] ?? 0
        );

        $grandtotal += (
            (float)$qty *
            (float)$harga
        );
    }

    if ($grandtotal <= 0) {

        throw new Exception('Grand total tidak valid');
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE NOTA
    |--------------------------------------------------------------------------
    */

    $stmtCheck = $pdo->prepare("
        SELECT COUNT(*) 
        FROM tbtrxjual
        WHERE notajl = ?
    ");

    $stmtCheck->execute([$notajl]);

    $exists = $stmtCheck->fetchColumn();

    if ($exists > 0) {

        $notajl = 'JL' . date('YmdHis');
    }

    /*
    |--------------------------------------------------------------------------
    | INSERT HEADER
    |--------------------------------------------------------------------------
    */

    $stmtHeader = $pdo->prepare("
        INSERT INTO tbtrxjual
        (
            notajl,
            tgjul,
            tgltempo,
            totalbayar,
            kdpelanggan,
            kduser
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmtHeader->execute([

        $notajl,
        $tgjul,
        $tgltempo,
        $grandtotal,
        $kdpelanggan,
        $kduser

    ]);

    /*
    |--------------------------------------------------------------------------
    | INSERT DETAIL
    |--------------------------------------------------------------------------
    */

    foreach ($kdbarangList as $index => $kdbarang) {

        /*
        |--------------------------------------------------------------------------
        | SKIP BARANG KOSONG
        |--------------------------------------------------------------------------
        */

        if (empty($kdbarang)) {
            continue;
        }

        $qty = (float)($qtyList[$index] ?? 0);

        $hargajual = preg_replace(
            '/[^0-9]/',
            '',
            $hargajualList[$index] ?? 0
        );

        $subtotal = preg_replace(
            '/[^0-9]/',
            '',
            $subtotalList[$index] ?? 0
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DETAIL
        |--------------------------------------------------------------------------
        */

        if ($qty <= 0) {
            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | INSERT DETAIL
        |--------------------------------------------------------------------------
        */

        $stmtDetail = $pdo->prepare("
            INSERT INTO detailjual
            (
                notajl,
                kdbarang,
                hargajual,
                jumlah,
                subtotal
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");

        $stmtDetail->execute([

            $notajl,
            $kdbarang,
            $hargajual,
            $qty,
            $subtotal

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | COMMIT
    |--------------------------------------------------------------------------
    */

    $pdo->commit();

    $_SESSION['success'] = 'Transaksi berhasil disimpan';

    header('Location: ' . $_ENV['APP_URL'] . '/transaksi');
    exit;
} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | ROLLBACK
    |--------------------------------------------------------------------------
    */

    if ($pdo->inTransaction()) {

        $pdo->rollBack();
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    $_SESSION['error'] = $e->getMessage();

    header('Location: ' . $_ENV['APP_URL'] . '/transaksi');
    exit;
}
