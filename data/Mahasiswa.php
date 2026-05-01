<?php

class Mahasiswa
{
    var string $nama;
    var int $nim;
    var ?float $ipk;
    var string $jurusan = "Manajemen Informatika";

    const APP_VERSION = 1.0;
    const AUTHOR = "ADM-BINAS";

    function __construct(string $nama, int $nim)
    {
        $this->nama = $nama;
        $this->nim = $nim;
    }

    static function garis(): void
    {
        echo "=============================================" . PHP_EOL;
    }

    function appHeader()
    {
        self::garis();
        echo "Versi Aplikasi = " . self::APP_VERSION . PHP_EOL;
        echo "Authored by = " . self::AUTHOR . PHP_EOL;
        self::garis();
    }

    function statusBeasiswa()
    {
        self::garis();
        if ($this->ipk >= 3.0 && $this->ipk <= 4.0) {
            echo "Selamat, anda berhak melanjutkan beasiswa ini kembali!" . PHP_EOL;
        } else {
            echo "Mohon maaf, nilai anda tidak mencukupi untuk melanjutkan beasiswa" . PHP_EOL;
        }
        self::garis();
    }

    function infoMahasiswa()
    {
        echo "Nama mahasiswa = $this->nama" . PHP_EOL;
        echo "Jurusan Mahasiswa = $this->jurusan" . PHP_EOL;
        echo "Nomor Induk Mahasiswa = $this->nim" . PHP_EOL;
        echo "IPK (Indeks Prestasi Kumulatif) = $this->ipk" . PHP_EOL;
        return $this->statusBeasiswa();
    }

    function __destruct()
    {
        echo "Object $this->nama sudah selesai dijalankan" . PHP_EOL;
    }
}
