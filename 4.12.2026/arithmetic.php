<?php
//Arithmetic operators in PHP
// +, - , /, *, %

$accountNumber = 1234567;
$balance = 10500; 

echo "Account Number is ".$accountNumber;
echo "<br>";// New line
echo "Balance: ".$balance;
echo "<br>";// New line

function deposit($amount){
	//Body of function
	global $accountNumber, $balance;
	$balance = $balance + $amount;//10500+500
	echo "Deposited ".$amount." into account number ".$accountNumber."<br/>New balance ".$balance;
}

function withdraw($amount){
	global $accountNumber, $balance;
	if($balance >= $amount){
		//Yes
		$balance = $balance - $amount;
		echo "Withrawn ".$amount." from ".$accountNumber."<br/> New balance ".$balance;
	}else{
		//No
		echo "Want to withdraw ".$amount."<br/>";
		echo "Insuficient funds in ".$accountNumber."<br/>Current balance ".$balance;
	}
	
}

//Calling function
//deposit(500);
withdraw(600);
?>