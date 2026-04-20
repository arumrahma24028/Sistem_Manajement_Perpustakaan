<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Status Peminjaman</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<?php
// Data Anggota
$nama_anggota = "Budi Santoso";
$total_pinjaman = 2;
$buku_terlambat = 1;
$hari_keterlambatan = 5;

// Aturan
$max_pinjaman = 3;
$denda_per_hari = 1000;
$max_denda = 50000;

// Hitung denda
$total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;

// Batasi maksimal denda
if ($total_denda > $max_denda) {
    $total_denda = $max_denda;
}

// Status peminjaman
if ($buku_terlambat > 0) {
    $status = "Tidak bisa meminjam (ada buku terlambat)";
    $alert = "danger";
} elseif ($total_pinjaman >= $max_pinjaman) {
    $status = "Tidak bisa meminjam (sudah mencapai batas maksimal)";
    $alert = "warning";
} else {
    $status = "Boleh meminjam buku";
    $alert = "success";
}

// Level member
switch (true) {
    case ($total_pinjaman >= 0 && $total_pinjaman <= 5):
        $level = "Bronze";
        $badge_level = "secondary";
        break;
    case ($total_pinjaman >= 6 && $total_pinjaman <= 15):
        $level = "Silver";
        $badge_level = "info";
        break;
    default:
        $level = "Gold";
        $badge_level = "warning";
        break;
}
?>

    <!-- Judul -->
    <h2 class="mb-4">📚 Status Peminjaman Anggota</h2>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white p-3 shadow">
                <h6>📖 Total Pinjaman</h6>
                <h3><?= $total_pinjaman; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white p-3 shadow">
                <h6>⚠️ Buku Terlambat</h6>
                <h3><?= $buku_terlambat; ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white p-3 shadow">
                <h6>💰 Total Denda</h6>
                <h3>Rp <?= number_format($total_denda, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <!-- Info Anggota -->
    <div class="card mb-3 shadow">
        <div class="card-body">
            <h5 class="mb-3">👤 Informasi Anggota</h5>
            <p>Nama: <strong><?= $nama_anggota; ?></strong></p>
            <p>Total Pinjaman: <?= $total_pinjaman; ?></p>
            <p>
                Level Member: 
                <span class="badge bg-<?= $badge_level; ?>">
                    <?= $level; ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Status -->
    <div class="alert alert-<?= $alert; ?> shadow">
        <strong>Status:</strong> <?= $status; ?>
    </div>

    <!-- Detail Keterlambatan -->
    <?php if ($buku_terlambat > 0): ?>
        <div class="card shadow border-danger">
            <div class="card-body">
                <h5 class="text-danger">🚨 Peringatan Keterlambatan</h5>
                <p>Buku Terlambat: <?= $buku_terlambat; ?></p>
                <p>Hari Keterlambatan: <?= $hari_keterlambatan; ?> hari</p>
                <p>
                    Total Denda: 
                    <strong class="text-danger">
                        Rp <?= number_format($total_denda, 0, ',', '.'); ?>
                    </strong>
                </p>
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>