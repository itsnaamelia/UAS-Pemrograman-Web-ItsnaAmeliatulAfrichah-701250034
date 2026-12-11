<?php

require_once __DIR__ . '/../config/koneksi.php';

class Mahasiswa {
    private $db;

    public function __construct() {
        $koneksi = new Koneksi();
        $this->db = $koneksi->getKoneksi();
    }

    public function tampilkanMahasiswa() {
        $query = $this->db->prepare(
            "SELECT * FROM mahasiswa ORDER BY nama ASC"
        );

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahMahasiswa($nim, $nama, $prodi) {
        $query = $this->db->prepare(
            "INSERT INTO mahasiswa
            (nim, nama, program_studi)
            VALUES (?, ?, ?)"
        );

        return $query->execute([$nim, $nama, $prodi]);
    }
}

?>