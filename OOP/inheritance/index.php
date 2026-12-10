<?php

require_once "itemployee.php";
require_once "manager.php";

// Tạo đối tượng ITEmployee
$it = new ITEmployee("Hao", 20);

$it->programmingLanguage = "PHP";

echo "<h3>IT Employee</h3>";

$it->introduce();

$it->showSkill();

echo "<hr>";

// Tạo đối tượng Manager
$manager = new Manager("Nguyen Van A", 30);

$manager->department = "IT";

echo "<h3>Manager</h3>";

$manager->introduce();

$manager->showDepartment();

?>