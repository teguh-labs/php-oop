<?php

namespace Interfaces\Pesawat;

use Override;

interface Pesawat{
    public function computer();
    public function aoa();
    public function steering();
}

class Boeing implements Pesawat{
    #[Override]
    public function computer() {
        echo "Boeing menggunakan FMC";
    }

    #[Override]
    public function aoa() {
        echo "Jumlah AoA sensor = 2";
    }

    #[Override]
    public function steering() {
        echo "Jenis setir = Yoke";
    }
}

class Airbus implements Pesawat{
    #[Override]
    public function computer() {
        echo "Airbus menggunakan MCDU";
    }

    #[Override]
    public function aoa() {
        echo "Jumlah AoA sensor = 3 bahkan lebih";
    }

    #[Override]
    public function steering() {
        echo "Jenis setir = Sidestick";
    }
}

// Type Hinting & Polymorphism:
// Kita bikin sebuah fungsi untuk mekanik mengecek sistem kemudi
function cekKemudiPesawat(Pesawat $pesawat) {
    // Fungsi ini NGGAK PEDULI apakah pesawatnya Boeing atau Airbus.
    // Yang fungsi ini pedulikan: "Gue tau pasti object ini punya fungsi steering() karena dia implements Pesawat!"
    $pesawat->steering();
}

$a320 = new Airbus();
$b737 = new Boeing();

cekKemudiPesawat($a320); // Output: Jenis setir = Sidestick
cekKemudiPesawat($b737); // Output: Jenis setir = Yoke