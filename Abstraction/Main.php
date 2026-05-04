<?php

require_once "Location.php";
use Loc\{Location, City, Province, Country};

// $location = new Location(); ERROR
// Cannot instantiate abstract class Loc\Location.

$kota = new City();
$provinsi = new Province();
$negara = new Country();