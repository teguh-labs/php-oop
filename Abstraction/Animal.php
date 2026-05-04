<?php

abstract class Animal{
    public string $name;

    public abstract function run();
    public abstract function eat();
}

class Cat extends Animal{
    #[Override]
    public function run()
    {
        echo "The cat $this->name is running". PHP_EOL;
    }

    #[Override]
    public function eat()
    {
        echo "Cat $this->name eating Fish" . PHP_EOL;
    }
}

class Dog extends Animal{
    #[Override]
    public function run()
    {
        echo "The dog $this->name is running fast".PHP_EOL;
    }

    #[Override]
    public function eat()
    {
        echo "Dog $this->name is eating Bone".PHP_EOL;
    }
}