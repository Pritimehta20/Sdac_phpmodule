<?php

$servername="localhost";
$username="root";
$password="";
$dbname= "SPhp";

$conn=new mysqli($servername,$username,$password,$dbname);
if(!$conn){
    echo "db connection failed";
}
else{
    echo "connection done";
}

?>