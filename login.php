<?php
session_start();

require_once __DIR__ . '/config/env.php';
load_env(__DIR__ . '/.env');

require_once __DIR__ . '/config/connection.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("
    SELECT 
        iduser,
        kduser,
        namauser,
        levels,
        pasword,
        status
    FROM tbuser
    WHERE kduser = ?
    LIMIT 1
");

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        // cek status user
        if ($user['status'] !== 'AKTIF') {

            $error = "Akun NONAKTIF";
        } else {

            // verifikasi password hash
            if (password_verify($password, $user['pasword'])) {

                $_SESSION['login'] = true;
                $_SESSION['iduser'] = $user['iduser'];
                $_SESSION['kduser'] = $user['kduser'];
                $_SESSION['namauser'] = $user['namauser'];
                $_SESSION['levels'] = $user['levels'];

                header("Location: index.php");
                exit;
            } else {

                $error = "Password salah";
            }
        }
    } else {

        $error = "User tidak ditemukan";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= $_ENV['APP_NAME'] ?></title>

    <link rel="shortcut icon" href="<?= $_ENV['APP_URL'] ?>/assets/file/logo2.png" type="image/png">

    <link rel="stylesheet" href="<?= $_ENV['APP_URL'] ?>/assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?= $_ENV['APP_URL'] ?>/assets/mazer/compiled/css/app-dark.css">
</head>

<body>

    <script src="<?= $_ENV['APP_URL'] ?>/assets/mazer/static/js/initTheme.js"></script>

    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- LEFT -->
            <div class="col-lg-7 d-none d-lg-flex align-items-center justify-content-center bg-primary">

                <div class="text-center text-white px-5">

                    <img
                        src="<?= $_ENV['APP_URL'] ?>/assets/file/logo1.png"
                        alt="Logo"
                        style="width: 260px;"
                        class="mb-4">

                    <h1 class="fw-bold mb-3">
                        <?= $_ENV['APP_NAME'] ?>
                    </h1>

                    <p class="fs-5 opacity-75">
                        Sistem manajemen transaksi dan administrasi modern
                    </p>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-lg-5 col-12 d-flex align-items-center justify-content-center">

                <div style="width:100%; max-width:450px;" class="p-4">

                    <div class="text-center mb-5">

                        <img
                            src="<?= $_ENV['APP_URL'] ?>/assets/file/logo2.png"
                            alt="Logo"
                            style="width:90px;"
                            class="mb-3">

                        <h2 class="fw-bold">
                            Login
                        </h2>

                        <p class="text-muted">
                            Silahkan login untuk melanjutkan
                        </p>

                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="form-group mb-4">

                            <label class="form-label fw-semibold">
                                Username
                            </label>

                            <div class="position-relative">

                                <input
                                    type="text"
                                    class="form-control form-control-lg"
                                    placeholder="Masukkan username"
                                    name="username"
                                    required>

                                <div class="position-absolute top-50 end-0 translate-middle-y pe-3">
                                    <i class="bi bi-person text-muted"></i>
                                </div>

                            </div>

                        </div>

                        <div class="form-group mb-4">

                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <div class="position-relative">

                                <input
                                    type="password"
                                    class="form-control form-control-lg pe-5"
                                    placeholder="Masukkan password"
                                    name="password"
                                    id="password"
                                    required>

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="btn position-absolute top-50 end-0 translate-middle-y border-0 shadow-none me-2">

                                    <i class="bi bi-eye text-muted" id="toggleIcon"></i>

                                </button>

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 shadow-sm">

                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function() {

            const type = password.getAttribute('type') === 'password' ?
                'text' :
                'password';

            password.setAttribute('type', type);

            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');

        });
    </script>
</body>

</html>