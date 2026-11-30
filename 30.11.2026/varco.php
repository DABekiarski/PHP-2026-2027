<?php

//Променливи 
//VALID - започват с A-Z, а-z, _
//NOT VALID - започват с цифра 0-9 и др.

$name_of_employee = "Alex Martin";
$age_of_employee = 25;
$salary = 2500.55;

//Константи
const MAX_WORKING_HOURS = 40;
define("MAX_HOURS","35");

echo "Name of employee: ".$name_of_employee;
echo "<br>"; //New line
echo "Age of employee: ".$age_of_employee;
echo "<br>"; //New line
echo "Salary: ".$salary;
echo "<br>"; //New line
echo "Working hours: ".MAX_WORKING_HOURS;
?>