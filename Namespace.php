<?php

require_once "Namespace/Conflict.php";
require_once "Namespace/Helper.php";

use Data\One\Conflict as Conflict1;
use Data\Two\Conflict as Conflict2;

use const Helper\APPLICATION as APP;
use function Helper\helpMe as help;

$conf1 = new Conflict1();
$conf1->sayHello();

$conf2 = new Conflict2();
$conf2->sayHello();

echo APP;
help();