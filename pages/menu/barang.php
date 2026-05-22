<?php
require_once __DIR__ . '/../../config/connection.php';
$stmtKategori = $pdo->prepare("
    SELECT kdkategori, namakategori
    FROM tbkategori
    WHERE status = 'AKTIF'
    ORDER BY namakategori ASC
");

$stmtKategori->execute();
$kategoriList = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Menu Barang</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= $_ENV['APP_URL'] ?>/dashboard">
                                Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Barang
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    Data Barang
                </h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang"><i class="bi bi-plus-circle"></i>
                    Tambah Barang
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="tableBarang" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Kode Kategori</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Harga Jual</th>
                                <th>Margin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?= $_ENV['APP_URL'] ?>/crud/barang/update.php" method="POST" class="formSubmit">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Barang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kdbarang" class="form-control" value="AUTO" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>

                            <select name="kdkategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>

                                <?php foreach ($kategoriList as $kategori): ?>
                                    <option value="<?= htmlspecialchars($kategori['kdkategori']) ?>">
                                        <?= htmlspecialchars($kategori['kdkategori']) ?> -
                                        <?= htmlspecialchars($kategori['namakategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="namabarang" class="form-control" placeholder="Masukan nama barang" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" class="form-control" placeholder="Contoh : PCS" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="AKTIF">AKTIF</option>
                                <option value="NONAKTIF">NONAKTIF</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Beli</label>
                            <input type="text" name="hargabeli" id="hargabeli" class="form-control rupiah" placeholder="Rp 0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="text" name="hargajual" id="tambah_hargajual" class="form-control rupiah" placeholder="Rp 0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Margin</label>
                            <input type="text" name="margin" id="margin" class="form-control" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEditBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="<?= $_ENV['APP_URL'] ?>/crud/barang/update.php" method="POST" class="formSubmit">
            <input type="hidden" name="idbarang" id="edit_idbarang">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Barang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kdbarang" id="edit_kdbarang" class="form-control" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>

                            <select name="kdkategori" id="edit_kdkategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>

                                <?php foreach ($kategoriList as $kategori): ?>
                                    <option value="<?= htmlspecialchars($kategori['kdkategori']) ?>">
                                        <?= htmlspecialchars($kategori['kdkategori']) ?> -
                                        <?= htmlspecialchars($kategori['namakategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="namabarang" id="edit_namabarang" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" name="satuan" id="edit_satuan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="AKTIF">AKTIF</option>
                                <option value="NONAKTIF">NONAKTIF</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Beli</label>
                            <input type="text" name="hargabeli" id="edit_hargabeli" class="form-control rupiah" placeholder="Rp 0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="text" name="hargajual" id="edit_hargajual" class="form-control rupiah" placeholder="Rp 0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Margin</label>
                            <input type="text" name="margin" id="edit_margin" class="form-control" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="submit" name="update" class="btn btn-warning">
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableBarang').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= $_ENV['APP_URL'] ?>/crud/barang/datatables.php',
                type: 'POST'
            },
            pageLength: 10,
            lengthMenu: [
                [10, 20, 50, -1],
                [10, 20, 50, 'All']
            ],
            dom: 'Blfrtip',
            buttons: [{
                    extend: 'copy',
                    className: 'btn btn-secondary'
                },
                {
                    extend: 'excel',
                    className: 'btn btn-success'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-info'
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-danger'
                },
                {
                    extend: 'print',
                    className: 'btn btn-dark'
                }
            ],

            columns: [{
                    data: 'no'
                },
                {
                    data: 'kdbarang'
                },
                {
                    data: 'kdkategori'
                },
                {
                    data: 'namabarang'
                },
                {
                    data: 'satuan'
                },
                {
                    data: 'hargabeli',
                    render: function(data) {
                        return 'Rp ' + Number(data).toLocaleString('id-ID', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        });
                    }
                },
                {
                    data: 'hargajual',
                    render: function(data) {
                        return 'Rp ' + Number(data).toLocaleString('id-ID', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        });
                    }
                },

                {
                    data: 'margin',
                    render: function(data) {
                        return 'Rp ' + Number(data).toLocaleString('id-ID', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        });
                    }
                },
                {
                    data: 'status'
                },
                {
                    data: 'aksi'
                }
            ]
        });
    });
