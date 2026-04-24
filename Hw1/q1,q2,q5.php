<!-- q1 -->
<?php 
$carmodel=["car1"=>"model1","car2"=>"model2","car3"=>"model3","car4"=>"model4"];
foreach($carmodel as $car => $model){
    echo "$car has a $model <br>";
}
?>

<!-- q2 -->
 <?php
function periMeterr($x,$y){
    return $x + $y;
}
echo "perimeter is;" . periMeterr(2,3);
?>

<!-- q5 -->

<?php

$car_loop=["toyota","Ford","Tesla","thar"];
for($i=0;$i<sizeof($car_loop);$i++){
    echo "$car_loop[$i]<br>";
}

echo"<br>";

$car_modell=["car1"=>"model1","car2"=>"model2","car3"=>"model3"];
foreach($car_modell as $carr => $modell){
    echo " $carr has a $modell <br>";
}

$emp_dept=["It"=>["emp1","emp2","emp3","emp4"],"Hr"=>["emp5","emp6","emp7"]];
foreach($emp_dept as $dept=>$emps){
    echo("department is $dept <br><br>");
    for($i=0;$i<sizeof($emps);$i++){
        echo "emps are $emps[$i] <br>";
    }
    echo"<br>";
}

array_push($car_loop,"Fortuner","Jaguar");
for($i=0; $i<sizeof($car_loop);$i++){
    echo "$car_loop[$i] <br>";         //  in associative array push and pop not work only in indexed array it wokrs
}
echo("<br>");

$poparray=array_pop($car_loop);
echo("$poparray");

$newcar=["mercedees","tata"];
$mergecar=array_merge($car_loop,$newcar);
for($i=0;$i<sizeof($mergecar);$i++){
    echo"$mergecar[$i]<br>";
}
echo "<br>";


$arrayslice=array_slice($car_loop,1,4);
for($i=0;$i<sizeof($arrayslice);$i++){
    echo"$arrayslice[$i]<br>";
}

echo "<br>";

$arraykeys=array_keys($car_modell);
for($i= 0;$i<sizeof($arraykeys);$i++){
    echo "$arraykeys[$i]<br>";
}
echo "<br>";


?>


