<?php

require_once __DIR__ . '/../../config/connection.php';

/*
|--------------------------------------------------------------------------
| GET ID TRANSAKSI
|--------------------------------------------------------------------------
*/

$idnotajl = $_GET['id'] ?? '';

if (empty($idnotajl)) {

    die('ID transaksi tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| HEADER TRANSAKSI
|--------------------------------------------------------------------------
*/

$stmtHeader = $pdo->prepare("
    SELECT 
        t.*,
        p.namapelanggan

    FROM tbtrxjual t

    LEFT JOIN tbpelanggan p
        ON t.kdpelanggan = p.kdpelanggan

    WHERE t.idnotajl = ?
");

$stmtHeader->execute([$idnotajl]);

$trxHeader = $stmtHeader->fetch(PDO::FETCH_ASSOC);

if (!$trxHeader) {

    die('Data transaksi tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DETAIL TRANSAKSI
|--------------------------------------------------------------------------
*/

$stmtDetail = $pdo->prepare("
    SELECT 
        d.*,
        b.namabarang,
        b.margin
    FROM detailjual d
    LEFT JOIN tbbarang b
        ON b.kdbarang = d.kdbarang
    WHERE d.notajl = ?
");

$stmtDetail->execute([

    $trxHeader['notajl']

]);

$detailList = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

// BARANG
$stmtBarang = $pdo->prepare("
    SELECT 
        kdbarang,
        kdkategori,
        namabarang,
        satuan,
        hargabeli,
        hargajual,
        margin,
        status
    FROM tbbarang
    WHERE status = 'AKTIF'
    ORDER BY kdbarang ASC
");
$stmtBarang->execute();
$barangList = $stmtBarang->fetchAll(PDO::FETCH_ASSOC);

// PELANGGAN
$stmtPelanggan = $pdo->prepare("
    SELECT 
        kdpelanggan,
        namapelanggan,
        status
    FROM tbpelanggan
    WHERE status = 'AKTIF'
    ORDER BY kdpelanggan ASC
");

$stmtPelanggan->execute();
$pelangganList = $stmtPelanggan->fetchAll(PDO::FETCH_ASSOC);

// TRANSAKSI
$stmtTrx = $pdo->prepare("
    SELECT 
        idnotajl,
        notajl,
        tgjul,
        tgltempo,
        totalbayar,
        kdpelanggan,
        kduser
    FROM tbtrxjual
    ORDER BY idnotajl DESC
    LIMIT 1
");

$stmtTrx->execute();
$trx = $stmtTrx->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| GENERATE NOTA BARU
|--------------------------------------------------------------------------
*/

$urutan = 1;
if ($trx) {
    $urutan = $trx['idnotajl'] + 1;
}
$notajl = 'JL' . date('Ymd') . str_pad($urutan, 3, '0', STR_PAD_LEFT);
?>
<style>
    #tableDetail {
        min-width: 1600px;
    }

    #tableDetail th,
    #tableDetail td {
        vertical-align: middle;
        white-space: nowrap;
    }

    #tableDetail input.form-control {
        min-width: 120px;
    }

    #tableDetail .barang {
        min-width: 260px;
    }

    #tableDetail .qty {
        min-width: 80px;
    }

    #tableDetail .subtotal,
    #tableDetail .hargajual,
    #tableDetail .margin {
        min-width: 140px;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<form
    action="<?= $_ENV['APP_URL'] ?>/crud/transaksi/process_transaksi.php"
    method="POST">
    <div class="page-heading">

        <div class="page-title">

            <div class="row">

                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detail Transaksi</h3>
                </div>

                <div class="col-12 col-md-6 order-md-2 order-first">

                    <nav
                        aria-label="breadcrumb"
                        class="breadcrumb-header float-start float-lg-end">

                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">

                                <a href="<?= $_ENV['APP_URL'] ?>/transaksi">
                                    Transaksi
                                </a>

                            </li>

                            <li class="breadcrumb-item active">
                                Detail Transaksi
                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

        <section class="section">

            <div class="card">

                <div class="card-body">
                    <!-- PELANGGAN + AKSI -->
                    <div class="row mb-4 align-items-end">

                        <div class="col-md-6">

                            <label class="form-label">
                                Nama Pelanggan
                            </label>

                            <input
                                type="hidden"
                                name="kdpelanggan"
                                id="kdpelanggan"
                                value="<?= htmlspecialchars($trxHeader['kdpelanggan']) ?>">

                            <input
                                type="text"
                                id="namapelanggan"
                                class="form-control"
                                list="listPelanggan"
                                value="<?= htmlspecialchars($trxHeader['namapelanggan']) ?>"
                                placeholder="Pilih / ketik pelanggan"
                                required>

                            <datalist id="listPelanggan">

                                <?php foreach ($pelangganList as $pelanggan): ?>

                                    <option
                                        value="<?= htmlspecialchars($pelanggan['namapelanggan']) ?>"
                                        data-kdpelanggan="<?= htmlspecialchars($pelanggan['kdpelanggan']) ?>">

                                        <?= htmlspecialchars($pelanggan['kdpelanggan']) ?> -
                                        <?= htmlspecialchars($pelanggan['namapelanggan']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </datalist>

                        </div>

                        <!-- BUTTON AKSI -->
                        <div class="col-md-6 text-end">

                            <div class="d-flex justify-content-end gap-2">

                                <button
                                    type="button"
                                    class="btn btn-success"
                                    id="btnTambahRow">

                                    <i class="bi bi-plus-lg"></i>
                                    Tambah Barang

                                </button>

                                <button
                                    type="button"
                                    class="btn btn-danger"
                                    id="btnHapusRow">

                                    <i class="bi bi-trash"></i>
                                    Hapus Baris

                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- TABLE -->
                    <div class="table-responsive">

                        <table
                            class="table table-bordered align-middle"
                            id="tableDetail">

                            <thead class="table-light">

                                <tr>

                                    <th>
                                        No
                                    </th>

                                    <th>
                                        No Nota
                                    </th>

                                    <th>
                                        Tgl Jual
                                    </th>

                                    <th>
                                        Tgl Tempo
                                    </th>

                                    <th>
                                        Barang
                                    </th>

                                    <th>
                                        Qty
                                    </th>

                                    <th>
                                        Harga Jual
                                    </th>

                                    <th>
                                        Margin
                                    </th>

                                    <th>
                                        Subtotal
                                    </th>

                                </tr>

                            </thead>

                            <tbody id="tbodyDetail">

                                <?php if (!empty($detailList)): ?>

                                    <?php foreach ($detailList as $index => $detail): ?>

                                        <tr>

                                            <td class="text-center nomor">
                                                <?= $index + 1 ?>
                                            </td>

                                            <!-- NOTA -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="notajl"
                                                    class="form-control"
                                                    value="<?= $notajl ?>"
                                                    readonly>

                                            </td>

                                            <!-- TGL JUAL -->
                                            <td>

                                                <input
                                                    type="date"
                                                    name="tgjul"
                                                    class="form-control"
                                                    value="<?= date('Y-m-d') ?>"
                                                    required>

                                            </td>

                                            <!-- TGL TEMPO -->
                                            <td>

                                                <input
                                                    type="date"
                                                    name="tgltempo"
                                                    class="form-control"
                                                    value="<?= $trxHeader['tgltempo'] ?>">

                                            </td>

                                            <!-- BARANG -->
                                            <td>

                                                <input
                                                    type="hidden"
                                                    name="kdbarang[]"
                                                    class="kdbarang"
                                                    value="<?= $detail['kdbarang'] ?>">

                                                <input
                                                    type="text"
                                                    class="form-control barang"
                                                    list="listBarang"
                                                    value="<?= $detail['kdbarang'] ?> - <?= $detail['namabarang'] ?>"
                                                    required>

                                            </td>

                                            <!-- QTY -->
                                            <td>

                                                <input
                                                    type="number"
                                                    name="qty[]"
                                                    class="form-control qty"
                                                    min="1"
                                                    value="<?= $detail['jumlah'] ?>"
                                                    required>

                                            </td>

                                            <!-- HARGA -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="hargajual[]"
                                                    class="form-control hargajual"
                                                    value="Rp <?= number_format($detail['hargajual'], 0, ',', '.') ?>"
                                                    readonly>

                                            </td>

                                            <!-- MARGIN -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="margin[]"
                                                    class="form-control margin"
                                                    value="Rp <?= number_format($detail['margin'], 0, ',', '.') ?>"
                                                    readonly>

                                            </td>

                                            <!-- SUBTOTAL -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="subtotal[]"
                                                    class="form-control subtotal"
                                                    value="Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?>"
                                                    readonly>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                    <!-- TOTAL -->
                    <div class="row mt-3">

                        <div class="col-md-4 ms-auto">

                            <label class="form-label">
                                Grand Total
                            </label>

                            <input
                                type="text"
                                name="grandtotal"
                                id="grandtotal"
                                class="form-control"
                                value="Rp 0"
                                readonly>

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-4 text-end">

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Simpan Transaksi

                        </button>

                    </div>

                </div>

            </div>
            <?php if (isset($_SESSION['success'])) : ?>

                <script>
                    Swal.fire({

                        icon: 'success',
                        title: 'Berhasil',
                        text: <?= json_encode($_SESSION['success']) ?>,
                        showConfirmButton: false,
                        timer: 2000

                    });
                </script>

                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])) : ?>

                <script>
                    Swal.fire({

                        icon: 'error',
                        title: 'Error',
                        text: <?= json_encode($_SESSION['error']) ?>

                    });
                </script>

                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
        </section>

    </div>

</form>

<!-- DATALIST BARANG -->
<datalist id="listBarang">

    <?php foreach ($barangList as $barang): ?>

        <option
            value="<?= htmlspecialchars($barang['kdbarang']) ?> - <?= htmlspecialchars($barang['namabarang']) ?>"

            data-kdbarang="<?= htmlspecialchars($barang['kdbarang']) ?>"
            data-hargajual="<?= $barang['hargajual'] ?>"
            data-margin="<?= $barang['margin'] ?>">

        </option>

    <?php endforeach; ?>

</datalist>

<script>
    /*
    |--------------------------------------------------------------------------
    | ALERT KONFIRMASI SEBELUM SUBMIT
    |--------------------------------------------------------------------------
    */

    $(document).ready(function() {

        $('form').on('submit', function(e) {

            e.preventDefault();

            let form = this;

            Swal.fire({
                icon: 'question',
                title: 'Simpan Transaksi?',
                text: 'Pastikan data transaksi sudah benar',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        });

    });
</script>

<script>
    /*
    |--------------------------------------------------------------------------
    | NAMA PELANGGAN
    |--------------------------------------------------------------------------
    */
    $(document).on('change', '#namapelanggan', function() {

        let value = $(this).val();

        let option = $('#listPelanggan option').filter(function() {

            return $(this).val() === value;

        });

        let kdpelanggan = option.data('kdpelanggan') || '';

        $('#kdpelanggan').val(kdpelanggan);

    });
</script>

<script>
    /*
    |--------------------------------------------------------------------------
    | FORMAT RUPIAH
    |--------------------------------------------------------------------------
    */

    function formatRupiah(angka) {

        angka = parseFloat(angka) || 0;

        return 'Rp ' + angka.toLocaleString('id-ID');

    }

    /*
    |--------------------------------------------------------------------------
    | CLEAR RUPIAH
    |--------------------------------------------------------------------------
    */

    function clearRupiah(rupiah) {

        return parseFloat(

            String(rupiah)
            .replace(/Rp/g, '')
            .replace(/\./g, '')
            .replace(/,/g, '')
            .trim()

        ) || 0;

    }

    /*
    |--------------------------------------------------------------------------
    | AUTO ISI HARGA
    |--------------------------------------------------------------------------
    */

    $(document).on('change', '.barang', function() {

        let row = $(this).closest('tr');

        let valueBarang = $(this).val();

        let option = $('#listBarang option').filter(function() {

            return $(this).val() === valueBarang;

        });

        let kdbarang = option.data('kdbarang') || '';
        let hargajual = option.data('hargajual') || 0;
        let margin = option.data('margin') || 0;

        /*
        |--------------------------------------------------------------------------
        | SIMPAN KD BARANG
        |--------------------------------------------------------------------------
        */

        row.find('.kdbarang').val(kdbarang);

        /*
        |--------------------------------------------------------------------------
        | AUTO ISI HARGA
        |--------------------------------------------------------------------------
        */

        row.find('.hargajual').val(

            formatRupiah(hargajual)

        );

        row.find('.margin').val(

            formatRupiah(margin)

        );

        hitungSubtotal(row);

    });

    $(document).on('keyup change', '.qty', function() {

        let row = $(this).closest('tr');

        hitungSubtotal(row);

    });

    function hitungSubtotal(row) {

        let qty = parseFloat(

            row.find('.qty').val()

        ) || 0;

        let harga = clearRupiah(

            row.find('.hargajual').val()

        );

        let subtotal = qty * harga;

        row.find('.subtotal').val(

            formatRupiah(subtotal)

        );

        hitungGrandTotal();

    }

    /*
    |--------------------------------------------------------------------------
    | GRAND TOTAL
    |--------------------------------------------------------------------------
    */

    function hitungGrandTotal() {

        let total = 0;

        $('#tbodyDetail tr').each(function() {

            let qty = parseFloat(

                $(this).find('.qty').val()

            ) || 0;

            let harga = clearRupiah(

                $(this).find('.hargajual').val()

            );

            total += qty * harga;

        });

        $('#grandtotal').val(

            formatRupiah(total)

        );

    }

    /*
|--------------------------------------------------------------------------
| TAMBAH ROW
|--------------------------------------------------------------------------
*/

    $(document).on('click', '#btnTambahRow', function() {

        let row = `
    
        <tr>

            <td class="text-center nomor"></td>

            <!-- NOTA -->
            <td>

                <input
                    type="text"
                    name="notajl"
                    class="form-control"
                    value="<?= $notajl ?>"
                    readonly>

            </td>

            <!-- TGL JUAL -->
            <td>

                <input
                    type="date"
                    name="tgjul"
                    class="form-control"
                    value="<?= date('Y-m-d') ?>"
                    required>

            </td>

            <!-- TGL TEMPO -->
            <td>

                <input
                    type="date"
                    name="tgltempo"
                    class="form-control">

            </td>
            <!-- BARANG -->
            <td>

                <input
                    type="hidden"
                    name="kdbarang[]"
                    class="kdbarang">

                <input
                    type="text"
                    class="form-control barang"
                    list="listBarang"
                    placeholder="Pilih barang"
                    required>

            </td>

            <!-- QTY -->
            <td>

                <input
                    type="number"
                    name="qty[]"
                    class="form-control qty"
                    min="1"
                    value="1"
                    required>

            </td>

            <!-- HARGA JUAL -->
            <td>

                <input
                    type="text"
                    name="hargajual[]"
                    class="form-control hargajual"
                    value="Rp 0"
                    readonly>

            </td>

            <!-- MARGIN -->
            <td>

                <input
                    type="text"
                    name="margin[]"
                    class="form-control margin"
                    value="Rp 0"
                    readonly>

            </td>

            <!-- SUBTOTAL -->
            <td>

                <input
                    type="text"
                    name="subtotal[]"
                    class="form-control subtotal"
                    value="Rp 0"
                    readonly>

            </td>

        </tr>

    `;

        $('#tbodyDetail').append(row);

        updateNomor();

    });

    /*
    |--------------------------------------------------------------------------
    | HAPUS ROW TERAKHIR
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '#btnHapusRow', function() {

        let totalRow = $('#tbodyDetail tr').length;

        if (totalRow > 1) {

            $('#tbodyDetail tr:last').remove();

            updateNomor();

            hitungGrandTotal();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | HAPUS ROW
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.btnHapus', function() {

        $(this).closest('tr').remove();

        updateNomor();

        hitungGrandTotal();

    });

    /*
    |--------------------------------------------------------------------------
    | UPDATE NOMOR
    |--------------------------------------------------------------------------
    */

    function updateNomor() {

        $('#tbodyDetail tr').each(function(index) {

            $(this).find('.nomor').text(index + 1);

        });

    }
</script>

<script>
    /*
    |--------------------------------------------------------------------------
    | FIX NULL ELEMENT app.js
    |--------------------------------------------------------------------------
    */

    (function() {

        const originalQuerySelector = document.querySelector;

        document.querySelector = function(selector) {

            const element = originalQuerySelector.call(document, selector);

            if (element === null) {

                return {
                    getBoundingClientRect: function() {
                        return {
                            top: 0,
                            left: 0,
                            right: 0,
                            bottom: 0,
                            width: 0,
                            height: 0
                        };
                    },
                    classList: {
                        add: function() {},
                        remove: function() {},
                        contains: function() {
                            return false;
                        }
                    },
                    scrollIntoView: function() {},
                    querySelector: function() {
                        return null;
                    },
                    querySelectorAll: function() {
                        return [];
                    }
                };

            }

            return element;

        };

    })();
</script>

<script>
    $(document).ready(function() {

        updateNomor();
        hitungGrandTotal();

    });
</script>