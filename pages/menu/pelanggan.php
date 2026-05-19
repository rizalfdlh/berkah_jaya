<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Menu Pelanggan</h3>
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
                            Pelanggan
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
                    Data Pelanggan
                </h4>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Pelanggan
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="tablePelanggan" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat</th>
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
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">

        <form action="<?= $_ENV['APP_URL'] ?>/crud/pelanggan/update.php" method="POST" class="formSubmit">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Pelanggan
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Pelanggan</label>

                        <input type="text" name="kdpelanggan" class="form-control" value="AUTO" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>

                        <input
                            type="text"
                            name="namapelanggan"
                            class="form-control text-uppercase"
                            placeholder="Masukan nama pelanggan"
                            style="text-transform: uppercase;"
                            oninput="this.value = this.value.toUpperCase()"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>

                        <textarea
                            name="alamat"
                            class="form-control text-uppercase"
                            rows="3"
                            placeholder="Masukan alamat pelanggan"
                            style="text-transform: uppercase;"
                            oninput="this.value = this.value.toUpperCase()"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select" required>
                            <option value="AKTIF">AKTIF</option>
                            <option value="NONAKTIF">NONAKTIF</option>
                        </select>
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
<div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">

        <form action="<?= $_ENV['APP_URL'] ?>/crud/pelanggan/update.php" method="POST" class="formSubmit">

            <input type="hidden" name="idpelanggan" id="edit_idpelanggan">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Pelanggan
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Pelanggan</label>

                        <input type="text" name="kdpelanggan" id="edit_kdpelanggan" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>

                        <input
                            type="text"
                            name="namapelanggan"
                            id="edit_namapelanggan"
                            class="form-control text-uppercase"
                            placeholder="Masukan nama pelanggan"
                            style="text-transform: uppercase;"
                            oninput="this.value = this.value.toUpperCase()"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>

                        <textarea
                            name="alamat"
                            id="edit_alamat"
                            class="form-control text-uppercase"
                            rows="3"
                            placeholder="Masukan alamat pelanggan"
                            style="text-transform: uppercase;"
                            oninput="this.value = this.value.toUpperCase()"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>

                        <select name="status" id="edit_status" class="form-select">
                            <option value="AKTIF">AKTIF</option>
                            <option value="NONAKTIF">NONAKTIF</option>
                        </select>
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

        $('#tablePelanggan').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: '<?= $_ENV['APP_URL'] ?>/crud/pelanggan/datatables.php',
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

            columns: [{
                    data: 'no'
                },
                {
                    data: 'kdpelanggan'
                },
                {
                    data: 'namapelanggan'
                },
                {
                    data: 'alamat'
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

<!-- SCRIPT EDIT -->
<script>
    $(document).on('click', '.btnEdit', function() {

        Swal.fire({
            title: 'Memuat data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            allowEscapeKey: false,
            timer: 500,

            didOpen: () => {
                Swal.showLoading();
            }
        });

        $('#edit_idpelanggan').val($(this).data('id'));
        $('#edit_kdpelanggan').val($(this).data('kode'));
        $('#edit_namapelanggan').val($(this).data('nama'));
        $('#edit_alamat').val($(this).data('alamat'));
        $('#edit_status').val($(this).data('status'));

        setTimeout(() => {
            $('#modalEditPelanggan').modal('show');
        }, 500);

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
        let nama = $(this).data('nama');

        Swal.fire({
            title: 'Hapus Pelanggan?',
            html: `
                Data pelanggan <b>${nama}</b> akan dihapus.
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

                window.location.href = '<?= $_ENV['APP_URL'] ?>/crud/pelanggan/delete.php?id=' + id;

            }

        });

    });
</script>