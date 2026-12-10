<?php

abstract class Employee {

    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function introduce() {
        echo "Tên nhân viên: " . $this->name;
    }

    abstract public function work();
}

class Manager extends Employee {

    public function work() {
        echo "Đang quản lý nhân viên";
    }
}

class Developer extends Employee {

    public function work() {
        echo "Đang lập trình phần mềm";
    }
}

$manager = new Manager("Hao");
$developer = new Developer("Nam");

$manager->introduce();
$manager->work();

echo "<br>";

$developer->introduce();
$developer->work();

?>