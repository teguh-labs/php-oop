<?php

class Shape{
    public function getCorner(): int{
        return 0;
    }
}

class Rectangle extends Shape{
    #[Override]
    public function getCorner(): int{
        return 4;
    }

    public function getParentCorner(){
        return parent::getCorner();
    }
}