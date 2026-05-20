<?php

session_start();

require_once __DIR__ . '/../../config/connection.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 10;
$search = $_POST['search']['value'] ?? '';

$where = "";

if (!empty($search)) {

    $where = " 
        WHERE 
            kdkategori LIKE :search
            OR namakategori LIKE :search
            OR status LIKE :search
    ";
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$totalQuery = $pdo->query("SELECT COUNT(*) FROM tbkategori");
$totalData  = $totalQuery->fetchColumn();

/*
|--------------------------------------------------------------------------
| FILTER DATA
|--------------------------------------------------------------------------
*/

$filterQuery = $pdo->prepare("
    SELECT COUNT(*)
    FROM tbkategori
    $where
");

if (!empty($search)) {

    $filterQuery->bindValue(
        ':search',
        "%$search%",
        PDO::PARAM_STR
    );
}

$filterQuery->execute();

$totalFilter = $filterQuery->fetchColumn();

/*
|--------------------------------------------------------------------------
| GET DATA
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT *
    FROM tbkategori
    $where
    ORDER BY idkategori DESC
";

if ($length != -1) {

    $sql .= " LIMIT :start, :length";
}

$query = $pdo->prepare($sql);

if (!empty($search)) {

    $query->bindValue(
        ':search',
        "%$search%",
        PDO::PARAM_STR
    );
}

if ($length != -1) {

    $query->bindValue(':start', (int)$start, PDO::PARAM_INT);
    $query->bindValue(':length', (int)$length, PDO::PARAM_INT);
}

$query->execute();

$data = [];

$no = $start + 1;

while ($row = $query->fetch(PDO::FETCH_ASSOC)) {

    $badge = $row['status'] == 'AKTIF'
        ? '<span class="badge bg-success">AKTIF</span>'
        : '<span class="badge bg-danger">NONAKTIF</span>';

    $aksi = '
    
        <button
            class="btn btn-warning btn-sm btnEdit"

            data-id="' . $row['idkategori'] . '"
            data-kode="' . $row['kdkategori'] . '"
            data-nama="' . $row['namakategori'] . '"
            data-status="' . $row['status'] . '">

            <i class="bi bi-pencil-square"></i>

        </button>

        <button
            class="btn btn-danger btn-sm btnDelete"

            data-id="' . $row['idkategori'] . '"
            data-nama="' . $row['namakategori'] . '">

            <i class="bi bi-trash"></i>

        </button>
    ';

    $data[] = [

        'no'           => $no++,
        'kdkategori'   => $row['kdkategori'],
        'namakategori' => $row['namakategori'],
        'status'       => $badge,
        'aksi'         => $aksi

    ];
}

echo json_encode([

    "draw"            => intval($draw),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFilter),
    "data"            => $data

]);
