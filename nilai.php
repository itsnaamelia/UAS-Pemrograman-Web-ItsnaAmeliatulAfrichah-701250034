<?php
require_once 'config/koneksi.php';
require_once 'classes/nilai.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$nilai = new Nilai();
$pesan = "";
$jenisPesan = "danger";

// PROSES TAMBAH NILAI
if (isset($_POST['simpan'])) {

    $nim = trim($_POST['nim']);
    $tugas = $_POST['nilai_tugas'];
    $uts = $_POST['nilai_uts'];
    $uas = $_POST['nilai_uas'];

    if (
        $nim == "" ||
        !is_numeric($tugas) ||
        !is_numeric($uts) ||
        !is_numeric($uas) ||
        $tugas < 0 || $tugas > 100 ||
        $uts < 0 || $uts > 100 ||
        $uas < 0 || $uas > 100
    ) {
        $pesan = "Pastikan mahasiswa dipilih dan semua nilai berada di antara 0 sampai 100.";
    } else {
        try {
            $berhasil = $nilai->tambahNilai(
                $nim,
                $tugas,
                $uts,
                $uas
            );

            if ($berhasil) {
                header("Location: nilai.php?pesan=berhasil");
                exit;
            } else {
                $pesan = "Gagal menyimpan nilai.";
            }

        } catch (PDOException $e) {
            $pesan = "Terjadi kesalahan saat menyimpan nilai.";
        }
    }
}

// PESAN BERHASIL
if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') {
    $pesan = "Nilai mahasiswa berhasil disimpan!";
    $jenisPesan = "success";
}

// MENGAMBIL DATA MAHASISWA
$queryMahasiswa = $conn->query(
    "SELECT * FROM mahasiswa ORDER BY nama ASC"
);

$dataMahasiswa = $queryMahasiswa->fetchAll(PDO::FETCH_ASSOC);

// MENGAMBIL DATA NILAI
$dataNilai = $nilai->tampilkanNilai();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengolahan Nilai - SINMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">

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

    <a href="nilai.php" class="menu active">
        Pengolahan Nilai
    </a>

    <a href="laporan.php" class="menu">
        Laporan Nilai
    </a>

</div>

<!-- KONTEN UTAMA -->

<div class="main-content">

    <nav class="navbar bg-white shadow-sm px-4">

        <span class="navbar-brand fw-bold">
            Pengolahan Nilai
        </span>

        <span class="text-secondary">
            Admin SINMA
        </span>

    </nav>

    <div class="container-fluid p-4">

        <h3 class="fw-bold">
            Pengolahan Nilai Mahasiswa
        </h3>

        <p class="text-secondary">
            Input dan kelola nilai akademik mahasiswa.
        </p>

        <!-- PESAN -->

        <?php if ($pesan != ""): ?>

            <div class="alert alert-<?php echo $jenisPesan; ?> alert-dismissible fade show">

                <?php echo htmlspecialchars($pesan); ?>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        <?php endif; ?>

        <!-- FORM INPUT NILAI -->

        <div class="table-container mb-4">

            <h5 class="fw-bold mb-4">
                Form Input Nilai
            </h5>

            <?php if (count($dataMahasiswa) > 0): ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Pilih Mahasiswa
                        </label>

                        <select name="nim" class="form-select" required>

                            <option value="">
                                -- Pilih Mahasiswa --
                            </option>

                            <?php foreach ($dataMahasiswa as $mhs): ?>

                                <option value="<?php echo htmlspecialchars($mhs['nim']); ?>">

                                    <?php echo htmlspecialchars($mhs['nim']); ?>
                                    -
                                    <?php echo htmlspecialchars($mhs['nama']); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Nilai Tugas (30%)
                            </label>

                            <input type="number"
                                   name="nilai_tugas"
                                   class="form-control"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   placeholder="0 - 100"
                                   required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Nilai UTS (30%)
                            </label>

                            <input type="number"
                                   name="nilai_uts"
                                   class="form-control"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   placeholder="0 - 100"
                                   required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Nilai UAS (40%)
                            </label>

                            <input type="number"
                                   name="nilai_uas"
                                   class="form-control"
                                   min="0"
                                   max="100"
                                   step="0.01"
                                   placeholder="0 - 100"
                                   required>

                        </div>

                    </div>

                    <button type="submit"
                            name="simpan"
                            class="btn btn-primary">

                        Simpan Nilai

                    </button>

                </form>

            <?php else: ?>

                <div class="alert alert-warning">
                    Belum ada mahasiswa. Tambahkan data mahasiswa terlebih dahulu.
                </div>

            <?php endif; ?>

        </div>

        <!-- TABEL NILAI -->

        <div class="table-container">

            <h5 class="fw-bold mb-3">
                Daftar Nilai Mahasiswa
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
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
                                    <?php echo htmlspecialchars($row['program_studi']); ?>
                                </td>

                                <td><?php echo $row['nilai_tugas']; ?></td>

                                <td><?php echo $row['nilai_uts']; ?></td>

                                <td><?php echo $row['nilai_uas']; ?></td>

                                <td class="fw-bold">
                                    <?php echo $row['nilai_akhir']; ?>
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo htmlspecialchars($row['grade']); ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($row['status'] == 'Lulus'): ?>

                                        <span class="badge bg-success">
                                            Lulus
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Tidak Lulus
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="10"
                                class="text-center text-secondary">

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>