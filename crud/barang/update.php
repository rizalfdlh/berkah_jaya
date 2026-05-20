<?php

session_start();

require_once '../../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $idbarang    = $_POST['idbarang'] ?? '';

    $kdkategori  = $_POST['kdkategori'];
    $namabarang  = strtoupper(trim($_POST['namabarang']));
    $satuan      = strtoupper(trim($_POST['satuan']));

    $hargabeli = preg_replace('/[^0-9]/', '', $_POST['hargabeli']);
    $hargajual = preg_replace('/[^0-9]/', '', $_POST['hargajual']);

    $hargabeli = (int) $hargabeli;
    $hargajual = (int) $hargajual;

    $margin = $hargajual - $hargabeli;

    $status      = $_POST['status'];

    /*
    |--------------------------------------------------------------------------
    | INSERT
    |--------------------------------------------------------------------------
    */

    if (empty($idbarang)) {

        $stmtKode = $pdo->prepare("
            SELECT MAX(idbarang) as max_id
            FROM tbbarang
        ");

        $stmtKode->execute();

        $dataKode = $stmtKode->fetch(PDO::FETCH_ASSOC);

        $urutan = (int)$dataKode['max_id'];
        $urutan++;

        $kdbarang = 'B-' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

        $stmtInsert = $pdo->prepare("
            INSERT INTO tbbarang (

                kdbarang,
                kdkategori,
                namabarang,
                satuan,
                hargabeli,
                hargajual,
                margin,
                status

            ) VALUES (

                :kdbarang,
                :kdkategori,
                :namabarang,
                :satuan,
                :hargabeli,
                :hargajual,
                :margin,
                :status
            )
        ");

        $stmtInsert->execute([

            ':kdbarang'    => $kdbarang,
            ':kdkategori'  => $kdkategori,
            ':namabarang'  => $namabarang,
            ':satuan'      => $satuan,
            ':hargabeli'   => $hargabeli,
            ':hargajual'   => $hargajual,
            ':margin'      => $margin,
            ':status'      => $status
        ]);

        $_SESSION['success'] = 'Data barang berhasil ditambahkan';
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */ else {

        $stmtUpdate = $pdo->prepare("
            UPDATE tbbarang
            SET

                kdkategori = :kdkategori,
                namabarang = :namabarang,
                satuan     = :satuan,
                hargabeli  = :hargabeli,
                hargajual  = :hargajual,
                margin     = :margin,
                status     = :status

            WHERE idbarang = :idbarang
        ");

        $stmtUpdate->execute([

            ':kdkategori'  => $kdkategori,
            ':namabarang'  => $namabarang,
            ':satuan'      => $satuan,
            ':hargabeli'   => $hargabeli,
            ':hargajual'   => $hargajual,
            ':margin'      => $margin,
            ':status'      => $status,
            ':idbarang'    => $idbarang
        ]);

        $_SESSION['success'] = 'Data barang berhasil diupdate';
    }

    header('Location: ../../barang');
    exit;
}
