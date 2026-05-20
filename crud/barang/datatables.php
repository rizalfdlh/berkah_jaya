<?php

require_once '../../config/connection.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 10;
$search = $_POST['search']['value'] ?? '';

$where = '';

$params = [];

if (!empty($search)) {

    $where = "WHERE 
        kdbarang   LIKE :search
        OR kdkategori LIKE :search
        OR namabarang LIKE :search
        OR satuan LIKE :search
        OR status LIKE :search
    ";

    $params[':search'] = "%{$search}%";
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$totalQuery = $pdo->query("
    SELECT COUNT(*) as total
    FROM tbbarang
");

$totalData = $totalQuery->fetch(PDO::FETCH_ASSOC)['total'];

/*
|--------------------------------------------------------------------------
| FILTERED DATA
|--------------------------------------------------------------------------
*/

$stmtFiltered = $pdo->prepare("
    SELECT COUNT(*) as total
    FROM tbbarang
    $where
");

$stmtFiltered->execute($params);

$totalFiltered = $stmtFiltered->fetch(PDO::FETCH_ASSOC)['total'];

/*
|--------------------------------------------------------------------------
| GET DATA
|--------------------------------------------------------------------------
*/

$query = "
    SELECT
        idbarang,
        kdbarang,
        kdkategori,
        namabarang,
        satuan,
        hargabeli,
        hargajual,
        margin,
        status
    FROM tbbarang
    $where
    ORDER BY idbarang DESC
";

if ($length != -1) {

    $query .= " LIMIT :start, :length";
}

$stmt = $pdo->prepare($query);

foreach ($params as $key => $value) {

    $stmt->bindValue($key, $value);
}

if ($length != -1) {

    $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
    $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
}

$stmt->execute();

$data = [];

$no = $start + 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $data[] = [

        'no'          => $no++,

        'kdbarang'    => $row['kdbarang'],

        'kdkategori'  => $row['kdkategori'],

        'namabarang'  => $row['namabarang'],

        'satuan'      => $row['satuan'],

        'hargabeli'   => $row['hargabeli'],

        'hargajual'   => $row['hargajual'],

        'margin'      => $row['margin'],

        'status'      => $row['status'],

        'aksi' => '
            <button
                class="btn btn-warning btn-sm btnEdit"

                data-id="' . $row['idbarang'] . '"
                data-kdbarang="' . $row['kdbarang'] . '"
                data-kdkategori="' . $row['kdkategori'] . '"
                data-namabarang="' . $row['namabarang'] . '"
                data-satuan="' . $row['satuan'] . '"
                data-hargabeli="' . $row['hargabeli'] . '"
                data-hargajual="' . $row['hargajual'] . '"
                data-margin="' . $row['margin'] . '"
                data-status="' . $row['status'] . '">

               <i class="bi bi-pencil-square"></i>
            </button>

            <button
                class="btn btn-danger btn-sm btnDelete"

                data-id="' . $row['idbarang'] . '"
                data-nama="' . $row['namabarang'] . '">

                <i class="bi bi-trash"></i>
            </button>
        '
    ];
}

echo json_encode([

    'draw'            => intval($draw),

    'recordsTotal'    => intval($totalData),

    'recordsFiltered' => intval($totalFiltered),

    'data'            => $data

]);
