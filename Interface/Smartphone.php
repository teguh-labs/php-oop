<?php
namespace Interfaces\Smartphone;
use Override;

//Satu Class dapat implementasi lebih dari 1 interface

interface Kamera{
    public function ambilGambar();
    public function rekamVideo();
}

interface Telepon{
    public function teleponNomor($nomor);
}

class Smartphone implements Kamera, Telepon{
    #[Override]
    public function ambilGambar()
    {
        echo "Sedang memfoto";
    }

    #[Override]
    public function rekamVideo()
    {
        echo "Sedang nge-video";
    }

    #[Override]
    public function teleponNomor($nomor)
    {
        echo "Sedang menelpon $nomor";
    }
}