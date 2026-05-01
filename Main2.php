<?php

require_once "data/Mahasiswa.php";

$teguh = new Mahasiswa("Teguh Prayoga", 2511013);
$ridho = new Mahasiswa("M. Ridho Fansyuri", 2511001);
$teguh->ipk = 3.91;
$ridho->ipk = 3.91;

$teguh->appHeader();
$teguh->infoMahasiswa();
Mahasiswa::garis();
$ridho->infoMahasiswa();