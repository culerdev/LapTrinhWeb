<?php

class Employee {

    public $name;
    public $age;

    // Constructor
    public function __construct($name, $age) {

        $this->name = $name;
        $this->age = $age;

    }

    // Phương thức giới thiệu
    public function introduce() {

        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";

    }

}

?>