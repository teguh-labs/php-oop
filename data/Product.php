<?php


class Product{
    protected string $name;
    protected int $price;

    public function __construct(string $name, int $price){
        $this->name = $name;
        $this->price = $price;
    }

    public function getName(): string{
        return $this->name;
    }

    function getPrice(): int {
        return $this->price;
    }
}

class ProductDummy extends Product{
    public function getInfo(): void{
        echo "Nama Produk = {$this->name}" . PHP_EOL;
        echo "Harga Produk = {$this->price}" . PHP_EOL;
    }
}