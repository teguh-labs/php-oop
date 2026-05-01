<?php 

class Manager{
    var string $name;

    function sayHello(string $name): void{
        echo "Hello $name, my name is Manager $this->name" . PHP_EOL;
    }
}

class VicePresident extends Manager{ 
    #[Override]
    function sayHello(string $name) : void {
        echo "Hello $name, my name is VP $this->name" . PHP_EOL;
    }
}