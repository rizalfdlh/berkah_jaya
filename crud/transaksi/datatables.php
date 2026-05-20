<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

header('Content-Type: application/json');

try {

    $draw   = isset($_POST['draw']) ? (int) $_POST['draw'] : 1;
    $start  = isset($_POST['start']) ? (int) $_POST['start'] : 0;
    $length = isset($_POST['length']) ? (int) $_POST['length'] : 10;

    $search = $_POST['search']['value'] ?? '';

    $where = "";
    $params = [];

    if (!empty($search)) {

        $where = "
            WHERE 
                t.notajl LIKE ?
                OR t.kdpelanggan LIKE ?
                OR p.namapelanggan LIKE ?
                OR t.kduser LIKE ?
                OR u.namauser LIKE ?
        ";

        $keyword = "%{$search}%";

        $params = [
            $keyword,
            $keyword,
            $keyword,
            $keyword,
            $keyword
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL DATA
    |--------------------------------------------------------------------------
    */

    $stmtTotal = $pdo->query("
        SELECT COUNT(*) as total
        FROM tbtrxjual
    ");

    $recordsTotal = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];

    /*
    |--------------------------------------------------------------------------
    | TOTAL FILTER
    |--------------------------------------------------------------------------
    */

    $stmtFilter = $pdo->prepare("
        SELECT COUNT(*) as total

        FROM tbtrxjual t

        LEFT JOIN tbpelanggan p
            ON t.kdpelanggan = p.kdpelanggan

        LEFT JOIN tbuser u
            ON t.kduser = u.kduser

        $where
    ");

    $stmtFilter->execute($params);

    $recordsFiltered = $stmtFilter->fetch(PDO::FETCH_ASSOC)['total'];

    /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT 
            t.idnotajl,
            t.notajl,
            t.tgjul,
            t.tgltempo,
            t.totalbayar,

            t.kdpelanggan,
            p.namapelanggan,

            t.kduser,
            u.namauser

        FROM tbtrxjual t

        LEFT JOIN tbpelanggan p
            ON t.kdpelanggan = p.kdpelanggan

        LEFT JOIN tbuser u
            ON t.kduser = u.kduser

        $where

        ORDER BY t.idnotajl DESC
    ";

    if ($length != -1) {

        $sql .= " LIMIT $start, $length";
    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = [];

    $no = $start + 1;

    foreach ($result as $row) {

        $aksi = '
        

            <a 
                href="' . $_ENV['APP_URL'] . '/duplikat-transaksi?id=' . $row['idnotajl'] . '"
                class="btn btn-success btn-sm">

                <i class="bi bi-files"></i>

            </a>

            <a 
                href="' . $_ENV['APP_URL'] . '/crud/transaksi/surat-jalan.php?id=' . $row['idnotajl'] . '" 
                target="_blank"
                class="btn btn-sm btn-primary">

                <i class="bi bi-file-earmark-pdf"></i>

            </a>

            <button
                type="button"
                class="btn btn-danger btn-sm btnDelete"

                data-id="' . $row['idnotajl'] . '"
                data-nota="' . $row['notajl'] . '">

                <i class="bi bi-trash"></i>

            </button>

        ';

        $data[] = [

            'no'            => $no++,
            'notajl'        => $row['notajl'],
            'tgjul'         => $row['tgjul'],
            'tgltempo'      => $row['tgltempo'],
            'totalbayar'    => 'Rp ' . number_format($row['totalbayar'], 0, ',', '.'),
            'kdpelanggan'   => $row['namapelanggan'],
            'kduser'        => $row['namauser'],
            'aksi'          => $aksi

        ];
    }

    echo json_encode([

        "draw" => $draw,
        "recordsTotal" => (int) $recordsTotal,
        "recordsFiltered" => (int) $recordsFiltered,
        "data" => $data

    ]);
} catch (Exception $e) {

    echo json_encode([

        "draw" => 1,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => $e->getMessage()

    ]);
}
