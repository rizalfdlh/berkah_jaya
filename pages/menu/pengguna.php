<div class="page-heading">

    <div class="page-title">
        <div class="row">

            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Menu Pengguna</h3>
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
                            Pengguna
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
                    Data Pengguna
                </h4>

                <button
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahPengguna">

                    <i class="bi bi-plus-circle"></i>
                    Tambah Pengguna

                </button>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-striped"
                        id="tablePengguna"
                        width="100%">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Kode Pengguna</th>
                                <th>Nama Pengguna</th>
                                <th>Level</th>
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
<div
    class="modal fade"
    id="modalTambahPengguna"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog">

        <form
            action="<?= $_ENV['APP_URL'] ?>/crud/pengguna/update.php"
            method="POST" class="formSubmit">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Pengguna
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Kode Pengguna
                        </label>

                        <input
                            type="text"
                            name="kduser"
                            class="form-control"
                            value="AUTO"
                            readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Pengguna
                        </label>

                        <input
                            type="text"
                            name="namauser"
                            class="form-control" placeholder="Masukan nama pengguna"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Level
                        </label>

                        <select
                            name="levels"
                            class="form-select"
                            required>

                            <option value="">
                                -- Pilih Level --
                            </option>

                            <option value="admin">
                                ADMIN
                            </option>

                            <option value="user">
                                USER
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="pasword"
                                id="passwordTambah"
                                class="form-control" placeholder="Masukan password"
                                required>

                            <button
                                class="btn btn-outline-secondary btnTogglePassword"
                                type="button"
                                data-target="passwordTambah">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required>

                            <option value="aktif">
                                AKTIF
                            </option>

                            <option value="nonaktif">
                                NONAKTIF
                            </option>

                        </select>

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
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- MODAL EDIT -->
<div
    class="modal fade"
    id="modalEditPengguna"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog">

        <form
            action="<?= $_ENV['APP_URL'] ?>/crud/pengguna/update.php"
            method="POST" class="formSubmit">

            <input
                type="hidden"
                name="iduser"
                id="edit_iduser">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Pengguna
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Kode Pengguna
                        </label>

                        <input
                            type="text"
                            name="kduser"
                            id="edit_kduser"
                            class="form-control"
                            readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Pengguna
                        </label>

                        <input
                            type="text"
                            name="namauser"
                            id="edit_namauser"
                            class="form-control" placeholder="Masukan nama pengguna"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Level
                        </label>

                        <select
                            name="levels"
                            id="edit_levels"
                            class="form-select"
                            required>

                            <option value="ADMIN">ADMIN</option>
                            <option value="USER">USER</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password Baru
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="pasword"
                                id="passwordEdit"
                                class="form-control" placeholder="Masukan password baru">

                            <button
                                class="btn btn-outline-secondary btnTogglePassword"
                                type="button"
                                data-target="passwordEdit">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                        <small class="text-muted">
                            Kosongkan jika tidak diubah
                        </small>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            id="edit_status"
                            class="form-select">

                            <option value="AKTIF">AKTIF</option>
                            <option value="NONAKTIF">NONAKTIF</option>

                        </select>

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
                        name="update"
                        class="btn btn-warning">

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

        $('#tablePengguna').DataTable({

            processing: true,
            serverSide: true,

            ajax: {
                url: '<?= $_ENV['APP_URL'] ?>/crud/pengguna/datatables.php',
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
                    className: 'btn btn-secondary',
                    attr: {
                        style: 'box-shadow:0 2px 6px rgba(0,0,0,0.15);'
                    }
                },

                {
                    extend: 'excel',
                    text: 'Excel',
                    className: 'btn btn-success',
                    attr: {
                        style: 'box-shadow:0 2px 6px rgba(0,0,0,0.15);'
                    }
                },

                {
                    extend: 'csv',
                    text: 'CSV',
                    className: 'btn btn-info',
                    attr: {
                        style: 'box-shadow:0 2px 6px rgba(0,0,0,0.15);'
                    }
                },

                {
                    extend: 'pdf',
                    text: 'PDF',
                    className: 'btn btn-danger',
                    attr: {
                        style: 'box-shadow:0 2px 6px rgba(0,0,0,0.15);'
                    }
                },

                {
                    extend: 'print',
                    text: 'Print',
                    className: 'btn btn-dark',
                    attr: {
                        style: 'box-shadow:0 2px 6px rgba(0,0,0,0.15);'
                    }
                }

            ],

            columns: [{
                    data: 'no'
                },
                {
                    data: 'kduser'
                },
                {
                    data: 'namauser'
                },
                {
                    data: 'levels'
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

<script>
    $(document).on('click', '.btnTogglePassword', function() {

        let target = $(this).data('target');

        let input = $('#' + target);

        let icon = $(this).find('i');

        if (input.attr('type') === 'password') {

            input.attr('type', 'text');

            icon.removeClass('bi-eye');
            icon.addClass('bi-eye-slash');

        } else {

            input.attr('type', 'password');

            icon.removeClass('bi-eye-slash');
            icon.addClass('bi-eye');

        }

    });
</script>

<!-- SCRIPT UNTUK EDIT -->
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

        $('#edit_iduser').val($(this).data('id'));
        $('#edit_kduser').val($(this).data('kduser'));
        $('#edit_namauser').val($(this).data('nama'));
        $('#edit_levels').val($(this).data('level'));
        $('#edit_status').val($(this).data('status'));

        $('#passwordEdit').val('');

        setTimeout(() => {

            $('#modalEditPengguna').modal('show');

        }, 500);

    });
</script>

<!-- SCRIPT UNTUK SUBMIT -->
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

<!-- SCRIPT UNTUK DELETE -->
<script>
    $(document).on('click', '.btnDelete', function() {

        let id = $(this).data('id');
        let nama = $(this).data('nama');

        Swal.fire({

            title: 'Hapus Pengguna?',
            html: `
            Data pengguna <b>${nama}</b> akan dihapus.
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
                    '<?= $_ENV['APP_URL'] ?>/crud/pengguna/delete.php?id=' + id;

            }

        });

    });
</script>