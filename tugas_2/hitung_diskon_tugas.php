<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Diskon - Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Sistem Perhitungan Diskon Bertingkat</h1>

    <?php
    // Data input
    $nama_pembeli = "Arum Rahma";
    $judul_buku = "Pemprograman Web";
    $harga_satuan = 150000;
    $jumlah_beli = 4;
    $is_member = true;

    // Subtotal
    $subtotal = $harga_satuan * $jumlah_beli;

    // Diskon bertingkat
    if ($jumlah_beli >= 1 && $jumlah_beli <= 2) {
        $persentase_diskon = 0;
    } elseif ($jumlah_beli <= 5) {
        $persentase_diskon = 10;
    } elseif ($jumlah_beli <= 10) {
        $persentase_diskon = 15;
    } else {
        $persentase_diskon = 20;
    }

    // Diskon utama
    $diskon = $subtotal * ($persentase_diskon / 100);
    $total_setelah_diskon1 = $subtotal - $diskon;

    // Diskon member
    $diskon_member = 0;
    if ($is_member) {
        $diskon_member = $total_setelah_diskon1 * 0.05;
    }

    // Total setelah semua diskon
    $total_setelah_diskon = $total_setelah_diskon1 - $diskon_member;

    // PPN
    $ppn = $total_setelah_diskon * 0.11;

    // Total akhir
    $total_akhir = $total_setelah_diskon + $ppn;

    // Total hemat
    $total_hemat = $diskon + $diskon_member;
    ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Detail Pembelian
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr><th>Nama Pembeli</th><td>: <?php echo $nama_pembeli; ?></td></tr>
                        <tr><th>Judul Buku</th><td>: <?php echo $judul_buku; ?></td></tr>
                        <tr><th>Harga Satuan</th><td>: Rp <?php echo number_format($harga_satuan,0,',','.'); ?></td></tr>
                        <tr><th>Jumlah</th><td>: <?php echo $jumlah_beli; ?> buku</td></tr>
                        <tr>
                            <th>Status</th>
                            <td>: 
                                <?php if ($is_member): ?>
                                    <span class="badge bg-success">Member</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non Member</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr class="table-secondary">
                            <th>Subtotal</th>
                            <td>: Rp <?php echo number_format($subtotal,0,',','.'); ?></td>
                        </tr>

                        <tr class="text-success">
                            <th>Diskon (<?php echo $persentase_diskon; ?>%)</th>
                            <td>: - Rp <?php echo number_format($diskon,0,',','.'); ?></td>
                        </tr>

                        <?php if ($is_member): ?>
                        <tr class="text-success">
                            <th>Diskon Member (5%)</th>
                            <td>: - Rp <?php echo number_format($diskon_member,0,',','.'); ?></td>
                        </tr>
                        <?php endif; ?>

                        <tr class="table-secondary">
                            <th>Total Setelah Diskon</th>
                            <td>: Rp <?php echo number_format($total_setelah_diskon,0,',','.'); ?></td>
                        </tr>

                        <tr>
                            <th>PPN 11%</th>
                            <td>: + Rp <?php echo number_format($ppn,0,',','.'); ?></td>
                        </tr>

                        <tr class="table-primary fw-bold">
                            <th>TOTAL AKHIR</th>
                            <td>: Rp <?php echo number_format($total_akhir,0,',','.'); ?></td>
                        </tr>

                        <tr class="table-warning">
                            <th>Total Penghematan</th>
                            <td>: Rp <?php echo number_format($total_hemat,0,',','.'); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-header bg-info text-white">
                    Info Diskon
                </div>
                <div class="card-body">
                    <ul>
                        <li>1-2 buku: 0%</li>
                        <li>3-5 buku: 10%</li>
                        <li>6-10 buku: 15%</li>
                        <li>>10 buku: 20%</li>
                        <li>Member: +5%</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>