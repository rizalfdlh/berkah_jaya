<?php

require_once __DIR__ . '/../../config/connection.php';

$request = $_POST;

$start  = (int) ($request['start'] ?? 0);
$length = (int) ($request['length'] ?? 10);

$search = trim($request['search']['value'] ?? '');

$where  = '';
$params = [];

if ($search !== '') {

    $where = "
        WHERE
            kduser   LIKE :search
            OR namauser LIKE :search
            OR levels LIKE :search
            OR status LIKE :search
    ";

    $params['search'] = "%{$search}%";
}

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$totalQuery = $pdo->query("
    SELECT COUNT(*)
    FROM tbuser
");

$totalData = $totalQuery->fetchColumn();

/*
|--------------------------------------------------------------------------
| MAIN QUERY
|--------------------------------------------------------------------------
*/

$query = "
    SELECT
        iduser,
        kduser,
        namauser,
        levels,
        status
    FROM tbuser
    {$where}
    ORDER BY iduser DESC
";

if ($length != -1) {

    $query .= " LIMIT {$start}, {$length}";
}

$stmt = $pdo->prepare($query);

$stmt->execute($params);

$data = [];

$no = $start + 1;

while ($row = $stmt->fetch(pdo::FETCH_ASSOC)) {

    $data[] = [

        'no'       => $no++,
        'kduser'   => $row['kduser'],
        'namauser' => $row['namauser'],
        'levels'   => strtoupper($row['levels']),
        'status'   => strtoupper($row['status']),

        'aksi' => '

            <button
                type="button"
                class="btn btn-sm btn-warning btnEdit"

                style="box-shadow:0 2px 6px rgba(0,0,0,0.15);"

                data-id="' . $row['iduser'] . '"
                data-kduser="' . $row['kduser'] . '"
                data-nama="' . htmlspecialchars($row['namauser']) . '"
                data-level="' . $row['levels'] . '"
                data-status="' . $row['status'] . '">

                <i class="bi bi-pencil-square"></i> 
            </button>
            <button
                type="button"
                class="btn btn-sm btn-danger btnDelete"

                style="box-shadow:0 2px 6px rgba(0,0,0,0.15);"

                data-id="' . $row['iduser'] . '"
                data-nama="' . htmlspecialchars($row['namauser']) . '">

                <i class="bi bi-trash"></i>
            </button>

        '

    ];
}

/*
|--------------------------------------------------------------------------
| FILTERED TOTAL
|--------------------------------------------------------------------------
*/

$filteredQuery = $pdo->prepare("
    SELECT COUNT(*)
    FROM tbuser
    {$where}
");

$filteredQuery->execute($params);

$totalFiltered = $filteredQuery->fetchColumn();

/*
|--------------------------------------------------------------------------
| JSON RESPONSE
|--------------------------------------------------------------------------
*/

header('Content-Type: application/json');

echo json_encode([

    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data

]);
