<?php

require_once "Employee.php";

class ITEmployee extends Employee {

    public $programmingLanguage;

    public function showSkill() {

        echo "Programming Language: " . $this->programmingLanguage;

    }

}

?>