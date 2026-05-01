<?php

require_once "Namespace/Conflict.php";
require_once "Namespace/Helper.php";

use Data\One\{
    Conflict as Conflict1,
    Sample as Samp,
    Dummy as Dump
};

use Data\Two\Conflict as Conflict2;
use function Helper\helpMe as help;
use const Helper\APPLICATION as APP;