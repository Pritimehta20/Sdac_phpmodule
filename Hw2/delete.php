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
        <button type="submit">Delete</button>
    </form>
</body>
</html>

<?php

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
}

$sqll=$conn->prepare('delete from emp where name=?');
$sqll->bind_param('s',$name);
if( $sqll->execute() ){
    echo "deleted";
}
else{
    echo "not deleted";
}
?>
