<?php 
$car1='   is a single  QUOTE  ';
$car2="is a double qoute";
echo"$car1<br>";
echo"$car2<br>";

echo"<br>";
$car="bmww";
$price="234567890";
$result=$car." is price ".$price; //concate with dot and for string "" in btn;
echo("$result");

echo("<br>");

$substringg=strpos($car1,"single");  //tells you the position in which it is found.
echo"$substringg<br>";

$stringreplace=str_replace("single","double",$car1);  //str_replace(kisko replace karna hai,kis se karna hai,konse string ya var pe)
echo("$stringreplace<br>");

$stringlength=strlen($car1);
echo("$stringlength<br>");

$stringtolower=strtolower($car1);
echo("$stringtolower<br>");

$stringtoupper=strtoupper($car1);
echo("$stringtoupper<br>");

$stringtrimm=trim($car1);
echo("$stringtrimm <br>");

$stringsubstring=substr($car,0,2);  //start from 0 index and take only 2 characters not till index 2..
echo("$stringsubstring<br>");   //substr(which var,start from which index,how many charcters);

?>
