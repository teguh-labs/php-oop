<?php

require_once "data/Programmer.php";

$company = new Company();

$company->programmer = new Programmer("Teguh");
var_dump($company);

$company->programmer = new Frontend("Teguh");
var_dump($company);

$company->programmer = new Backend("Teguh");
var_dump($company);

sayHello(new Programmer("Teguh"));
sayHello(new Frontend("Teguh"));
sayHello(new Backend("Teguh"));