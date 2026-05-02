<?php

class Programmer
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}

class Frontend extends Programmer {}

class Backend extends Programmer {}

class Company
{
    public Programmer $programmer;
}

function sayHello(Programmer $programmer)
{
    if ($programmer instanceof Frontend) {
        echo "Hello Frontend Programmer $programmer->name" . PHP_EOL;
    } else if ($programmer instanceof Backend) {
        echo "Hello Backend Programmer $programmer->name" . PHP_EOL;
    } else if ($programmer instanceof Programmer) {
        echo "Hello Programmer $programmer->name" . PHP_EOL;
    }
}
