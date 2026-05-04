<?php

namespace Loc;

abstract class Location{
    public string $nama;


}

class City extends Location{ }

class Province extends Location{ }

class Country extends Location { }

