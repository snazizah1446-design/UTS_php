<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KHS - Arfan Raditya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .paper { background: white; width: 210mm; min-height: 297mm; padding: 20mm; margin: 20px auto; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header-line { border-bottom: 3px solid #278eb4; margin-bottom: 20px; }
        @media print { .no-print { display: none; } .paper { box-shadow: none; margin: 0; } }
    </style>
</head>
<body class="bg-secondary bg-opacity-10">

    <div class="container text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak PDF</button>
        <a href="index.php" class="btn btn-outline-dark">Kembali</a>
    </div>

    <div class="paper">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0">KARTU HASIL STUDI</h2>
                <p class="text-muted">Tahun Akademik 2025/2026</p>
            </div>
            <div class="text-end">
                <h6 class="fw-bold mb-0">Digital Business</h6>
                <p class="small text-muted">Politeknik Negeri Jember</p>
            </div>
        </div>
        
        <div class="header-line"></div>

        <div class="row mb-4">
            <div class="col-7">
                <small class="text-uppercase text-muted d-block">Nama Lengkap Mahasiswa</small>
                <span class="fw-bold h5">Arfan Raditya</span>
            </div>
            <div class="col-5 text-end">
                <small class="text-uppercase text-muted d-block">Nomor Induk Mahasiswa</small>
                <span class="fw-bold h5 text-primary">I43211234</span>
            </div>
        </div>

        <table class="table table-bordered align-middle mt-4">
            <thead class="table-light">
                <tr class="text-center">
                    <th width="50%">Mata Kuliah</th>
                    <th>Nilai Angka</th>
                    <th>Nilai Huruf</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="ps-3">Desain Grafis</td>
                    <td class="text-center">89</td>
                    <td class="text-center fw-bold text-success">A</td>
                </tr>
                <tr>
                    <td class="ps-3">Algoritma Pemrograman</td>
                    <td class="text-center">85</td>
                    <td class="text-center fw-bold text-success">A</td>
                </tr>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-7 pt-4">
                <p class="fst-italic small">* Sah tanpa tanda tangan basah</p>
            </div>
            <div class="col-5 text-end">
                <div class="p-3 border-top border-dark d-inline-block" style="min-width: 200px;">
                    <p class="mb-0 small text-muted">IPK KUMULATIF</p>
                    <h2 class="fw-bold text-primary">3.70</h2>
                </div>
            </div>
        </div>
    </div>

</body>
</html>