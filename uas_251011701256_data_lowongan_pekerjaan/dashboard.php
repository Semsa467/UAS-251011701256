<?php
require_once 'core.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$msg = "";
// 1. PROSES SIMPAN / TAMBAH DATA (CREATE)
if (isset($_POST['btn_save'])) {
    $logo = "default.png";
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $logo = time() . "_" . $_FILES['logo']['name'];
            move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/' . $logo);
        }
    }
    if($jobObj->create($_POST['id'], $_POST['nama_perusahaan'], $_POST['posisi'], $_POST['gaji'], $_POST['tipe_kerja'], $logo, $_POST['tgl_expired'], $_POST['status'])) {
        $msg = "Data berhasil ditambahkan!";
    } else { $msg = "Gagal menambah data, ID mungkin duplikat!"; }
}

// 2. PROSES UPDATE / PERBARUI DATA
if (isset($_POST['btn_update'])) {
    $existing = $jobObj->readOne($_POST['id']);
    $logo = $existing['logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $logo = time() . "_" . $_FILES['logo']['name'];
            move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/' . $logo);
        }
    }
    if($jobObj->update($_POST['id'], $_POST['nama_perusahaan'], $_POST['posisi'], $_POST['gaji'], $_POST['tipe_kerja'], $logo, $_POST['tgl_expired'], $_POST['status'])) {
        $msg = "Data berhasil diperbarui!";
    }
}

