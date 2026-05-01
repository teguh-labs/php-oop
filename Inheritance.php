<?php

require_once "data/Company.php";

$manager1 = new Manager();
$manager1->name = "Teguh";
$manager1->sayHello("Ridho");

$vp = new VicePresident();
$vp->name = "Fitra";
$vp->sayHello("Arief");