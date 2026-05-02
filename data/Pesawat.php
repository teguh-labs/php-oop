<?php

class Pesawat{
    public function kendali(): string {
        return "Pesawat dikendalikan secara umum". PHP_EOL;
    }
}

class Boeing extends Pesawat{
    #[Override]
    public function kendali(): string {
        return "Boeing disetir oleh Yoke". PHP_EOL;
    }
}

class Airbus extends Pesawat{
    #[Override]
    function kendali(): string {
        return "Airbus disetir oleh Sidestick". PHP_EOL;
    }
}

class KapalSelam{
    function kendali(): string{
        return "Kapal selam gataudeh dikendalikan oleh apa";
    }
}

function infoSetir(Pesawat $pesawat) {
    echo $pesawat->kendali();
}

$b737_800 = new Boeing();
$a320_neo = new Airbus();
$kapalSelam = new KapalSelam;

infoSetir($b737_800);
infoSetir($a320_neo);
// infoSetir($kapalSelam); ERROR