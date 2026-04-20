<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Daftar Transaksi Peminjaman</h1>
    
    <?php
    // =========================
    // TODO: Hitung statistik
    // =========================
    $total_transaksi = 0;
    $total_dipinjam = 0;
    $total_dikembalikan = 0;

    // TODO: Loop pertama
    for ($i = 1; $i <= 10; $i++) {

        // stop di transaksi ke-8
        if ($i == 8) {
            break;
        }

        // skip genap
        if ($i % 2 == 0) {
            continue;
        }

        // tentukan status
        if ($i % 3 == 0) {
            $status = "Dikembalikan";
        } else {
            $status = "Dipinjam";
        }

        // hitung total
        $total_transaksi = $total_transaksi + 1;

        if ($status == "Dipinjam") {
            $total_dipinjam = $total_dipinjam + 1;
        } else {
            $total_dikembalikan = $total_dikembalikan + 1;
        }
    }
    ?>
    
    <!-- =========================
         TODO: Statistik
    ========================== -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white p-3">
                <h5>Total Transaksi</h5>
                <h3><?php echo $total_transaksi; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-white p-3">
                <h5>Masih Dipinjam</h5>
                <h3><?php echo $total_dipinjam; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white p-3">
                <h5>Sudah Dikembalikan</h5>
                <h3><?php echo $total_dikembalikan; ?></h3>
            </div>
        </div>

    </div>
    
    <!-- =========================
         TODO: Tabel Transaksi
    ========================== -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Hari</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php
        // TODO: Loop tampilkan data
        $no = 1;

        for ($i = 1; $i <= 10; $i++) {

            // stop di transaksi ke-8
            if ($i == 8) {
                break;
            }

            // skip genap
            if ($i % 2 == 0) {
                continue;
            }

            // generate data
            $id_transaksi = "TRX-" . str_pad($i, 4, "0", STR_PAD_LEFT);
            $nama_peminjam = "Anggota " . $i;
            $judul_buku = "Buku Teknologi Vol. " . $i;

            $tanggal_pinjam = date('Y-m-d', strtotime("-$i days"));
            $tanggal_kembali = date('Y-m-d', strtotime("+7 days", strtotime($tanggal_pinjam)));

            // status
            if ($i % 3 == 0) {
                $status = "Dikembalikan";
            } else {
                $status = "Dipinjam";
            }

            // hitung hari sejak pinjam
            $selisih_waktu = time() - strtotime($tanggal_pinjam);
            $hari = floor($selisih_waktu / 86400);

            // badge sederhana (seperti UI awal)
            if ($status == "Dikembalikan") {
                $badge = "<span class='badge bg-success'>Dikembalikan</span>";
            } else {
                $badge = "<span class='badge bg-warning text-dark'>Dipinjam</span>";
            }

            // tampilkan
            echo "<tr>";
            echo "<td>" . $no . "</td>";
            echo "<td>" . $id_transaksi . "</td>";
            echo "<td>" . $nama_peminjam . "</td>";
            echo "<td>" . $judul_buku . "</td>";
            echo "<td>" . $tanggal_pinjam . "</td>";
            echo "<td>" . $tanggal_kembali . "</td>";
            echo "<td>" . $hari . " hari</td>";
            echo "<td>" . $badge . "</td>";
            echo "</tr>";

            $no = $no + 1;
        }
        ?>

        </tbody>
    </table>

</div>

</body>
</html>