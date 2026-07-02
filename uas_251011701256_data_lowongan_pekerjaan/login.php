<?php
require_once 'core.php';
$msg_login = ""; $msg_reg = ""; $active_tab = "login";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btn_login'])) {
        $res = $authObj->login($_POST['username'], $_POST['password']);
        if ($res === true) { header("Location: dashboard.php"); exit(); }
        else { $msg_login = $res; $active_tab = "login"; }
    } elseif (isset($_POST['btn_register'])) {
        if ($_POST['password'] !== $_POST['conf_password']) { $msg_reg = "Konfirmasi password tidak cocok!"; $active_tab = "register"; }
        else {
            $res = $authObj->register($_POST['nama_lengkap'], $_POST['username'], $_POST['password']);
            if ($res === true) { $msg_login = "Registrasi Berhasil! Silakan Login."; $active_tab = "login"; }
            else { $msg_reg = $res; $active_tab = "register"; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Lowongan - Akses Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); background: #ffffff; width: 420px; overflow: hidden; }
        .nav-tabs .nav-link { border: none; color: #764ba2; font-weight: bold; padding: 12px; }
        .nav-tabs .nav-link.active { background-color: #764ba2; color: white !important; border-radius: 0; }
        .btn-custom { background: #764ba2; color: white; border: none; }
        .btn-custom:hover { background: #5a377d; color: white; }
    </style>
</head>
<body>
<div class="card shadow">
    <ul class="nav nav-tabs nav-justified" id="authTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link <?= $active_tab == 'login' ? 'active' : ''; ?>" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-sec" type="button" role="tab">LOGIN</button>
        </li>
        <li class="nav-item">
            <button class="nav-link <?= $active_tab == 'register' ? 'active' : ''; ?>" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-sec" type="button" role="tab">REGISTRASI</button>
        </li>
    </ul>
    <div class="card-body p-4 tab-content">
        <div class="tab-pane fade <?= $active_tab == 'login' ? 'show active' : ''; ?>" id="login-sec" role="tabpanel">
            <div class="text-center mb-3">
                <h5 class="fw-bold m-0">Manajemen Lowongan Kerja</h5>
                <small class="text-muted">Gunakan hak akses Anda untuk masuk</small>
            </div>
            <?php if(!empty($msg_login)): ?> <div class="alert alert-info py-2 small"><?= $msg_login; ?></div> <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control form-control-sm" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="********" required>
                </div>
                <button type="submit" name="btn_login" class="btn btn-custom btn-sm w-100 py-2 fw-bold">Masuk Aplikasi</button>
            </form>
        </div>

        <div class="tab-pane fade <?= $active_tab == 'register' ? 'show active' : ''; ?>" id="register-sec" role="tabpanel">
            <div class="text-center mb-3">
                <h5 class="fw-bold m-0">Buat Akun Mahasiswa</h5>
                <small class="text-muted">Isi data formulir pendaftaran pengguna baru</small>
            </div>
            <?php if(!empty($msg_reg)): ?> <div class="alert alert-danger py-2 small"><?= $msg_reg; ?></div> <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-2">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control form-control-sm" placeholder="Nama Lengkap Anda" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Username Baru</label>
                    <input type="text" name="username" class="form-control form-control-sm" placeholder="Username unik" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Password minimal 6 karakter" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Konfirmasi Password</label>
                    <input type="password" name="conf_password" class="form-control form-control-sm" placeholder="Ulangi Password" required>
                </div>
                <button type="submit" name="btn_register" class="btn btn-custom btn-sm w-100 py-2 fw-bold">Daftar Akun</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>