</script>

<!-- HITUNG MARGIN -->
<script>
    function ambilAngka(value) {

        if (!value) {
            return 0;
        }

        return parseInt(
            value.toString().replace(/[^0-9]/g, '')
        ) || 0;
    }

    function formatRupiah(angka) {

        angka = angka ? angka.toString() : '0';

        let numberString = angka.replace(/[^,\d]/g, '');

        let split = numberString.split(',');

        let sisa = split[0].length % 3;

        let rupiah = split[0].substr(0, sisa);

        let ribuan = split[0]
            .substr(sisa)
            .match(/\d{3}/gi);

        if (ribuan) {

            let separator = sisa ? '.' : '';

            rupiah += separator + ribuan.join('.');
        }

        return 'Rp ' + rupiah;
    }

    function hitungMargin() {

        let beli = ambilAngka($('#hargabeli').val());

        let jual = ambilAngka($('#tambah_hargajual').val());

        let hasil = jual - beli;

        $('#margin').val(formatRupiah(hasil.toString()));
    }

    function hitungMarginEdit() {

        let beli = ambilAngka($('#edit_hargabeli').val());

        let jual = ambilAngka($('#edit_hargajual').val());

        let hasil = jual - beli;

        $('#edit_margin').val(formatRupiah(hasil.toString()));
    }

    $(document).on('keyup', '.rupiah', function() {

        let angka = ambilAngka($(this).val());

        $(this).val(formatRupiah(angka.toString()));

        /*
        |--------------------------------------------------------------------------
        | AUTO HITUNG MARGIN
        |--------------------------------------------------------------------------
        */

        if ($(this).attr('id') === 'hargabeli' ||
            $(this).attr('id') === 'tambah_hargajual') {

            hitungMargin();
        }

        if ($(this).attr('id') === 'edit_hargabeli' ||
            $(this).attr('id') === 'edit_hargajual') {

            hitungMarginEdit();
        }
    });
</script>

<!-- EDIT -->
<script>
    $(document).on('click', '.btnEdit', function() {

        $('#edit_idbarang').val($(this).data('id'));

        $('#edit_kdbarang').val($(this).data('kdbarang'));

        $('#edit_kdkategori').val($(this).data('kdkategori'));

        $('#edit_namabarang').val($(this).data('namabarang'));

        $('#edit_satuan').val($(this).data('satuan'));

        /*
        |--------------------------------------------------------------------------
        | FORMAT ANGKA EDIT
        |--------------------------------------------------------------------------
        */

        let hargabeli = parseInt($(this).data('hargabeli')) || 0;

        let hargajual = parseInt($(this).data('hargajual')) || 0;

        let margin = parseInt($(this).data('margin')) || 0;

        $('#edit_hargabeli').val(
            formatRupiah(hargabeli.toString())
        );

        $('#edit_hargajual').val(
            formatRupiah(hargajual.toString())
        );

        $('#edit_margin').val(
            formatRupiah(margin.toString())
        );

        $('#edit_status').val($(this).data('status'));

        $('#modalEditBarang').modal('show');

        hitungMarginEdit();
    });
</script>

<script>
    $('#edit_hargabeli, #edit_hargajual').on('input', function() {

        let angka = ambilAngka($(this).val());

        $(this).val(formatRupiah(angka.toString()));

        hitungMarginEdit();
    });
</script>

<!-- DELETE -->
<script>
    $(document).on('click', '.btnDelete', function() {
        let id = $(this).data('id');
        let nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Barang?',
            html: `Barang <b>${nama}</b> akan dihapus`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href =
                    '<?= $_ENV['APP_URL'] ?>/crud/barang/delete.php?id=' + id;
            }
        });
    });
</script>