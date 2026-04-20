<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Informasi Buku</h1>
    <div class="row">

    <?php
    // Buku 1
    $judul1 = "Laravel: From Beginner to Advanced";
    $pengarang1 = "John Doe";
    $penerbit1 = "Tech Publisher";
    $tahun1 = 2024;
    $harga1 = 125000;
    $stok1 = 8;
    $isbn1 = "978-111-2222-33-4";
    $kategori1 = "Programming";
    $bahasa1 = "Inggris";
    $halaman1 = 500;
    $berat1 = 700;

    // Buku 2
    $judul2 = "Pemrograman PHP Modern";
    $pengarang2 = "Budi Santoso";
    $penerbit2 = "Informatika";
    $tahun2 = 2023;
    $harga2 = 95000;
    $stok2 = 5;
    $isbn2 = "978-222-3333-44-5";
    $kategori2 = "Programming";
    $bahasa2 = "Indonesia";
    $halaman2 = 450;
    $berat2 = 600;

    // Buku 3
    $judul3 = "MySQL Database Administration";
    $pengarang3 = "Jane Smith";
    $penerbit3 = "Database Press";
    $tahun3 = 2022;
    $harga3 = 150000;
    $stok3 = 10;
    $isbn3 = "978-333-4444-55-6";
    $kategori3 = "Database";
    $bahasa3 = "Inggris";
    $halaman3 = 380;
    $berat3 = 550;

    // Buku 4
    $judul4 = "Dasar Web Design";
    $pengarang4 = "Andi Wijaya";
    $penerbit4 = "Web Media";
    $tahun4 = 2021;
    $harga4 = 85000;
    $stok4 = 7;
    $isbn4 = "978-444-5555-66-7";
    $kategori4 = "Web Design";
    $bahasa4 = "Indonesia";
    $halaman4 = 300;
    $berat4 = 400;

    function warnaKategori($kategori) {
        if ($kategori == "Programming") return "success";
        elseif ($kategori == "Database") return "warning";
        elseif ($kategori == "Web Design") return "info";
        else return "secondary";
    }

    function tampilBuku($judul, $pengarang, $penerbit, $tahun, $harga, $stok, $isbn, $kategori, $bahasa, $halaman, $berat) {
    ?>

    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul; ?></h5>
            </div>
            <div class="card-body">

                <span class="badge bg-<?php echo warnaKategori($kategori); ?>">
                    <?php echo $kategori; ?>
                </span>

                <table class="table table-borderless mt-2">
                    <tr><th>Pengarang</th><td>: <?php echo $pengarang; ?></td></tr>
                    <tr><th>Penerbit</th><td>: <?php echo $penerbit; ?></td></tr>
                    <tr><th>Tahun</th><td>: <?php echo $tahun; ?></td></tr>
                    <tr><th>ISBN</th><td>: <?php echo $isbn; ?></td></tr>
                    <tr><th>Harga</th><td>: Rp <?php echo number_format($harga,0,',','.'); ?></td></tr>
                    <tr><th>Stok</th><td>: <?php echo $stok; ?> buku</td></tr>
                    <tr><th>Bahasa</th><td>: <?php echo $bahasa; ?></td></tr>
                    <tr><th>Halaman</th><td>: <?php echo $halaman; ?></td></tr>
                    <tr><th>Berat</th><td>: <?php echo $berat; ?> gram</td></tr>
                </table>

            </div>
        </div>
    </div>

    <?php
    }

    // tampilkan semua buku
    tampilBuku($judul1,$pengarang1,$penerbit1,$tahun1,$harga1,$stok1,$isbn1,$kategori1,$bahasa1,$halaman1,$berat1);
    tampilBuku($judul2,$pengarang2,$penerbit2,$tahun2,$harga2,$stok2,$isbn2,$kategori2,$bahasa2,$halaman2,$berat2);
    tampilBuku($judul3,$pengarang3,$penerbit3,$tahun3,$harga3,$stok3,$isbn3,$kategori3,$bahasa3,$halaman3,$berat3);
    tampilBuku($judul4,$pengarang4,$penerbit4,$tahun4,$harga4,$stok4,$isbn4,$kategori4,$bahasa4,$halaman4,$berat4);
    ?>

    </div>
</div>

</body>
</html>