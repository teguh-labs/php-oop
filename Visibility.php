<?php

require_once "data/Product.php";

$eskrim = new Product("Vienetta", 100000);
echo "Nama = {$eskrim->getName()}" . PHP_EOL;
echo "Harga = {$eskrim->getPrice()}" . PHP_EOL;

$apelDummy = new ProductDummy("Apel Washington", 50000);
$apelDummy->getInfo();