// 3. PROSES HAPUS DATA (DELETE)
if (isset($_GET['delete'])) {
    $jobObj->delete($_GET['delete']);
    header("Location: dashboard.php"); exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : "";
$allJobs = $jobObj->read($search);
$stats = $jobObj->getStats();

// Cek data edit untuk modal otomatis
$editData = null;
if (isset($_GET['edit_id'])) {
    $editData = $jobObj->readOne($_GET['edit_id']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Lowongan Kerja - OOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: linear-gradient(180deg, #4e54c8 0%, #764ba2 100%); min-height: 100vh; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); margin: 5px 15px; border-radius: 8px; font-weight: 500; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: rgba(255,255,255,0.2); color: white; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0 position-fixed">
            <div class="p-3 text-center border-bottom border-white-50">
                <h5 class="fw-bold m-0"><i class="bi bi-briefcase-fill"></i> Portal Loker</h5>
                <small class="text-white-50" style="font-size:11px;">Mhs: <?= $_SESSION['nama_mhs']; ?></small>
            </div>
            <ul class="nav flex-column mt-3">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="laporan.php"><i class="bi bi-file-earmark-bar-graph"></i> Cetak Laporan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger fw-bold" href="core.php?action=logout"><i class="bi bi-box-arrow-left"></i> Keluar</a></li>
            </ul>
        </div>

        <div class="col-md-10 offset-md-2 py-4 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
                <div>
                    <h4 class="fw-bold m-0 text-dark">Manajemen Data Lowongan Pekerjaan</h4>
                    <small class="text-muted">Sistem Administrasi UAS Genap Mandiri Berbasis OOP</small>
                </div>
                <button class="btn btn-primary btn-sm px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-circle"></i> Tambah Loker</button>
            </div>

            <?php if(!empty($msg)): ?> <div class="alert alert-success p-2 small"><?= $msg; ?></div> <?php endif; ?>

            <div class="row mb-4">
                <div class="col-md-4"><div class="card p-3 bg-primary text-white border-0 shadow-sm mb-2"><div class="d-flex justify-content-between"><div><h6>Total Lowongan</h6><h3 class="fw-bold m-0"><?= $stats['total']; ?></h3></div><i class="bi bi-collection fs-1 opacity-50"></i></div></div></div>
                <div class="col-md-4"><div class="card p-3 bg-success text-white border-0 shadow-sm mb-2"><div class="d-flex justify-content-between"><div><h6>Status Aktif</h6><h3 class="fw-bold m-0"><?= $stats['aktif']; ?></h3></div><i class="bi bi-check-circle fs-1 opacity-50"></i></div></div></div>
                <div class="col-md-4"><div class="card p-3 bg-secondary text-white border-0 shadow-sm mb-2"><div class="d-flex justify-content-between"><div><h6>Tidak Aktif</h6><h3 class="fw-bold m-0"><?= $stats['non_aktif']; ?></h3></div><i class="bi bi-x-circle fs-1 opacity-50"></i></div></div></div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-table"></i> Daftar Informasi Lowongan</h6>
                    <form method="GET" action="" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari perusahaan/posisi..." value="<?= htmlspecialchars($search); ?>" style="width:220px;">
                        <button type="submit" class="btn btn-dark btn-sm"><i class="bi bi-search"></i></button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle border table-sm text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No/ID (NIM)</th>
                                <th>Logo</th>
                                <th>Perusahaan</th>
                                <th>Posisi Jabatan</th>
                                <th>Gaji Ditawarkan</th>
                                <th>Tipe Kerja</th>
                                <th>Status</th>
                                <th>Aksi Operasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($allJobs as $job): ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= $job['id']; ?></td>
                                <td><img src="uploads/<?= $job['logo']; ?>" onerror="this.src='https://placehold.co/40x40?text=Loker'" class="rounded" style="width:35px; height:35px; object-fit:cover;"></td>
                                <td class="text-start fw-bold"><?= $job['nama_perusahaan']; ?></td>
                                <td class="text-start"><?= $job['posisi']; ?></td>
                                <td class="text-success fw-bold">Rp <?= number_format($job['gaji'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $job['tipe_kerja']; ?></span></td>
                                <td><span class="badge <?= $job['status']=='Aktif'?'bg-success':'bg-danger'; ?>"><?= $job['status']; ?></span></td>
                                <td>
                                    <a href="dashboard.php?edit_id=<?= $job['id']; ?>" class="btn btn-warning btn-sm py-0 px-2 text-white" title="Ubah"><i class="bi bi-pencil"></i></a>
                                    <a href="dashboard.php?delete=<?= $job['id']; ?>" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" patchwork-id="add" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-md">
        <form class="modal-content" method="POST" action="" enctype="multipart/form-data">
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Informasi Lowongan Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body py-2 row g-2">
                <div class="col-12"><label class="form-label small fw-bold m-0">ID / NIM Data *</label><input type="number" name="id" class="form-control form-control-sm" required placeholder="Contoh: 251011701256"></div>
                <div class="col-12"><label class="form-label small fw-bold m-0">Nama Perusahaan *</label><input type="text" name="nama_perusahaan" class="form-control form-control-sm" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Posisi Pekerjaan *</label><input type="text" name="posisi" class="form-control form-control-sm" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Gaji Bulanan *</label><input type="number" name="gaji" class="form-control form-control-sm" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Tipe Kerja *</label><select name="tipe_kerja" class="form-select form-select-sm"><option>Full-time</option><option>Part-time</option><option>Remote</option><option>Contract</option></select></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Batas Expired *</label><input type="date" name="tgl_expired" class="form-control form-control-sm" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Logo Gambar</label><input type="file" name="logo" class="form-control form-control-sm" accept="image/*"></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Status Tampilan *</label><select name="status" class="form-select form-select-sm"><option>Aktif</option><option>Tidak Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="submit" name="btn_save" class="btn btn-primary btn-sm px-4 fw-bold">Simpan Data</button></div>
        </form>
    </div>
</div>

<?php if ($editData): ?>
<div class="modal fade" id="modalEdit" patchwork-id="edit" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-md">
        <form class="modal-content" method="POST" action="dashboard.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $editData['id']; ?>">
            <div class="modal-header"><h5 class="modal-title fw-bold">Perbarui Data ID: <?= $editData['id']; ?></h5><a href="dashboard.php" class="btn-close"></a></div>
            <div class="modal-body py-2 row g-2">
                <div class="col-12"><label class="form-label small fw-bold m-0">Nama Perusahaan *</label><input type="text" name="nama_perusahaan" class="form-control form-control-sm" value="<?= htmlspecialchars($editData['nama_perusahaan']); ?>" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Posisi Pekerjaan *</label><input type="text" name="posisi" class="form-control form-control-sm" value="<?= htmlspecialchars($editData['posisi']); ?>" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Gaji Bulanan *</label><input type="number" name="gaji" class="form-control form-control-sm" value="<?= $editData['gaji']; ?>" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Tipe Kerja *</label><select name="tipe_kerja" class="form-select form-select-sm"><option <?= $editData['tipe_kerja']=='Full-time'?'selected':''; ?>>Full-time</option><option <?= $editData['tipe_kerja']=='Part-time'?'selected':''; ?>>Part-time</option><option <?= $editData['tipe_kerja']=='Remote'?'selected':''; ?>>Remote</option><option <?= $editData['tipe_kerja']=='Contract'?'selected':''; ?>>Contract</option></select></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Batas Expired *</label><input type="date" name="tgl_expired" class="form-control form-control-sm" value="<?= $editData['tgl_expired']; ?>" required></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Ganti Gambar Logo</label><input type="file" name="logo" class="form-control form-control-sm" accept="image/*"></div>
                <div class="col-6"><label class="form-label small fw-bold m-0">Status Tampilan *</label><select name="status" class="form-select form-select-sm"><option <?= $editData['status']=='Aktif'?'selected':''; ?>>Aktif</option><option <?= $editData['status']=='Tidak Aktif'?'selected':''; ?>>Tidak Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="submit" name="btn_update" class="btn btn-warning btn-sm text-white px-4 fw-bold">Perbarui Data</button></div>
        </form>
    </div>
</div>
<script>
    window.addEventListener('DOMContentLoaded', function () {
        var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
        myModal.show();
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>