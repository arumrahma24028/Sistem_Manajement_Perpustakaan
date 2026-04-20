<?php
session_start();

// ================= SANITASI =================
function sanitize($data) {
    return htmlspecialchars(trim($data));
}

function highlight($text, $keyword) {
    if ($keyword == '') return $text;
    return preg_replace("/($keyword)/i", "<mark>$1</mark>", $text);
}

// ================= DATA BUKU =================
$buku_list = [
    [
        "kode"=>"BK004",
        "judul"=>"Deep Learning",
        "kategori"=>"AI",
        "pengarang"=>"Arum",
        "penerbit"=>"Indotech",
        "tahun"=>2022,
        "harga"=>130000,
        "stok"=>6
    ],
    [
        "kode"=>"BK001",
        "judul"=>"UI UX Aplication",
        "kategori"=>"Desain",
        "pengarang"=>"Sofia",
        "penerbit"=>"Indotech",
        "tahun"=>2025,
        "harga"=>80000,
        "stok"=>5
    ],
    [
        "kode"=>"BK009",
        "judul"=>"Algoritma Pemprograman",
        "kategori"=>"Pemrograman",
        "pengarang"=>"Puspa",
        "penerbit"=>"Gramedia",
        "tahun"=>2020,
        "harga"=>75000,
        "stok"=>5
    ],
    [
        "kode"=>"BK002",
        "judul"=>"Machine Learning",
        "kategori"=>"AI",
        "pengarang"=>"Erlan",
        "penerbit"=>"Mediatama",
        "tahun"=>2021,
        "harga"=>120000,
        "stok"=>0
    ],
    [
        "kode"=>"BK010",
        "judul"=>"PHP",
        "kategori"=>"Pemrograman",
        "pengarang"=>"Syafira",
        "penerbit"=>"Indotech",
        "tahun"=>2023,
        "harga"=>88000,
        "stok"=>4
    ],
    [
        "kode"=>"BK006",
        "judul"=>"Jaringan Komputer",
        "kategori"=>"Networking",
        "pengarang"=>"Nasya",
        "penerbit"=>"Gramedia",
        "tahun"=>2024,
        "harga"=>95000,
        "stok"=>2
    ],
    [
        "kode"=>"BK003",
        "judul"=>"Web Programming",
        "kategori"=>"Pemrograman",
        "pengarang"=>"Raka",
        "penerbit"=>"Mediatama",
        "tahun"=>2023,
        "harga"=>100000,
        "stok"=>7
    ],
    [
        "kode"=>"BK008",
        "judul"=>"Data Base",
        "kategori"=>"Database",
        "pengarang"=>"Ale",
        "penerbit"=>"Gramedia",
        "tahun"=>2020,
        "harga"=>90000,
        "stok"=>3
    ],
    [
        "kode"=>"BK005",
        "judul"=>"Keamanan Jaringan",
        "kategori"=>"Networking",
        "pengarang"=>"Fajar",
        "penerbit"=>"Indotech",
        "tahun"=>2020,
        "harga"=>97000,
        "stok"=>1
    ],
    [
        "kode"=>"BK007",
        "judul"=>"Kalkulus",
        "kategori"=>"Matematika",
        "pengarang"=>"Naura",
        "penerbit"=>"Gramedia",
        "tahun"=>2021,
        "harga"=>85000,
        "stok"=>0
    ]
];

// ================= GET =================
$keyword   = sanitize($_GET['keyword'] ?? '');
$kategori  = sanitize($_GET['kategori'] ?? '');
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun     = $_GET['tahun'] ?? '';
$status    = $_GET['status'] ?? 'semua';
$sort      = $_GET['sort'] ?? 'judul';

// ================= VALIDASI =================
$errors = [];

if ($min_harga !== '' && $max_harga !== '' && $min_harga > $max_harga) {
    $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum";
}

if ($tahun !== '') {
    if ($tahun < 1900 || $tahun > date('Y')) {
        $errors[] = "Tahun tidak valid";
    }
}

// ================= FILTER =================
$hasil = [];

if (!empty($_GET) && empty($errors)) {
    $hasil = array_filter($buku_list, function($b) use ($keyword, $kategori, $min_harga, $max_harga, $tahun, $status) {

        if ($keyword && !stristr($b['judul'], $keyword) && !stristr($b['pengarang'], $keyword)) return false;
        if ($kategori && $b['kategori'] != $kategori) return false;
        if ($min_harga !== '' && $b['harga'] < $min_harga) return false;
        if ($max_harga !== '' && $b['harga'] > $max_harga) return false;
        if ($tahun && $b['tahun'] != $tahun) return false;
        if ($status == 'tersedia' && $b['stok'] <= 0) return false;
        if ($status == 'habis' && $b['stok'] > 0) return false;

        return true;
    });

    // sorting
    usort($hasil, function($a, $b) use ($sort) {
        return $a[$sort] <=> $b[$sort];
    });
}

// ================= EXPORT CSV =================
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=data_buku.csv');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Kode','Judul','Kategori','Pengarang','Penerbit','Tahun','Harga','Stok']);

    foreach ($hasil as $b) {
        fputcsv($out, $b);
    }

    fclose($out);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pencarian Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>🔍 Pencarian Buku</h4>
        </div>

        <div class="card-body">

            <?php foreach ($errors as $e): ?>
                <div class="alert alert-danger"><?= $e ?></div>
            <?php endforeach; ?>

            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control" placeholder="Keyword">
                </div>

                <div class="col-md-2">
                    <select name="kategori" class="form-select">
                        <option value="">Kategori</option>
                        <option>Pemrograman</option>
                        <option>Database</option>
                        <option>Networking</option>
                        <option>AI</option>
                        <option>Desain</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="number" name="min_harga" class="form-control" placeholder="Min">
                </div>

                <div class="col-md-2">
                    <input type="number" name="max_harga" class="form-control" placeholder="Max">
                </div>

                <div class="col-md-2">
                    <input type="number" name="tahun" class="form-control" placeholder="Tahun">
                </div>

                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="judul">Judul</option>
                        <option value="harga">Harga</option>
                        <option value="tahun">Tahun</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="radio" name="status" value="semua" checked> Semua
                    <input type="radio" name="status" value="tersedia"> Tersedia
                    <input type="radio" name="status" value="habis"> Habis
                </div>

                <div class="col-md-6">
                    <button class="btn btn-primary">Cari</button>
                    <a href="?export=csv" class="btn btn-success">Export CSV</a>
                    <a href="search_advanced.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    <?php if (!empty($_GET)): ?>
        <div class="card mt-4 shadow">
            <div class="card-body">

                <h5>Hasil: <?= count($hasil) ?> buku</h5>

                <?php if ($hasil): ?>
                    <table class="table table-striped">
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>

                        <?php foreach ($hasil as $b): ?>
                            <tr>
                                <td><?= $b['kode'] ?></td>
                                <td><?= highlight($b['judul'], $keyword) ?></td>
                                <td><?= highlight($b['pengarang'], $keyword) ?></td>
                                <td><?= $b['kategori'] ?></td>
                                <td><?= $b['tahun'] ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td><?= $b['stok'] > 0 ? 'Tersedia' : 'Habis' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                <?php else: ?>
                    <div class="alert alert-warning">Data tidak ditemukan</div>
                <?php endif; ?>

            </div>
        </div>
    <?php endif; ?>

</div>
</body>
</html>