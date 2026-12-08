<?php
//VALID - starts with A-Z, a-z, _
//NOT VALID - starts with 0-9,# and etc.

$company_name = "Apex";
$legal_form = "Ltd.";
$UIC = 1234567;
$manager = "Sam Davidson";
$adress = "NY, USA";
$mail = "mail@apex.com";
$capital = 50000;

echo "<h1>Apex Dossier</h1>";
echo "<br>";//New line
echo "Company name: ".$company_name;
echo "<br>";//New line
echo "Legal form: ".$legal_form;
echo "<br>";//New line
echo "UIC: ".$UIC;
echo "<br>";//New line
echo "Manager: ".$manager;
echo "<br>";//New line
echo "Company's address: ".$adress;
echo "<br>";//New line
echo "E-mail: ".$mail;
echo "<br>";//New line
echo "Funds: ".$capital;
?>