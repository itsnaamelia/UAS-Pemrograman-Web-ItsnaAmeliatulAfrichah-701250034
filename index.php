<?php
require_once 'config/koneksi.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

// Menghitung jumlah mahasiswa
$totalMahasiswa = $conn->query(
    "SELECT COUNT(*) FROM mahasiswa"
)->fetchColumn();

// Menghitung jumlah data nilai
$totalNilai = $conn->query(
    "SELECT COUNT(*) FROM nilai"
)->fetchColumn();

// Menghitung rata-rata nilai
$rataRata = $conn->query(
    "SELECT AVG(nilai_akhir) FROM nilai"
)->fetchColumn();

$rataRata = $rataRata !== null
    ? number_format($rataRata, 2)
    : "0.00";

// Mengambil data nilai terbaru
$query = $conn->query(
    "SELECT mahasiswa.nim, mahasiswa.nama,
    nilai.nilai_akhir, nilai.grade, nilai.status
    FROM mahasiswa
    INNER JOIN nilai ON mahasiswa.nim = nilai.nim
    ORDER BY nilai.id DESC
    LIMIT 5"
);

$dataNilai = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SINMA - Sistem Informasi Nilai Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h3 class="logo">SINMA</h3>
    <p class="subtitle">Sistem Informasi Nilai Mahasiswa</p>

    <hr>

    <a href="index.php" class="menu active">Dashboard</a>
    <a href="mahasiswa.php" class="menu">Data Mahasiswa</a>
    <a href="nilai.php" class="menu">Pengolahan Nilai</a>
    <a href="laporan.php" class="menu">Laporan Nilai</a>
</div>

<div class="main-content">

    <nav class="navbar navbar-light bg-white shadow-sm px-4">
        <span class="navbar-brand fw-bold">
            Dashboard
        </span>

        <span class="text-secondary">
            Admin SINMA
        </span>
    </nav>

    <div class="container-fluid p-4">

        <h3 class="fw-bold">Selamat Datang di SINMA!</h3>

        <p class="text-secondary">
            Sistem Informasi Pengelolaan Nilai Mahasiswa
        </p>

        <div class="row g-4 mt-2">

            <div class="col-md-4">
                <div class="card-box">
                    <h6>Total Mahasiswa</h6>
                    <h2><?php echo $totalMahasiswa; ?></h2>
                    <p>Mahasiswa terdaftar</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box">
                    <h6>Total Data Nilai</h6>
                    <h2><?php echo $totalNilai; ?></h2>
                    <p>Nilai telah diproses</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-box">
                    <h6>Rata-rata Nilai</h6>
                    <h2><?php echo $rataRata; ?></h2>
                    <p>Rata-rata seluruh mahasiswa</p>
                </div>
            </div>

        </div>

        <div class="table-container mt-5">

            <h5 class="fw-bold mb-3">
                Data Nilai Mahasiswa Terbaru
            </h5>

            <div class="table-responsive">
                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($dataNilai) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataNilai as $row): ?>

                        <tr>
                            <td><?php echo $no++; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row['nim']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['nama']); ?>
                            </td>

                            <td>
                                <?php echo $row['nilai_akhir']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['grade']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['status']); ?>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-secondary">
                                Belum ada data nilai mahasiswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>

        <footer class="text-center text-secondary mt-5">
            © 2026 SINMA | Sistem Informasi Nilai Mahasiswa
        </footer>

    </div>
</div>

</body>
</html>