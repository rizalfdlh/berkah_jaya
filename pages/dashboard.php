<?php

require_once __DIR__ . '/../config/connection.php';

/*
|--------------------------------------------------------------------------
| FILTER BULAN & TAHUN
|--------------------------------------------------------------------------
*/

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

/*
|--------------------------------------------------------------------------
| TOTAL PELANGGAN
|--------------------------------------------------------------------------
*/

$stmtPelanggan = $pdo->query("
    SELECT COUNT(*) as total
    FROM tbpelanggan
    WHERE status = 'AKTIF'
");

$totalPelanggan = $stmtPelanggan->fetch(PDO::FETCH_ASSOC)['total'];

/*
|--------------------------------------------------------------------------
| TOTAL BAYAR
|--------------------------------------------------------------------------
*/

$stmtBayar = $pdo->prepare("
    SELECT SUM(totalbayar) as total
    FROM tbtrxjual
    WHERE MONTH(tgjul) = ?
    AND YEAR(tgjul) = ?
");

$stmtBayar->execute([$bulan, $tahun]);

$totalBayar = $stmtBayar->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| TOTAL TRANSAKSI BULAN
|--------------------------------------------------------------------------
*/

$stmtBulan = $pdo->prepare("
    SELECT COUNT(*) as total
    FROM tbtrxjual
    WHERE MONTH(tgjul) = ?
    AND YEAR(tgjul) = ?
");

$stmtBulan->execute([$bulan, $tahun]);

$totalBulan = $stmtBulan->fetch(PDO::FETCH_ASSOC)['total'];

/*
|--------------------------------------------------------------------------
| TOTAL MARGIN AKTIF
|--------------------------------------------------------------------------
*/

$stmtMargin = $pdo->prepare("
    SELECT 
        SUM(d.jumlah * b.margin) as totalmargin

    FROM detailjual d

    LEFT JOIN tbbarang b
        ON d.kdbarang = b.kdbarang

    LEFT JOIN tbtrxjual t
        ON d.notajl = t.notajl

    WHERE MONTH(t.tgjul) = ?
    AND YEAR(t.tgjul) = ?
    AND t.tgltempo >= CURDATE()
");

$stmtMargin->execute([$bulan, $tahun]);

$totalMargin = $stmtMargin->fetch(PDO::FETCH_ASSOC)['totalmargin'] ?? 0;

/*
|--------------------------------------------------------------------------
| DATA JATUH TEMPO
|--------------------------------------------------------------------------
*/

$stmtTempo = $pdo->prepare("
    SELECT 
        t.notajl,
        t.tgltempo,
        t.totalbayar,
        p.namapelanggan

    FROM tbtrxjual t

    LEFT JOIN tbpelanggan p
        ON t.kdpelanggan = p.kdpelanggan

    WHERE MONTH(t.tgjul) = ?
    AND YEAR(t.tgjul) = ?

    ORDER BY t.tgltempo ASC
");

$stmtTempo->execute([$bulan, $tahun]);

$listTempo = $stmtTempo->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-heading">

    <div class="page-title">

        <div class="row">

            <div class="col-12 col-md-6 order-md-1 order-last">

                <h3>Dashboard</h3>

                <p class="text-subtitle text-muted">
                    Monitoring transaksi dan pelanggan
                </p>

            </div>

        </div>

    </div>

    <section class="section">

        <!-- FILTER -->
        <div class="row mb-3">

            <div class="col-md-4">

                <form method="GET">

                    <div class="input-group">

                        <select
                            name="bulan"
                            class="form-select">

                            <?php

                            $namaBulan = [

                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember'

                            ];

                            foreach ($namaBulan as $key => $value):

                            ?>

                                <option
                                    value="<?= sprintf('%02d', $key) ?>"
                                    <?= $bulan == sprintf('%02d', $key) ? 'selected' : '' ?>>

                                    <?= $value ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <select
                            name="tahun"
                            class="form-select">

                            <?php for ($i = date('Y') - 5; $i <= date('Y') + 1; $i++): ?>

                                <option
                                    value="<?= $i ?>"
                                    <?= $tahun == $i ? 'selected' : '' ?>>

                                    <?= $i ?>

                                </option>

                            <?php endfor; ?>

                        </select>

                        <!-- FILTER -->
                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-funnel"></i>

                            Filter

                        </button>

                        <!-- RESET -->
                        <a
                            href="<?= $_ENV['APP_URL'] ?>/dashboard"
                            class="btn btn-secondary">

                            <i class="bi bi-arrow-clockwise"></i>

                            Reset

                        </a>

                    </div>

                </form>

            </div>

        </div>

        <!-- CARD -->
        <div class="row">

            <!-- TOTAL PELANGGAN -->
            <div class="col-12 col-md-3">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Total Pelanggan
                                </h6>

                                <h3 class="mb-0">
                                    <?= number_format($totalPelanggan) ?>
                                </h3>

                            </div>

                            <div class="avatar avatar-lg bg-primary">

                                <span class="avatar-content">

                                    <i class="bi bi-people fs-3"></i>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- TOTAL BAYAR -->
            <div class="col-12 col-md-3">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Total Bayar
                                </h6>

                                <h4 class="mb-0">
                                    Rp <?= number_format($totalBayar, 0, ',', '.') ?>
                                </h4>

                            </div>

                            <div class="avatar avatar-lg bg-success">

                                <span class="avatar-content">

                                    <i class="bi bi-cash-stack fs-3"></i>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- TOTAL MARGIN -->
            <div class="col-12 col-md-3">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Margin Aktif
                                </h6>

                                <h4 class="mb-0">
                                    Rp <?= number_format($totalMargin, 0, ',', '.') ?>
                                </h4>

                            </div>

                            <div class="avatar avatar-lg bg-danger">

                                <span class="avatar-content">

                                    <i class="bi bi-graph-up-arrow fs-3"></i>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- TOTAL TRANSAKSI -->
            <div class="col-12 col-md-3">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Transaksi Bulan
                                </h6>

                                <h3 class="mb-0">
                                    <?= number_format($totalBulan) ?>
                                </h3>

                            </div>

                            <div class="avatar avatar-lg bg-warning">

                                <span class="avatar-content">

                                    <i class="bi bi-calendar-check fs-3"></i>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- TABLE -->
        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Data Jatuh Tempo
                </h4>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped" id="tableTempo">

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>No Invoice</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal Tempo</th>
                                <th>Total Bayar</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($listTempo as $index => $row): ?>

                                <?php

                                $today = date('Y-m-d');

                                if ($row['tgltempo'] < $today) {

                                    $status = '<span class="badge bg-danger">Terlambat</span>';
                                } elseif ($row['tgltempo'] == $today) {

                                    $status = '<span class="badge bg-warning">Hari Ini</span>';
                                } else {

                                    $status = '<span class="badge bg-success">Aktif</span>';
                                }

                                ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['notajl']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['namapelanggan']) ?>
                                    </td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($row['tgltempo'])) ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($row['totalbayar'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <?= $status ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>

<script>
    $(document).ready(function() {

        $('#tableTempo').DataTable({

            pageLength: 10,
            ordering: true,
            responsive: true

        });

    });
</script>