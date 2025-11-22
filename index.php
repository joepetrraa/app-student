<?php
require 'config.php';

// Hapus data
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM mahasiswa WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Ambil data
$result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (buat icon edit / delete) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top, #4f46e5 0, #020617 45%, #020617 100%);
            color: #0f172a;
        }
        .page-wrapper {
            padding-top: 40px;
            padding-bottom: 40px;
        }
        .card-modern {
            border: none;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.96);
            color: #ffffffff;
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
        .btn-icon {
            border-radius: 999px !important;
            padding-inline: 10px !important;
        }
        .table-modern {
            color: #000000ff;
            vertical-align: middle;
        }
        .table-modern thead {
            background: radial-gradient(circle at top left, #1d4ed8, #020617);
        }
        .table-modern thead th {
            border-bottom: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #000000ff;
        }
        .table-modern tbody tr {
    background: rgba(255, 255, 255, 0.03); /* transparan gelap */
    border-color: rgba(148, 163, 184, 0.1);
 }
.table-modern tbody tr:hover {
    background: rgba(255, 255, 255, 0.08);
}
.table-modern td {
    color: #000000ff; /* teks jadi lebih terang */
}

        .pill-prodi {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.14);
            color: #000000ff;
            font-size: 12px;
        }
        .pill-angkatan {
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(52, 211, 153, 0.14);
            color: #000000ff;
            font-size: 12px;
        }
        .search-input {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.4);
            color: #e5e7eb;
            border-radius: 999px;
            padding-left: 38px;
        }
        .search-input::placeholder {
            color: #6b7280;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 16px;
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
                    <h4 class="mb-0 text-white">Manajemen Data Mahasiswa</h4>
                </div>
            </div>
            <a href="create.php" class="btn btn-primary-modern d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Mahasiswa</span>
            </a>
        </div>

        <!-- Card -->
        <div class="card card-modern">
            <div class="card-header card-modern-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex flex-column">
                    <span class="fw-semibold">Daftar Mahasiswa Terdaftar</span>
                    <small class="text-secondary">
                    </small>
                </div>
                <div class="position-relative">
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th style="width: 110px;">Angkatan</th>
                            <th style="width: 140px;" class="text-center">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-secondary"><?= $row['id']; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></div>
                                    </td>
                                    <td>
                                        <span class="pill-prodi">
                                            <i class="bi bi-mortarboard"></i>
                                            <?= htmlspecialchars($row['prodi']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="pill-angkatan">
                                            <?= htmlspecialchars($row['angkatan']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="edit.php?id=<?= $row['id']; ?>"
                                               class="btn btn-sm btn-outline-info btn-icon"
                                               title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="index.php?delete=<?= $row['id']; ?>"
                                               class="btn btn-sm btn-outline-danger btn-icon"
                                               onclick="return confirm('Yakin mau hapus data ini?');"
                                               title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-secondary">
                                    Belum ada data mahasiswa. Klik
                                    <span class="text-info">“Tambah Mahasiswa”</span>
                                    untuk menambahkan data pertama.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center small text-secondary">
                <span><i></i></span>
                <span>JOE PETRA-1204230041</span>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS (opsional, untuk komponen interaktif) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
