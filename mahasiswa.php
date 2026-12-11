<?php
require_once 'config/koneksi.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$pesan = "";

// PROSES TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $prodi = trim($_POST['program_studi']);

    if ($nim !== "" && $nama !== "" && $prodi !== "") {
        try {
            $query = $conn->prepare(
                "INSERT INTO mahasiswa (nim, nama, program_studi)
                 VALUES (?, ?, ?)"
            );

            $query->execute([$nim, $nama, $prodi]);

            header("Location: mahasiswa.php?pesan=tambah");
            exit;
        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan data. NIM mungkin sudah digunakan.";
        }
    } else {
        $pesan = "Semua kolom wajib diisi!";
    }
}

// PROSES EDIT DATA
if (isset($_POST['edit'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $prodi = trim($_POST['program_studi']);

    if ($nim !== "" && $nama !== "" && $prodi !== "") {
        $query = $conn->prepare(
            "UPDATE mahasiswa
             SET nama = ?, program_studi = ?
             WHERE nim = ?"
        );

        $query->execute([$nama, $prodi, $nim]);

        header("Location: mahasiswa.php?pesan=edit");
        exit;
    } else {
        $pesan = "Semua kolom wajib diisi!";
    }
}

// PROSES HAPUS DATA
if (isset($_POST['hapus'])) {
    $nim = $_POST['nim'];

    try {
        $query = $conn->prepare(
            "DELETE FROM mahasiswa WHERE nim = ?"
        );

        $query->execute([$nim]);

        header("Location: mahasiswa.php?pesan=hapus");
        exit;
    } catch (PDOException $e) {
        $pesan = "Data tidak dapat dihapus karena masih memiliki data nilai.";
    }
}

// MENGAMBIL DATA UNTUK EDIT
$dataEdit = null;

if (isset($_GET['edit'])) {
    $query = $conn->prepare(
        "SELECT * FROM mahasiswa WHERE nim = ?"
    );

    $query->execute([$_GET['edit']]);
    $dataEdit = $query->fetch(PDO::FETCH_ASSOC);
}

// MENAMPILKAN SELURUH DATA
$query = $conn->query(
    "SELECT * FROM mahasiswa ORDER BY nama ASC"
);

$dataMahasiswa = $query->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'tambah') {
        $pesan = "Data mahasiswa berhasil ditambahkan!";
    } elseif ($_GET['pesan'] == 'edit') {
        $pesan = "Data mahasiswa berhasil diperbarui!";
    } elseif ($_GET['pesan'] == 'hapus') {
        $pesan = "Data mahasiswa berhasil dihapus!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa - SINMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">

    <h3 class="logo">SINMA</h3>

    <p class="subtitle">
        Sistem Informasi Nilai Mahasiswa
    </p>

    <hr>

    <a href="index.php" class="menu">Dashboard</a>

    <a href="mahasiswa.php" class="menu active">
        Data Mahasiswa
    </a>

    <a href="nilai.php" class="menu">
        Pengolahan Nilai
    </a>

    <a href="laporan.php" class="menu">
        Laporan Nilai
    </a>

</div>

<div class="main-content">

    <nav class="navbar bg-white shadow-sm px-4">

        <span class="navbar-brand fw-bold">
            Data Mahasiswa
        </span>

        <span class="text-secondary">
            Admin SINMA
        </span>

    </nav>

    <div class="container-fluid p-4">

        <h3 class="fw-bold">Data Mahasiswa</h3>

        <p class="text-secondary">
            Kelola data mahasiswa yang terdaftar di SINMA.
        </p>

        <?php if ($pesan != ""): ?>

            <div class="alert alert-info alert-dismissible fade show">
                <?php echo htmlspecialchars($pesan); ?>

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>

        <?php endif; ?>

        <!-- FORM TAMBAH DAN EDIT -->

        <div class="table-container mb-4">

            <h5 class="fw-bold mb-3">

                <?php echo $dataEdit ? "Edit Mahasiswa" : "Tambah Mahasiswa"; ?>

            </h5>

            <form method="POST">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">NIM</label>

                        <input type="text"
                               name="nim"
                               class="form-control"
                               value="<?php echo htmlspecialchars($dataEdit['nim'] ?? ''); ?>"
                               <?php echo $dataEdit ? 'readonly' : ''; ?>
                               placeholder="Masukkan NIM"
                               required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Nama Mahasiswa</label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?php echo htmlspecialchars($dataEdit['nama'] ?? ''); ?>"
                               placeholder="Masukkan nama"
                               required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Program Studi</label>

                        <input type="text"
                               name="program_studi"
                               class="form-control"
                               value="<?php echo htmlspecialchars($dataEdit['program_studi'] ?? ''); ?>"
                               placeholder="Masukkan program studi"
                               required>

                    </div>

                </div>

                <?php if ($dataEdit): ?>

                    <button type="submit" name="edit"
                            class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="mahasiswa.php"
                       class="btn btn-secondary">
                        Batal
                    </a>

                <?php else: ?>

                    <button type="submit" name="tambah"
                            class="btn btn-primary">
                        + Tambah Mahasiswa
                    </button>

                <?php endif; ?>

            </form>

        </div>

        <!-- TABEL DATA MAHASISWA -->

        <div class="table-container">

            <h5 class="fw-bold mb-3">
                Daftar Mahasiswa
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($dataMahasiswa) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($dataMahasiswa as $mhs): ?>

                            <tr>

                                <td><?php echo $no++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($mhs['nim']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($mhs['nama']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($mhs['program_studi']); ?>
                                </td>

                                <td>

                                    <a href="mahasiswa.php?edit=<?php echo urlencode($mhs['nim']); ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

                                        <input type="hidden"
                                               name="nim"
                                               value="<?php echo htmlspecialchars($mhs['nim']); ?>">

                                        <button type="submit"
                                                name="hapus"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5"
                                class="text-center text-secondary">

                                Belum ada data mahasiswa.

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