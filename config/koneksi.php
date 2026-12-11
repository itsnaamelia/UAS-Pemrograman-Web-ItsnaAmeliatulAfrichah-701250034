<?php

class Koneksi {
    private $host = "localhost";
    private $database = "sinma";
    private $username = "root";
    private $password = "";

    public function getKoneksi() {
        try {
            $koneksi = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->database .
                ";charset=utf8",
                $this->username,
                $this->password
            );

            $koneksi->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $koneksi;

        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
}

?>