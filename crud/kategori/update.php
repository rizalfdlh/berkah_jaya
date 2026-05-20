<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

/*
|--------------------------------------------------------------------------
| INSERT
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    if (!empty($_POST['idkategori'])) {

        $stmt = $mysqli->prepare("
            UPDATE tbkategori
            SET
                namakategori = :namakategori,
                status       = :status
            WHERE idkategori = :idkategori
        ");

        $stmt->execute([

            ':namakategori' => strtoupper($_POST['namakategori']),
            ':status'       => strtoupper($_POST['status']),
            ':idkategori'   => $_POST['idkategori']

        ]);

        $_SESSION['success'] = 'Data kategori berhasil diupdate';

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | INSERT
    |--------------------------------------------------------------------------
    */

    $cek = $mysqli->query("
        SELECT MAX(idkategori) as max_id
        FROM tbkategori
    ");

    $row = $cek->fetch(PDO::FETCH_ASSOC);

    $nextId = $row['max_id'] + 1;

    $kode = 'K' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

    $stmt = $mysqli->prepare("
        INSERT INTO tbkategori (
            kdkategori,
            namakategori,
            status
        ) VALUES (
            :kdkategori,
            :namakategori,
            :status
        )
    ");

    $stmt->execute([

        ':kdkategori'   => $kode,
        ':namakategori' => strtoupper($_POST['namakategori']),
        ':status'       => strtoupper($_POST['status'])

    ]);

    $_SESSION['success'] = 'Data kategori berhasil ditambahkan';

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
