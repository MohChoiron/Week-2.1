<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang | Sistem Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #b700ffff 0%, #dcd7d7ff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-section {
            text-align: center;
            padding: 3rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.19);
            max-width: 600px;
        }
        </style>
<?php include 'navbar.php'; ?>

    <div class="container mt-3">
       <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
           
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="hero-section">
            <div class="mb-4">
                <i class="bi bi-mortarboard-fill text-primary" style="font-size: 4rem;"></i>
            </div>
            <h1 class="display-5 fw-bold text-dark">Akademi Polije </h1>
            <p class="lead text-muted mb-4">
                Selamat datang di portal data mahasiswa. Kelola data akademik, input formulir, dan lihat tabel mahasiswa dengan mudah.
            </p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="tabel.php" class="btn btn-primary btn-lg px-4 gap-3">
                    <i class="bi bi-table me-2"></i>Lihat Data
                </a>
                <a href="form.php" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="bi bi-pencil-square me-2"></i>Input Baru
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>