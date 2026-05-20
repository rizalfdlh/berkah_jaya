<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: ' . $_ENV['APP_URL'] . '/pengguna');
    exit;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA
|--------------------------------------------------------------------------
*/

$iduser   = $_POST['iduser']   ?? '';
$namauser = $_POST['namauser'] ?? '';
$levels   = $_POST['levels']   ?? '';
$pasword  = $_POST['pasword']  ?? '';
$status   = $_POST['status']   ?? '';

/*
|--------------------------------------------------------------------------
| UPDATE DATA
|--------------------------------------------------------------------------
*/

if (!empty($iduser)) {

    /*
    |--------------------------------------------------------------------------
    | UPDATE DENGAN PASSWORD BARU
    |--------------------------------------------------------------------------
    */

    if (!empty($pasword)) {

        $stmt = $pdo->prepare("
            UPDATE tbuser
            SET
                namauser = :namauser,
                levels   = :levels,
                pasword  = :pasword,
                status   = :status
            WHERE iduser = :iduser
        ");

        $stmt->execute([

            'namauser' => $namauser,
            'levels'   => $levels,
            'pasword'  => password_hash($pasword, PASSWORD_DEFAULT),
            'status'   => $status,
            'iduser'   => $iduser

        ]);
    } else {

        /*
        |--------------------------------------------------------------------------
        | UPDATE TANPA PASSWORD
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            UPDATE tbuser
            SET
                namauser = :namauser,
                levels   = :levels,
                status   = :status
            WHERE iduser = :iduser
        ");

        $stmt->execute([

            'namauser' => $namauser,
            'levels'   => $levels,
            'status'   => $status,
            'iduser'   => $iduser

        ]);
    }

    $_SESSION['success'] = 'Data pengguna berhasil diupdate';
} else {

    /*
    |--------------------------------------------------------------------------
    | GENERATE KDUSER
    |--------------------------------------------------------------------------
    */

    $query = $pdo->query("
        SELECT kduser
        FROM tbuser
        ORDER BY iduser DESC
        LIMIT 1
    ");

    $last = $query->fetch(pdo::FETCH_ASSOC);

    if ($last) {

        $num = (int) substr($last['kduser'], 3);
        $num++;
    } else {

        $num = 1;
    }

    $kduser = 'U' . str_pad($num, 3, '0', STR_PAD_LEFT);

    /*
    |--------------------------------------------------------------------------
    | INSERT
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        INSERT INTO tbuser (
            kduser,
            namauser,
            levels,
            pasword,
            status
        ) VALUES (
            :kduser,
            :namauser,
            :levels,
            :pasword,
            :status
        )
    ");

    $stmt->execute([

        'kduser'   => $kduser,
        'namauser' => $namauser,
        'levels'   => $levels,
        'pasword'  => password_hash($pasword, PASSWORD_DEFAULT),
        'status'   => $status

    ]);

    $_SESSION['success'] = 'Data pengguna berhasil ditambahkan';
}

header('Location: ' . $_ENV['APP_URL'] . '/pengguna');
exit;
