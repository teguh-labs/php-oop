<?php

class Person{
    var string $name;
    var ?string $address = null;
    var string $country = "Indonesia";

    const APP_VERSION = 1.0;
    const STATUS = "Active Student";

    function __construct(string $name, ?string $address){
        $this->name = $name;
        $this->address = $address;
    }

    function sayHello(?string $name){
        if(is_null($name)){
            echo "Hi! my name is $this->name";
        } else{
            echo "Hello $name, my name is $this->name";
        }
    }

    function info(){
        echo "=============================" . PHP_EOL;
        echo "Versi Aplikasi = " . self::APP_VERSION . PHP_EOL;
        echo "=============================" . PHP_EOL;
    }

    function __destruct()
    {
        echo "Object person $this->name is destroyed" . PHP_EOL;
    }
}