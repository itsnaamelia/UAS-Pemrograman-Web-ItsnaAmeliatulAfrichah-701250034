<?php

require_once __DIR__ . '/../config/koneksi.php';

class Nilai {
    private $db;

    public function __construct() {
        $koneksi = new Koneksi();
        $this->db = $koneksi->getKoneksi();
    }

    // Menghitung nilai akhir
    public function hitungNilai($tugas, $uts, $uas) {
        if (
            !is_numeric($tugas) ||
            !is_numeric($uts) ||
            !is_numeric($uas) ||
            $tugas < 0 || $tugas > 100 ||
            $uts < 0 || $uts > 100 ||
            $uas < 0 || $uas > 100
        ) {
            return false;
        }

        return ($tugas * 0.30) +
               ($uts * 0.30) +
               ($uas * 0.40);
    }

    // Menentukan grade
    public function tentukanGrade($nilai) {
        if ($nilai >= 85) {
            return "A";
        } elseif ($nilai >= 75) {
            return "B";
        } elseif ($nilai >= 65) {
            return "C";
        } elseif ($nilai >= 50) {
            return "D";
        } else {
            return "E";
        }
    }

    // Menentukan status
    public function tentukanStatus($nilai) {
        return $nilai >= 60 ? "Lulus" : "Tidak Lulus";
    }

    // Menambahkan nilai
    public function tambahNilai($nim, $tugas, $uts, $uas) {
        $akhir = $this->hitungNilai($tugas, $uts, $uas);

        if ($akhir === false) {
            return false;
        }

        $grade = $this->tentukanGrade($akhir);
        $status = $this->tentukanStatus($akhir);

        $query = $this->db->prepare(
            "INSERT INTO nilai
            (nim, nilai_tugas, nilai_uts, nilai_uas,
            nilai_akhir, grade, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        return $query->execute([
            $nim, $tugas, $uts, $uas,
            $akhir, $grade, $status
        ]);
    }

    // Mengedit nilai mahasiswa
    public function editNilai($id, $tugas, $uts, $uas) {
        $akhir = $this->hitungNilai($tugas, $uts, $uas);

        if ($akhir === false) {
            return false;
        }

        $grade = $this->tentukanGrade($akhir);
        $status = $this->tentukanStatus($akhir);

        $query = $this->db->prepare(
            "UPDATE nilai SET
            nilai_tugas = ?,
            nilai_uts = ?,
            nilai_uas = ?,
            nilai_akhir = ?,
            grade = ?,
            status = ?
            WHERE id = ?"
        );

        return $query->execute([
            $tugas, $uts, $uas,
            $akhir, $grade, $status, $id
        ]);
    }

    // Menghapus nilai mahasiswa
    public function hapusNilai($id) {
        $query = $this->db->prepare(
            "DELETE FROM nilai WHERE id = ?"
        );

        return $query->execute([$id]);
    }

    // Mengambil satu data nilai
    public function ambilNilai($id) {
        $query = $this->db->prepare(
            "SELECT * FROM nilai WHERE id = ?"
        );

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // Menampilkan seluruh nilai
    public function tampilkanNilai() {
        $query = $this->db->prepare(
            "SELECT mahasiswa.nim, mahasiswa.nama,
            mahasiswa.program_studi, nilai.*
            FROM nilai
            INNER JOIN mahasiswa
            ON mahasiswa.nim = nilai.nim
            ORDER BY nilai.id DESC"
        );

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>