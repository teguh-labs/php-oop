<?php

require_once "Animal.php";

$cat1 = new Cat();
$cat1->name = "Persian Cat";

$cat1->run();
$cat1->eat();

$dog1 = new Dog();
$dog1->name = "Doggy";

$dog1->run();
$dog1->eat();