<?php
require_once 'core.php';
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

// Saring data berdasarkan input form filter laporan
$status = isset($_GET['status']) ? $_GET['status'] : "";
$tipe = isset($_GET['tipe_kerja']) ? $_GET['tipe_kerja'] : "";

$queryStr = "SELECT * FROM lowongan WHERE 1=1";
$params = [];
if (!empty($status)) { $queryStr .= " AND status = ?"; $params[] = $status; }
if (!empty($tipe)) { $queryStr .= " AND tipe_kerja = ?"; $params[] = $tipe; }
$queryStr .= " ORDER BY id ASC";

$stmt = $db->prepare($queryStr);
$stmt->execute($params);
$reportData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// METODE EKSPOR EXCEL NATIVE VIA HEADERS PHP
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Lowongan_251011701256.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    ?>
    <table border="1">
        <tr><th colspan="6" style="font-size:14px; font-weight:bold;">LAPORAN DATA LOWONGAN PEKERJAAN (UAS)</th></tr>
        <tr><th colspan="6">Oleh Mahasiswa: Seva Dhyno Fazriansyah (NIM: 251011701256)</th></tr>
        <tr></tr>
        <tr style="background:#f2f2f2; font-weight:bold;">
            <th>ID Data / NIM</th><th>Nama Perusahaan</th><th>Posisi Pekerjaan</th><th>Gaji Bulanan</th><th>Tipe Kerja</th><th>Status</th>
        </tr>
        <?php foreach($reportData as $r): ?>
        <tr><td>'<?= $r['id']; ?></td><td><?= $r['nama_perusahaan']; ?></td><td><?= $r['posisi']; ?></td><td><?= $r['gaji']; ?></td><td><?= $r['tipe_kerja']; ?></td><td><?= $r['status']; ?></td></tr>
        <?php endforeach; ?>
    </table>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Entri Lowongan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; }
            .print-card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card border-0 shadow-sm mb-4 p-3 no-print">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold m-0"><i class="bi bi-filter-circle-fill text-primary"></i> Penyaringan Laporan Data</h6>
            <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="bi bi-speedometer2"></i> Menu Utama</a>
        </div>
        <form method="GET" action="" class="row g-2">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="Aktif" <?= $status=='Aktif'?'selected':''; ?>>Aktif</option>
                    <option value="Tidak Aktif" <?= $status=='Tidak Aktif'?'selected':''; ?>>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tipe_kerja" class="form-select form-select-sm">
                    <option value="">-- Semua Tipe Kerja --</option>
                    <option value="Full-time" <?= $tipe=='Full-time'?'selected':''; ?>>Full-time</option>
                    <option value="Part-time" <?= $tipe=='Part-time'?'selected':''; ?>>Part-time</option>
                    <option value="Remote" <?= $tipe=='Remote'?'selected':''; ?>>Remote</option>
                    <option value="Contract" <?= $tipe=='Contract'?'selected':''; ?>>Contract</option>
                </select>
            </div>
            <div class="col-md-6 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel"></i> Terapkan</button>
                <button type="button" onclick="window.print()" class="btn btn-danger btn-sm w-100"><i class="bi bi-file-pdf"></i> Ekspor PDF</button>
                <a href="laporan.php?status=<?= $status; ?>&tipe_kerja=<?= $tipe; ?>&export=excel" class="btn btn-success btn-sm w-100"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel</a>
            </div>
        </form>
    </div>

    <div class="card print-card p-4 bg-white shadow-sm border">
        <div class="text-center mb-4">
            <h4 class="fw-bold m-0 text-uppercase">UNIVERSITAS PAMULANG</h4> [cite: 8, 22, 51, 126, 199, 220]
            <h5 class="fw-normal m-0 text-muted">FAKULTAS ILMU KOMPUTER - SISTEM INFORMASI S-1</h5> [cite: 9, 10, 23, 24, 51, 52, 127, 128, 199, 200, 221, 222]
            <p class="small text-secondary m-0" style="font-size: 11px;">Jl. Puspitek Raya No 10, Serpong - Tangerang Selatan Telp. (021) 742 7010</p> [cite: 10, 24, 52, 128, 200, 222]
            <hr class="border border-dark border-2 opacity-100 mt-2 mb-3">
            <h5 class="fw-bold text-dark text-decoration-underline mb-1">LAPORAN DATA ENTRI LOWONGAN PEKERJAAN</h5> 
            <small class="text-muted">Nama: Seva Dhyno Fazriansyah | NIM: 251011701256</small>
        </div>

        <table class="table table-bordered table-sm align-middle text-center" style="font-size: 13px;">
            <thead class="table-light">
                <tr>
                    <th>No / ID Proyek</th>
                    <th>Nama Perusahaan</th>
                    <th>Posisi Jabatan</th>
                    <th>Estimasi Gaji</th>
                    <th>Tipe Kerja</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($reportData) == 0): ?>
                    <tr><td colspan="6" class="text-center py-3 text-muted">Tidak ada kecocokan data laporan.</td></tr>
                <?php else: ?>
                    <?php foreach($reportData as $row): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= $row['id']; ?></td>
                        <td class="text-start fw-bold"><?= $row['nama_perusahaan']; ?></td>
                        <td class="text-start"><?= $row['posisi']; ?></td>
                        <td class="text-end text-success fw-bold">Rp <?= number_format($row['gaji'], 0, ',', '.'); ?></td>
                        <td><?= $row['tipe_kerja']; ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="row mt-5 pt-3" style="font-size:13px;">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-1">Tangerang Selatan, <?= date('d F 2026'); ?></p>
                <p class="mb-5 fw-bold">Mahasiswa Penguji,</p>
                <br><br>
                <p class="m-0 fw-bold text-decoration-underline">Seva Dhyno Fazriansyah</p>
                <p class="m-0 text-muted" style="font-size:11px;">NIM. 251011701256</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>