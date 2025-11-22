<?php
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data mahasiswa
$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die('Data mahasiswa tidak ditemukan.');
}

$nama     = $data['nama'];
$prodi    = $data['prodi'];
$angkatan = $data['angkatan'];
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $prodi    = trim($_POST['prodi']);
    $angkatan = (int)$_POST['angkatan'];

    if ($nama === '' || $prodi === '' || $angkatan === 0) {
        $error = 'Semua field wajib diisi.';
    } else {
        $stmt = $conn->prepare("UPDATE mahasiswa SET nama = ?, prodi = ?, angkatan = ? WHERE id = ?");
        $stmt->bind_param("ssii", $nama, $prodi, $angkatan, $id);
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
    <title>Edit Mahasiswa</title>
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
            background: rgba(34, 197, 94, 0.18);
            color: #6ee7b7;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .btn-primary-modern {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            border-radius: 999px;
            padding-inline: 18px;
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.5);
        }
        .btn-primary-modern:hover {
            background: linear-gradient(135deg, #15803d, #16a34a);
        }
        .btn-outline-light-rounded {
            border-radius: 999px;
        }
        .form-control,
        .form-select {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.6);
            color: #e5e7eb;
        }
        .form-control:focus,
        .form-select:focus {
            background: rgba(15, 23, 42, 0.95);
            color: #e5e7eb;
            border-color: #4ade80;
            box-shadow: 0 0 0 .15rem rgba(74,222,128,.35);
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
                    <h4 class="mb-0 text-white">Edit Data Mahasiswa</h4>
                    <small class="text-secondary">Perbarui data mahasiswa lalu simpan perubahan.</small>
                </div>
            </div>
            <a href="index.php" class="btn btn-outline-light btn-outline-light-rounded">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- Card Form -->
        <div class="card card-modern">
            <div class="card-header card-modern-header">
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control"
                               value="<?= htmlspecialchars($nama); ?>" placeholder="Nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label for="prodi">Prodi</label>
                        <input type="text" id="prodi" name="prodi" class="form-control"
                               value="<?= htmlspecialchars($prodi); ?>" placeholder="Sistem Informasi, Informatika, dll">
                    </div>
                    <div class="mb-3">
                        <label for="angkatan">Angkatan</label>
                        <input type="number" id="angkatan" name="angkatan" class="form-control"
                               value="<?= htmlspecialchars($angkatan); ?>" placeholder="2023">
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="index.php" class="btn btn-outline-light btn-outline-light-rounded">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary-modern">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer small text-secondary d-flex justify-content-between">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
