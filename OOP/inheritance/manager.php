<?php

require_once "Employee.php";

class Manager extends Employee {

    public $department;

    public function showDepartment() {

        echo "Department: " . $this->department;

    }

}

?>