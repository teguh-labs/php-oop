<?php

require_once "Student.php";

$teguh = new Student("Teguh Prayoga", 2511013);

$teguh->setGPA(3.91, "Admin123");
echo $teguh->getGPA();