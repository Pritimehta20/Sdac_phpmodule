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
        adress:
        <input type="text" name="adress">
        <button type="submit">Submit</button>
    </form>
</body>
</html>
<?php 
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $adress=$_POST['adress'];

    $sqll=$conn->prepare('update emp set adress=? where name=?');
    $sqll->bind_param(('ss'),$adress,$name);
    if($sqll->execute()){
        echo("updated");
    }
    else{
        echo"not updated";
    }
}
?>