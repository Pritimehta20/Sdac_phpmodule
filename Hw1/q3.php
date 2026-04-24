
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>
        <label>Phone number:</label><br>
        <input type="tel" name="tell"><br><br>
        <label>Car Brand</label><br><br>
        <select name="carbrand">
            <option>Toyota</option>
             <option>Ford</option>
              <option>Tesla</option>
        </select><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD']==="POST"){
    $name=$_POST["name"];
    $phone=$_POST["tell"];
    $carbrand=$_POST["carbrand"];

    echo "Hello my name is $name and my number is $phone and i have selected $carbrand";
}
?>
