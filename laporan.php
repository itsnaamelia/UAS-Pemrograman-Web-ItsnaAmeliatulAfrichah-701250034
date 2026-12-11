<?php
require_once 'config/koneksi.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

// PENCARIAN DATA
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$sql = "SELECT mahasiswa.nim,
               mahasiswa.nama,
               mahasiswa.program_studi,
               nilai.nilai_tugas,
               nilai.nilai_uts,
               nilai.nilai_uas,
               nilai.nilai_akhir,
               nilai.grade,
               nilai.status
        FROM nilai
        INNER JOIN mahasiswa
        ON mahasiswa.nim = nilai.nim";

if ($cari != '') {
    $sql .= " WHERE mahasiswa.nim LIKE :cari
              OR mahasiswa.nama LIKE :cari";
}

$sql .= " ORDER BY mahasiswa.nama ASC";

$query = $conn->prepare($sql);

if ($cari != '') {
    $query->bindValue(':cari', "%$cari%");
}

$query->execute();

$dataLaporan = $query->fetchAll(PDO::FETCH_ASSOC);

// STATISTIK LAPORAN
$totalData = count($dataLaporan);

$totalLulus = 0;
$totalTidakLulus = 0;

foreach ($dataLaporan as $row) {
    if ($row['status'] == 'Lulus') {
        $totalLulus++;
    } else {
        $totalTidakLulus++;
    }
}

$rataRata = 0;

if ($totalData > 0) {
    $jumlahNilai = 0;

    foreach ($dataLaporan as $row) {
        $jumlahNilai += $row['nilai_akhir'];
    }

    $rataRata = $jumlahNilai / $totalData;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan Nilai - SINMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>
        @media print {
            .sidebar,
            .navbar,
            .form-pencarian,
            .tombol-cetak,
            footer {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
            }

            body {
                background: white !important;
            }

            .table-container {
                box-shadow: none !important;
            }

            .container-fluid {
                padding: 0 !important;
            }
        }
    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h3 class="logo">SINMA</h3>

    <p class="subtitle">
        Sistem Informasi Nilai Mahasiswa
    </p>

    <hr>

    <a href="index.php" class="menu">
        Dashboard
    </a>

    <a href="mahasiswa.php" class="menu">
        Data Mahasiswa
    </a>

    <a href="nilai.php" class="menu">
        Pengolahan Nilai
    </a>

    <a href="laporan.php" class="menu active">
        Laporan Nilai
    </a>

</div>

<!-- KONTEN UTAMA -->

<div class="main-content">

    <nav class="navbar bg-white shadow-sm px-4">

        <span class="navbar-brand fw-bold">
            Laporan Nilai
        </span>

        <span class="text-secondary">
            Admin SINMA
        </span>

    </nav>

    <div class="container-fluid p-4">

        <h3 class="fw-bold">
            Laporan Nilai Mahasiswa
        </h3>

        <p class="text-secondary">
            Rekapitulasi hasil pengolahan nilai mahasiswa.
        </p>

        <!-- STATISTIK -->

        <div class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="card-box">

                    <h6>Total Data Nilai</h6>

                    <h2><?php echo $totalData; ?></h2>

                    <p>Data nilai ditemukan</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-box">

                    <h6>Mahasiswa Lulus</h6>

                    <h2><?php echo $totalLulus; ?></h2>

                    <p>Status kelulusan</p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-box">

                    <h6>Rata-rata Nilai</h6>

                    <h2>
                        <?php echo number_format($rataRata, 2); ?>
                    </h2>

                    <p>Rata-rata nilai akhir</p>

                </div>

            </div>

        </div>

        <!-- PENCARIAN -->

        <div class="table-container mb-4 form-pencarian">

            <form method="GET" class="row g-2">

                <div class="col-md-9">

                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari NIM atau nama mahasiswa..."
                           value="<?php echo htmlspecialchars($cari); ?>">

                </div>

                <div class="col-md-3">

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Cari Data
                    </button>

                </div>

            </form>

        </div>

        <!-- TABEL LAPORAN -->

        <div class="table-container">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h5 class="fw-bold">
                        Rekap Nilai Mahasiswa
                    </h5>

                    <small class="text-secondary">
                        Sistem Informasi Nilai Mahasiswa
                    </small>

                </div>

                <button onclick="window.print()"
                        class="btn btn-success tombol-cetak">

                    Cetak Laporan

                </button>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($totalData > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataLaporan as $row): ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['nim']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['nama']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['program_studi']); ?>
                                </td>

                                <td><?php echo $row['nilai_tugas']; ?></td>

                                <td><?php echo $row['nilai_uts']; ?></td>

                                <td><?php echo $row['nilai_uas']; ?></td>

                                <td class="fw-bold">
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

                            <td colspan="10"
                                class="text-center text-secondary">

                                Belum ada data laporan nilai.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p class="text-secondary mt-3">
                Total mahasiswa: <?php echo $totalData; ?>
            </p>

        </div>

        <footer class="text-center text-secondary mt-5">

            © 2026 SINMA | Sistem Informasi Nilai Mahasiswa

        </footer>

    </div>

</div>

</body>
</html>