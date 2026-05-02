<?php 

class Manager{
    var string $name;
    var string $title;

    public function __construct(string $name = "", string $title = "Manager")
    {
        $this->name = $name;
        $this->title = $title;
    }

    function sayHello(string $name): void{
        echo "Hello $name, my name is Manager $this->name" . PHP_EOL;
    }
}

class VicePresident extends Manager{ 

    //Constructor Overriding
    //Tidak wajib, tapi direkomendasikan
    public function __construct(string $name = "") {
        parent::__construct($name, "VP");
    }

    #[Override]
    function sayHello(string $name) : void {
        echo "Hello $name, my name is VP $this->name" . PHP_EOL;
    }
}