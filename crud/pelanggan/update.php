<?php

session_start();

require_once '../../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $idpelanggan   = $_POST['idpelanggan'] ?? '';
    $namapelanggan = strtoupper(trim($_POST['namapelanggan']));
    $alamat        = strtoupper(trim($_POST['alamat']));
    $status        = $_POST['status'];

    /*
    |--------------------------------------------------------------------------
    | TAMBAH DATA
    |--------------------------------------------------------------------------
    */

    if (empty($idpelanggan)) {

        $stmtKode = $pdo->prepare("
            SELECT MAX(idpelanggan) as max_id
            FROM tbpelanggan
        ");

        $stmtKode->execute();

        $dataKode = $stmtKode->fetch(PDO::FETCH_ASSOC);

        $urutan = (int)$dataKode['max_id'];
        $urutan++;

        $kdpelanggan = 'C' . str_pad($urutan, 4, '0', STR_PAD_LEFT);

        $stmtInsert = $pdo->prepare("
            INSERT INTO tbpelanggan (
                kdpelanggan,
                namapelanggan,
                alamat,
                status
            ) VALUES (
                :kdpelanggan,
                :namapelanggan,
                :alamat,
                :status
            )
        ");

        $stmtInsert->execute([
            ':kdpelanggan'   => $kdpelanggan,
            ':namapelanggan' => $namapelanggan,
            ':alamat'        => $alamat,
            ':status'        => $status
        ]);

        $_SESSION['success'] = 'Data pelanggan berhasil ditambahkan';
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */ else {

        $stmtUpdate = $pdo->prepare("
            UPDATE tbpelanggan
            SET
                namapelanggan = :namapelanggan,
                alamat        = :alamat,
                status        = :status
            WHERE idpelanggan = :idpelanggan
        ");

        $stmtUpdate->execute([
            ':namapelanggan' => $namapelanggan,
            ':alamat'        => $alamat,
            ':status'        => $status,
            ':idpelanggan'   => $idpelanggan
        ]);

        $_SESSION['success'] = 'Data pelanggan berhasil diupdate';
    }

    header('Location: ../../pelanggan');
    exit;
}
