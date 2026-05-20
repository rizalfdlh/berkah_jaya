<?php

require_once __DIR__ . '/../../config/connection.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/*
|--------------------------------------------------------------------------
| GET ID
|--------------------------------------------------------------------------
*/

$id = $_GET['id'] ?? 0;

/*
|--------------------------------------------------------------------------
| LOGO PATH
|--------------------------------------------------------------------------
*/

$logoPath = realpath(
    __DIR__ . '/../../assets/file/logo2.png'
);

/*
|--------------------------------------------------------------------------
| HEADER TRANSAKSI
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT 
        t.idnotajl,
        t.notajl,
        t.tgjul,
        t.tgltempo,
        t.totalbayar,
        t.kdpelanggan,
        t.kduser,

        p.namapelanggan,
        p.alamat,

        u.namauser

    FROM tbtrxjual t

    LEFT JOIN tbpelanggan p
        ON t.kdpelanggan = p.kdpelanggan

    LEFT JOIN tbuser u
        ON t.kduser = u.kduser

    WHERE t.idnotajl = ?
");

$stmt->execute([$id]);

$trx = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trx) {

    die('Data transaksi tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DETAIL TRANSAKSI
|--------------------------------------------------------------------------
*/

$stmtDetail = $pdo->prepare("
    SELECT 
        d.iddetail,
        d.notajl,
        d.kdbarang,
        d.hargajual,
        d.jumlah,
        d.subtotal,
        b.namabarang
    FROM detailjual d

    LEFT JOIN tbbarang b
        ON d.kdbarang = b.kdbarang

    WHERE d.notajl = ?
");

$stmtDetail->execute([$trx['notajl']]);

$detailList = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| HTML PDF
|--------------------------------------------------------------------------
*/

$html = '
<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <style>

        @page {
            margin: 15px;
        }

        body {

            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            color: #000;

        }

        .line {

            border-bottom: 2px solid #000;
            margin-top: 10px;
            margin-bottom: 15px;

        }

        .info {

            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;

        }

        .info td {

            padding: 4px 6px;
            vertical-align: top;

        }

        .table-barang {

            width: 100%;
            border-collapse: collapse;

        }

        .table-barang th,
        .table-barang td {

            border: 1px solid #000;
            padding: 7px;

        }

        .table-barang th {

            background: #f1f1f1;

        }

        .text-center {

            text-align: center;

        }

        .text-right {

            text-align: right;

        }

        .footer {

            margin-top: 60px;

        }

        .ttd {

            width: 100%;
            text-align: center;

        }

        .ttd td {

            padding-top: 70px;

        }

    </style>

</head>

<body>

    <!-- HEADER -->
    <table width="100%" cellspacing="0" cellpadding="0">

        <tr>

            <!-- LOGO + INFO TOKO -->
            <td width="65%" valign="top">

                <table width="100%" cellspacing="0" cellpadding="0">

                    <tr>

                        <td width="18%" valign="top">

                            <img 
                                src="' . $logoPath . '" 
                                style="
                                    width:80px;
                                    height:auto;
                                "
                            >

                        </td>

                        <td width="82%" valign="top">

                            <div style="
                                font-size:24px;
                                font-weight:bold;
                                margin-bottom:5px;
                            ">
                                ' . $_ENV['APP_NAME'] . '
                            </div>

                            <div style="
                                font-size:12px;
                                line-height:1.5;
                            ">
                                ' . $_ENV['APP_ADDRESS'] . '<br>
                                Telp : ' . $_ENV['APP_PHONE'] . '
                            </div>

                        </td>

                    </tr>

                </table>

            </td>

            <!-- JUDUL -->
            <td width="35%" align="right" valign="middle">

                <div style="
                    font-size:26px;
                    font-weight:bold;
                    border:2px solid #000;
                    padding:10px;
                    text-align:center;
                ">
                    SURAT JALAN
                </div>

            </td>

        </tr>

    </table>

    <div class="line"></div>

    <!-- INFO -->
    <table class="info">

        <tr>

            <!-- KIRI -->
            <td width="58%">

                <table width="100%" cellspacing="0" cellpadding="0">

                    <tr>

                        <td width="28%">
                            <strong>Pelanggan</strong>
                        </td>

                        <td width="72%">
                            : ' . htmlspecialchars($trx['namapelanggan']) . '
                        </td>

                    </tr>

                    <tr>

                        <td valign="top">
                            <strong>Alamat</strong>
                        </td>

                        <td>
                            : ' . htmlspecialchars($trx['alamat']) . '
                        </td>

                    </tr>

                </table>

            </td>

            <!-- KANAN -->
            <td width="42%">

                <table width="100%" cellspacing="0" cellpadding="0">

                    <tr>

                        <td width="42%">
                            <strong>No Invoice</strong>
                        </td>

                        <td width="58%">
                            : ' . htmlspecialchars($trx['notajl']) . '
                        </td>

                    </tr>

                    <tr>

                        <td>
                            <strong>Tanggal</strong>
                        </td>

                        <td>
                            : ' . date('d-m-Y', strtotime($trx['tgjul'])) . '
                        </td>

                    </tr>

                    <tr>

                        <td>
                            <strong>Jatuh Tempo</strong>
                        </td>

                        <td>
                            : ' . date('d-m-Y', strtotime($trx['tgltempo'])) . '
                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

    <!-- TABLE -->
    <table class="table-barang">

        <thead>

            <tr>

                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="12%">Qty</th>
                <th width="20%">Subtotal</th>

            </tr>

        </thead>

        <tbody>
';

/*
|--------------------------------------------------------------------------
| LOOP DETAIL
|--------------------------------------------------------------------------
*/

$no = 1;

foreach ($detailList as $detail) {

    $html .= '

        <tr>

            <td class="text-center">
                ' . $no++ . '
            </td>

            <td>
                ' . htmlspecialchars($detail['namabarang']) . '
            </td>

            <td class="text-center">
                ' . number_format($detail['jumlah']) . '
            </td>

            <td class="text-right">
                Rp ' . number_format($detail['subtotal'], 0, ',', '.') . '
            </td>

        </tr>
    ';
}

$html .= '

        <tr>

            <td colspan="3" class="text-right">
                <strong>Total Bayar</strong>
            </td>

            <td class="text-right">
                <strong>
                    Rp ' . number_format($trx['totalbayar'], 0, ',', '.') . '
                </strong>
            </td>

        </tr>

        </tbody>

    </table>

    <!-- FOOTER -->
    <div class="footer">

        <table class="ttd">

            <tr>

                <td width="33%">
                    Penerima / Pembeli
                </td>

                <td width="33%">
                    Bagian Pengiriman
                </td>

                <td width="33%">
                    Petugas Gudang
                </td>

            </tr>

        </table>

    </div>

</body>

</html>
';

/*
|--------------------------------------------------------------------------
| DOMPDF
|--------------------------------------------------------------------------
*/

$options = new Options();

$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');
$options->set('isHtml5ParserEnabled', true);

$options->setChroot(__DIR__ . '/../../');
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

/*
|--------------------------------------------------------------------------
| OUTPUT
|--------------------------------------------------------------------------
*/

$dompdf->stream(

    'Surat_Jalan_' . $trx['notajl'] . '.pdf',

    ['Attachment' => false]

);
