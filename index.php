<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIAKAD MINI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar { background-color: #8513ef !important; box-shadow: 0 2px 10px rgba(18, 203, 228, 0.1); }
        .main-card { border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(35, 192, 216, 0.05); }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1 mx-auto">SIAKAD MINI</span>
        </div>
    </nav>

    <div class="container">
        <div class="card main-card p-4">
            <h5 class="fw-bold mb-4 border-bottom pb-2">Input Data Mahasiswa</h5>
            <form action="khs.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control" placeholder="Arfan Raditya" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="I43211234" required>
                    </div>
                    
                    <div class="col-12 mt-4">
                        <h6 class="fw-bold text-secondary">Mata Kuliah & Skor</h6>
                    </div>

                    <div class="col-md-8">
                        <input type="text" name="mk1" class="form-control" placeholder="Desain Grafis">
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="nilai1" class="form-control" placeholder="89">
                    </div>

                    <div class="col-md-8">
                        <input type="text" name="mk2" class="form-control" placeholder="Algoritma pemrograman">
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="nilai2" class="form-control" placeholder="85">
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn btn-success px-5">Generate KHS</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>