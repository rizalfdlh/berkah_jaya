<?php

session_start();

require_once '../../config/connection.php';

/*
|--------------------------------------------------------------------------
| DATATABLE REQUEST
|--------------------------------------------------------------------------
*/

$draw   = $_POST['draw']  ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 10;
$search = $_POST['search']['value'] ?? '';

$where  = "";
$params = [];

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

if (!empty($search)) {

    $where = " 
        WHERE 
            kdpelanggan   LIKE :search
            OR namapelanggan LIKE :search
            OR alamat LIKE :search
            OR status LIKE :search
    ";

    $params[':search'] = "%{$search}%";
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$stmtTotal = $pdo->prepare("
    SELECT COUNT(*) 
    FROM tbpelanggan
");

$stmtTotal->execute();

$recordsTotal = $stmtTotal->fetchColumn();

/*
|--------------------------------------------------------------------------
| TOTAL FILTER
|--------------------------------------------------------------------------
*/

$stmtFilter = $pdo->prepare("
    SELECT COUNT(*) 
    FROM tbpelanggan
    $where
");

$stmtFilter->execute($params);

$recordsFiltered = $stmtFilter->fetchColumn();

/*
|--------------------------------------------------------------------------
| GET DATA
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM tbpelanggan
    $where
    ORDER BY idpelanggan DESC
    LIMIT :start, :length
");

/*
|--------------------------------------------------------------------------
| BIND SEARCH
|--------------------------------------------------------------------------
*/

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

/*
|--------------------------------------------------------------------------
| BIND LIMIT
|--------------------------------------------------------------------------
*/

$stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
$stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);

$stmt->execute();

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| DATA OUTPUT
|--------------------------------------------------------------------------
*/

$data = [];
$no   = $start + 1;

foreach ($result as $row) {

    $badge = $row['status'] == 'AKTIF'
        ? '<span class="badge bg-success">AKTIF</span>'
        : '<span class="badge bg-danger">NONAKTIF</span>';

    $aksi = '
        <button 
            class="btn btn-warning btn-sm btnEdit"

            data-id="' . $row['idpelanggan'] . '"
            data-kode="' . $row['kdpelanggan'] . '"
            data-nama="' . $row['namapelanggan'] . '"
            data-alamat="' . htmlspecialchars($row['alamat']) . '"
            data-status="' . $row['status'] . '">

            <i class="bi bi-pencil-square"></i>
        </button>

        <button 
            class="btn btn-danger btn-sm btnDelete"

            data-id="' . $row['idpelanggan'] . '"
            data-nama="' . $row['namapelanggan'] . '">

            <i class="bi bi-trash"></i>
        </button>
    ';

    $data[] = [
        'no'              => $no++,
        'kdpelanggan'     => $row['kdpelanggan'],
        'namapelanggan'   => $row['namapelanggan'],
        'alamat'          => $row['alamat'],
        'status'          => $badge,
        'aksi'            => $aksi
    ];
}

/*
|--------------------------------------------------------------------------
| JSON RESPONSE
|--------------------------------------------------------------------------
*/

$output = [
    "draw"            => intval($draw),
    "recordsTotal"    => intval($recordsTotal),
    "recordsFiltered" => intval($recordsFiltered),
    "data"            => $data
];

echo json_encode($output);
