<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Menu Kategori</h3>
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
                            Kategori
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
                    Data Kategori
                </h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKategori"><i class="bi bi-plus-circle"></i>
                    Tambah Kategori
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="tableKategori" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Kategori</th>
                                <th>Nama Kategori</th>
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
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">
        <form action="<?= $_ENV['APP_URL'] ?>/crud/kategori/update.php" method="POST" class="formSubmit">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Kategori</label>
                        <input type="text" name="kdkategori" class="form-control" value="AUTO" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="namakategori" class="form-control text-uppercase" placeholder="Masukan nama kategori" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()" required>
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
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= $_ENV['APP_URL'] ?>/crud/kategori/update.php" method="POST" class="formSubmit">

            <input type="hidden" name="idkategori" id="edit_idkategori">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Kategori
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Kode Kategori</label>
                        <input type="text" name="kdkategori" id="edit_kdkategori" class="form-control" readonly>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="namakategori" id="edit_namakategori" class="form-control" placeholder="Masukan nama kategori" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()" required>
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
        $('#tableKategori').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= $_ENV['APP_URL'] ?>/crud/kategori/datatables.php',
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
                    data: 'kdkategori'
                },
                {
                    data: 'namakategori'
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

        $('#edit_idkategori').val($(this).data('id'));
        $('#edit_kdkategori').val($(this).data('kode'));
        $('#edit_namakategori').val($(this).data('nama'));
        $('#edit_status').val($(this).data('status'));

        setTimeout(() => {
            $('#modalEditKategori').modal('show');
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
            title: 'Hapus Kategori?',
            html: `
                Data kategori <b>${nama}</b> akan dihapus.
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
                window.location.href = '<?= $_ENV['APP_URL'] ?>/crud/kategori/delete.php?id=' + id;
            }
        });
    });
</script>