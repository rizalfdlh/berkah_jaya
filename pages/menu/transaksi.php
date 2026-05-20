<!-- C:\laragon\www\berkah_jaya\pages\menu\transaksi.php -->
<?php
require_once __DIR__ . '/../../config/connection.php';

?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Menu Transaksi</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">

                <nav
                    aria-label="breadcrumb"
                    class="breadcrumb-header float-start float-lg-end">

                    <ol class="breadcrumb">

                        <li class="breadcrumb-item">
                            <a href="<?= $_ENV['APP_URL'] ?>/dashboard">
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Transaksi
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
                    Data Transaksi
                </h4>

                <a href="<?= $_ENV['APP_URL'] ?>/detail-transaksi" class="btn btn-primary"><i class="bi bi-plus-circle"></i>
                    Tambah Transaksi
                </a>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-striped"
                        id="tableTransaksi"
                        width="100%">

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>No Nota</th>
                                <th>Tanggal Jual</th>
                                <th>Tanggal Tempo</th>
                                <th>Total Bayar</th>
                                <!-- <th>Kode Pelanggan</th> -->
                                <th>Nama Pelanggan</th>
                                <th>User</th>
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
<div
    class="modal fade"
    id="modalTambahTransaksi"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <form
            action="<?= $_ENV['APP_URL'] ?>/crud/transaksi/update.php"
            method="POST"
            class="formSubmit">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Transaksi
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                No Nota
                            </label>

                            <input
                                type="text"
                                name="notajl"
                                class="form-control"
                                value="AUTO"
                                readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Jual
                            </label>

                            <input
                                type="date"
                                name="tgjul"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Tempo
                            </label>

                            <input
                                type="date"
                                name="tgltempo"
                                class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Total Bayar
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="totalbayar"
                                class="form-control"
                                placeholder="Masukan total bayar"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Kode Pelanggan
                            </label>

                            <input
                                type="text"
                                name="kdpelanggan"
                                class="form-control"
                                placeholder="Masukan kode pelanggan"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Kode User
                            </label>
                            <!-- input ke database -->
                            <input type="hidden" name="kduser" value="<?= $_SESSION['kduser']; ?>">
                            <!-- view -->
                            <input type="text" class="form-control" value="<?= $_SESSION['namauser']; ?>" placeholder="Masukan kode user" required>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Tutup

                    </button>

                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


<?php if (isset($_SESSION['success'])) : ?>

    <script>
        Swal.fire({

            icon: 'success',

            title: 'Berhasil',

            text: '<?= $_SESSION['success'] ?>',

            showConfirmButton: false,

            timer: 2000

        });
    </script>

    <?php unset($_SESSION['success']); ?>

<?php endif; ?>

<script>
    $(document).ready(function() {

        $('#tableTransaksi').DataTable({

            processing: true,
            serverSide: true,

            ajax: {

                url: '<?= $_ENV['APP_URL'] ?>/crud/transaksi/datatables.php',
                type: 'POST'

            },

            pageLength: 10,

            lengthMenu: [

                [10, 20, 50, -1],
                [10, 20, 50, 'All']

            ],

            dom: 'Blfrtip',

            buttons: [

                {
                    extend: 'copy',
                    text: 'Copy',
                    className: 'btn btn-secondary'
                },

                {
                    extend: 'excel',
                    text: 'Excel',
                    className: 'btn btn-success'
                },

                {
                    extend: 'csv',
                    text: 'CSV',
                    className: 'btn btn-info'
                },

                {
                    extend: 'pdf',
                    text: 'PDF',
                    className: 'btn btn-danger'
                },

                {
                    extend: 'print',
                    text: 'Print',
                    className: 'btn btn-dark'
                }

            ],

            columns: [

                {
                    data: 'no'
                },

                {
                    data: 'notajl'
                },

                {
                    data: 'tgjul'
                },

                {
                    data: 'tgltempo'
                },

                {
                    data: 'totalbayar'
                },

                {
                    data: 'kdpelanggan'
                },

                {
                    data: 'kduser'
                },

                {
                    data: 'aksi',
                    orderable: false,
                    searchable: false
                }

            ]

        });

    });
</script>

<!-- SCRIPT SUBMIT -->
<script>
    $('.formSubmit').on('submit', function(e) {

        e.preventDefault();

        let form = this;

        Swal.fire({

            title: 'Simpan Data?',

            text: 'Pastikan data sudah benar',

            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',

            confirmButtonColor: '#435ebe',
            cancelButtonColor: '#6c757d'

        }).then((result) => {

            if (result.isConfirmed) {

                Swal.fire({

                    title: 'Sedang diproses...',
                    text: 'Mohon tunggu sebentar',

                    allowOutsideClick: false,
                    allowEscapeKey: false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });

                form.submit();

            }

        });

    });
</script>

<!-- SCRIPT DELETE -->
<script>
    $(document).on('click', '.btnDelete', function() {

        let id = $(this).data('id');
        let nota = $(this).data('nota');

        Swal.fire({

            title: 'Hapus Transaksi?',

            html: `
                Data transaksi <b>${nota}</b> akan dihapus.
            `,

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',

            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',

            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                Swal.fire({

                    title: 'Sedang menghapus...',
                    text: 'Mohon tunggu sebentar',

                    allowOutsideClick: false,
                    allowEscapeKey: false,

                    didOpen: () => {

                        Swal.showLoading();

                    }

                });

                window.location.href =
                    '<?= $_ENV['APP_URL'] ?>/crud/transaksi/delete.php?id=' + id;

            }

        });

    });
</script>