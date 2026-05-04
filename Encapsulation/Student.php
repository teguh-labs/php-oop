<?php

class Student{
    private string $name;
    private int $student_id;
    private float $gpa;

    const PASSKEY = "Admin123";

    public function __construct(string $name, int $student_id) {
        $this->name = $name;
        $this->student_id = $student_id;
    }

    function setGPA(float $gpa, string $pass): void {
        if($pass === self::PASSKEY){
            if($gpa > 0.0 && $gpa <= 4.0){
                $this->gpa = $gpa;
                echo "Succesfully adding new GPA" . PHP_EOL;
            }
            else{
                echo "Failed adding GPA, out of range" . PHP_EOL;
            }
        }
        else{
            echo "Access DENIED!, Yoi are NOT an Admin!" . PHP_EOL;
        }
    }

    function getGPA() {
        return "Your GPA is $this->gpa" . PHP_EOL;
    }
}