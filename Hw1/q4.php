
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="GET">
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>
        <label>Password:</label><br>
        <input type="password" name="pass"><br><br>
        <label>Terms and condition applied</label>
        <input type="checkbox" name="termsandcondition" value="yes"><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD']==="GET"){
    $name=$_GET["name"];
    $terms=isset($_GET["termsandcondition"])? "Applied to Terms and condition" :"Not Applied to Terms and condition";

    echo "Hello my name is $name and i have $terms ";
}
?>
