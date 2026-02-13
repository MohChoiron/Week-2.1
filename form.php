<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #b700ffff 0%, #ffffffff 100%);
            min-height: 100vh;
            padding-top: 80px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-card {
            background: #ffffffff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .form-header {
            background: #b700fff;
            color: #0d6efd;
            padding: 1.5rem;
            text-align: center;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: #fb00ff;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        .form-control, .form-select {
            border-left: none;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <?php include 'breadcrumb.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <div class="form-card mb-5">
                    <div class="form-header">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Form Data Mahasiswa</h4>
                        <p class="mb-0 small opacity-75">Silakan lengkapi data diri dengan benar</p>
                    </div>
                    
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-bold small text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person text-primary"></i></span>
                                    <input type="text" class="form-control" id="nama" name="nama" >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nim" class="form-label fw-bold small text-muted">NIM</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-heading text-primary"></i></span>
                                    <input type="text" class="form-control" id="nim" name="nim" >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="prodi" class="form-label fw-bold small text-muted">Program Studi</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-mortarboard text-primary"></i></span>
                                    <select class="form-select" id="prodi" name="prodi" required>
                                        <option value="" selected disabled></option>
                                        <option value="Teknik Informatika">Teknik Informatika</option>
                                        <option value="Sistem Informasi">Sistem Informasi</option>
                                        <option value="Manajemen Informatika">Manajemen Informatika</option>
                                        <option value="Teknik Komputer">Teknik Komputer</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="alamat" class="form-label fw-bold small text-muted">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt text-primary"></i></span>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" ></textarea>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-save me-2"></i>Simpan Data
                                </button>
                                <a href="tabel.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Batal & Kembali
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $nama   = htmlspecialchars($_POST['nama']);
                    $nim    = htmlspecialchars($_POST['nim']);
                    $prodi  = htmlspecialchars($_POST['prodi']);
                    $alamat = htmlspecialchars($_POST['alamat']);
                ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-5" role="alert">
                        <h5 class="alert-heading fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Data Berhasil Disimpan!</h5>
                        <hr>
                        <div class="row">
                            <div class="col-4 text-muted">Nama:</div>
                            <div class="col-8 fw-bold"><?php echo $nama; ?></div>
                            
                            <div class="col-4 text-muted">NIM:</div>
                            <div class="col-8"><?php echo $nim; ?></div>
                            
                            <div class="col-4 text-muted">Prodi:</div>
                            <div class="col-8"><?php echo $prodi; ?></div>
                            
                            <div class="col-4 text-muted">Alamat:</div>
                            <div class="col-8"><?php echo $alamat; ?></div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>