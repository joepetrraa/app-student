<?php
require 'config.php';

$nama = '';
$prodi = '';
$angkatan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $prodi    = trim($_POST['prodi']);
    $angkatan = (int)$_POST['angkatan'];

    if ($nama === '' || $prodi === '' || $angkatan === 0) {
        $error = 'Semua field wajib diisi.';
    } else {
        $stmt = $conn->prepare("INSERT INTO mahasiswa (nama, prodi, angkatan) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nama, $prodi, $angkatan);
        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top, #4f46e5 0, #020617 45%, #020617 100%);
            color: #e5e7eb;
        }
        .page-wrapper {
            padding-top: 40px;
            padding-bottom: 40px;
        }
        .card-modern {
            border: none;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.96);
            color: #e5e7eb;
            box-shadow:
                0 20px 40px rgba(15, 23, 42, 0.7),
                0 0 0 1px rgba(148, 163, 184, 0.08);
        }
        .card-modern-header {
            border-bottom: 1px solid rgba(148, 163, 184, 0.25);
        }
        .badge-soft {
            background: rgba(56, 189, 248, 0.12);
            color: #7dd3fc;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .btn-primary-modern {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            border: none;
            border-radius: 999px;
            padding-inline: 18px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.6);
        }
        .btn-primary-modern:hover {
            background: linear-gradient(135deg, #4338ca, #0891b2);
        }
        .btn-outline-light-rounded {
            border-radius: 999px;
        }
        .form-control,
        .form-select {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.6);
            color: #ffffffff;
        }
        .form-control:focus,
        .form-select:focus {
            background: rgba(15, 23, 42, 0.95);
            color: #e5e7eb;
            border-color: #38bdf8;
            box-shadow: 0 0 0 .15rem rgba(56,189,248,.35);
        }
        label {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #9ca3af;
        }
        .logo-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 12px rgba(34, 197, 94, 0.9);
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="container">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class=""></div>
                <div>
                    <h4 class="mb-0 text-white">Tambah Data Mahasiswa</h4>
                    <small class="text-secondary">Isi data mahasiswa kemudian simpan.</small>
                </div>
            </div>
            <a href="index.php" class="btn btn-outline-light btn-outline-light-rounded">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- Card Form -->
        <div class="card card-modern">
            <div class="card-header card-modern-header">
                <h6 class="mt-2 mb-0">Input Data Mahasiswa</h6>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control"
                               value="<?= htmlspecialchars($nama); ?>" placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="prodi">Prodi</label>
                        <input type="text" id="prodi" name="prodi" class="form-control"
                               value="<?= htmlspecialchars($prodi); ?>" placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="angkatan">Angkatan</label>
                        <input type="number" id="angkatan" name="angkatan" class="form-control"
                               value="<?= htmlspecialchars($angkatan); ?>" placeholder="">
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="index.php" class="btn btn-outline-light btn-outline-light-rounded">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary-modern">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer small text-secondary d-flex justify-content-between">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
