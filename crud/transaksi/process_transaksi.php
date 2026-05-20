<!-- C:\laragon\www\berkah_jaya\crud\transaksi\process_transaksi.php -->
<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    try {

        $pdo->beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | HEADER TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $notajl = is_array($_POST['notajl'])
            ? $_POST['notajl'][0]
            : $_POST['notajl'];

        $tgjul = is_array($_POST['tgjul'])
            ? $_POST['tgjul'][0]
            : $_POST['tgjul'];

        $tgltempo = is_array($_POST['tgltempo'])
            ? $_POST['tgltempo'][0]
            : $_POST['tgltempo'];

        $kdpelanggan = $_POST['kdpelanggan'];

        $kduser = $_SESSION['kduser'] ?? 'SYSTEM';

        /*
        |--------------------------------------------------------------------------
        | GRAND TOTAL
        |--------------------------------------------------------------------------
        */

        $grandtotal = 0;

        $qtyList       = $_POST['qty'] ?? [];
        $hargaList     = $_POST['hargajual'] ?? [];

        foreach ($qtyList as $index => $qty) {

            $harga = preg_replace(
                '/[^0-9]/',
                '',
                $hargaList[$index]
            );

            $grandtotal += ((float)$qty * (float)$harga);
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
        | DETAIL TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $kdbarangList  = $_POST['kdbarang'] ?? [];
        $qtyList       = $_POST['qty'] ?? [];
        $hargajualList = $_POST['hargajual'] ?? [];
        $subtotalList  = $_POST['subtotal'] ?? [];

        foreach ($kdbarangList as $index => $kdbarang) {

            /*
            |--------------------------------------------------------------------------
            | SKIP JIKA KD BARANG KOSONG
            |--------------------------------------------------------------------------
            */

            if (empty($kdbarang)) {
                continue;
            }

            $qty = $qtyList[$index];

            $hargajual = preg_replace(
                '/[^0-9]/',
                '',
                $hargajualList[$index]
            );

            $subtotal = preg_replace(
                '/[^0-9]/',
                '',
                $subtotalList[$index]
            );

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

        $pdo->rollBack();

        $_SESSION['error'] = $e->getMessage();

        header('Location: ' . $_ENV['APP_URL'] . '/transaksi');

        exit;
    }
}
