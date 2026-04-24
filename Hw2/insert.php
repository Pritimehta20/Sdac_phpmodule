<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        Name:
        <input type="text" name="name" >
        Email:
        <input type="email" name="email">
        adress:
        <input type="text" name="adress">
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php 
if($_SERVER['REQUEST_METHOD']=== "POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $adress=$_POST['adress'];
}
$sqll=$conn->prepare('insert into emp values (?,?,?)');
$sqll->bind_param("sss",$name,$email,$adress);
if($sqll->execute()){
    echo("inserted");
}
else{
    echo "not inserted" .$sqll->error;
}

?>