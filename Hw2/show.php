<?php 
include 'db.php';
$result=$conn->query('select * from emp');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Table details</h1>
    <table border="2" style="display:flex; justify-content:center; border-collapse:collapse; background-color: black ; color: white;" >
        <tr>
            <td style="padding: 20px";>Name</td>
            <td style="padding: 20px";>Email</td>
            <td style="padding: 20px";>Adress</td>
        </tr>
         <?php while($row=$result->fetch_assoc()){?>
        <tr>
            <td style="padding: 20px";><?php echo $row['name']?></td>
            <td style="padding: 20px";><?php echo $row['email']?></td>
            <td style="padding: 20px";><?php echo $row['adress']?></td>
        </tr>
        <?php } ?>

    </table>
</body>
</html>