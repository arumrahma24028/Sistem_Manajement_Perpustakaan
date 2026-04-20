<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

<?php
function sanitize($data) {
    return htmlspecialchars(trim($data));
}

$errors = [];
$error_list = [];
$success = false;

$nama = '';
$email = '';
$telepon = '';
$alamat = '';
$jk = '';
$tgl_lahir = '';
$pekerjaan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = sanitize($_POST['nama'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $telepon = sanitize($_POST['telepon'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');
    $jk = $_POST['jk'] ?? '';
    $tgl_lahir = $_POST['tgl_lahir'] ?? '';
    $pekerjaan = $_POST['pekerjaan'] ?? '';

    // Nama
    if (empty($nama)) {
        $errors['nama'] = "Nama wajib diisi";
        $error_list[] = "Nama wajib diisi";
    } elseif (strlen($nama) < 3) {
        $errors['nama'] = "Minimal 3 karakter";
        $error_list[] = "Minimal 3 karakter";
    }

    // Email
    if (empty($email)) {
        $errors['email'] = "Email wajib diisi";
        $error_list[] = "Email wajib diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
        $error_list[] = "Format email tidak valid";
    }

    // Telepon
    if (empty($telepon)) {
        $errors['telepon'] = "Telepon wajib diisi";
        $error_list[] = "Telepon wajib diisi";
    } elseif (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
        $errors['telepon'] = "Format harus 08xxxxxxxxxx (10-13 digit)";
        $error_list[] = "Format 08xxxxxxxxxx";
    }

    // Alamat
    if (empty($alamat)) {
        $errors['alamat'] = "Alamat wajib diisi";
        $error_list[] = "Alamat wajib diisi";
    } elseif (strlen($alamat) < 10) {
        $errors['alamat'] = "Minimal 10 karakter";
        $error_list[] = "Minimal 10 karakter";
    }

    // Jenis Kelamin
    if (empty($jk)) {
        $errors['jk'] = "Pilih jenis kelamin";
        $error_list[] = "Pilih jenis kelamin";
    }

    // Tanggal lahir
    if (empty($tgl_lahir)) {
        $errors['tgl_lahir'] = "Tanggal lahir wajib diisi";
        $error_list[] = "Tanggal wajib diisi";
    } else {
        $birth = new DateTime($tgl_lahir);
        $today = new DateTime();
        $umur = $today->diff($birth)->y;

        if ($umur < 10) {
            $errors['tgl_lahir'] = "Umur minimal 10 tahun";
            $error_list[] = "Umur minimal 10 tahun";
        }
    }

    // Pekerjaan
    if (empty($pekerjaan)) {
        $errors['pekerjaan'] = "Pekerjaan wajib dipilih";
        $error_list[] = "Pekerjaan wajib dipilih";
    }

    if (count($errors) == 0) {
        $success = true;
    }
}
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Form Registrasi Anggota</h4>
    </div>

    <div class="card-body">

        <!-- SUCCESS -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Berhasil!</strong> Data anggota berhasil disimpan.
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5>Data Anggota</h5>
                    <p><strong>Nama:</strong> <?= $nama ?></p>
                    <p><strong>Email:</strong> <?= $email ?></p>
                    <p><strong>Telepon:</strong> <?= $telepon ?></p>
                    <p><strong>Alamat:</strong> <?= $alamat ?></p>
                    <p><strong>Jenis Kelamin:</strong> <?= $jk ?></p>
                    <p><strong>Tanggal Lahir:</strong> <?= $tgl_lahir ?></p>
                    <p><strong>Pekerjaan:</strong> <?= $pekerjaan ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- ERROR GLOBAL -->
        <?php if (count($error_list) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($error_list as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama"
                    class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                    value="<?= $nama ?>">
                <div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= $email ?>">
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon"
                    class="form-control <?= isset($errors['telepon']) ? 'is-invalid' : '' ?>"
                    value="<?= $telepon ?>">
                <div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                    class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"><?= $alamat ?></textarea>
                <div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label><br>
                <input type="radio" name="jk" value="Laki-laki" <?= ($jk=='Laki-laki')?'checked':'' ?>> Laki-laki
                <input type="radio" name="jk" value="Perempuan" <?= ($jk=='Perempuan')?'checked':'' ?>> Perempuan
                <div class="text-danger small"><?= $errors['jk'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir"
                    class="form-control <?= isset($errors['tgl_lahir']) ? 'is-invalid' : '' ?>"
                    value="<?= $tgl_lahir ?>">
                <div class="invalid-feedback"><?= $errors['tgl_lahir'] ?? '' ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Pekerjaan</label>
                <select name="pekerjaan"
                    class="form-select <?= isset($errors['pekerjaan']) ? 'is-invalid' : '' ?>">
                    <option value="">-- Pilih --</option>
                    <option value="Pelajar" <?= ($pekerjaan=='Pelajar')?'selected':'' ?>>Pelajar</option>
                    <option value="Mahasiswa" <?= ($pekerjaan=='Mahasiswa')?'selected':'' ?>>Mahasiswa</option>
                    <option value="Pegawai" <?= ($pekerjaan=='Pegawai')?'selected':'' ?>>Pegawai</option>
                    <option value="Lainnya" <?= ($pekerjaan=='Lainnya')?'selected':'' ?>>Lainnya</option>
                </select>
                <div class="invalid-feedback"><?= $errors['pekerjaan'] ?? '' ?></div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Daftar</button>
                <a href="<?= $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            </div>

        </form>

    </div>
</div>

        </div>
    </div>
</div>

</body>
</html>