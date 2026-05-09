<?php
namespace Interfaces\Kendaraan;

//Interface bisa mewarisi interface lain
//1 Interface dapat extends lebih dari 1 Interface

interface Kendaraan
{
    public function gas();
    public function rem();
}

interface Contoh{
    public function contohAja();
}

interface Mobil extends Kendaraan, Contoh
{
    //otomatis punya gas(); dan rem(); dan contohAja();
    public function parkingBrake();
}

interface Motor extends Kendaraan
{
    //otomatis punya gas(); dan rem();
    public function operGigi();
}
