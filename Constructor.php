<?php

require_once "data/Person.php";

$person = new Person("Teguh Prayoga", "Plaju");

$person->info();
echo Person::STATUS . PHP_EOL;

echo "My name is $person->name" . PHP_EOL;
echo "I live in $person->address" . PHP_EOL;
echo "I'm $person->country citizen" . PHP_EOL;