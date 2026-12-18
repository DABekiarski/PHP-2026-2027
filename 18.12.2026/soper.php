<?php
$x = 43;
$y = 12;

function addXY(){
	global $x, $y;//Accessing x and y
	echo $x += $y;//x = x + y
	echo "<br>";// New line
}

function extXY(){
	global $x, $y;//Accessing x and y
	echo $x -= $y;//x = x - y
	echo "<br>";// New line
}

function mulXY(){
	global $x, $y;//Accessing x and y
	echo $x *= $y;//x = x * y
	echo "<br>";// New line
}

function divXY(){
	global $x, $y;//Accessing x and y
	echo $x /= $y;//x = x / y
	echo "<br>";// New line
}

//Calling the functions
addXY();
extXY();
mulXY();
divXY();

?>