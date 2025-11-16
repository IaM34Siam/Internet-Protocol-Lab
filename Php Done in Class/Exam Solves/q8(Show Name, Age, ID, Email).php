<!DOCTYPE html>
<html>
<head><title>Show User Info</title></head>
<body>
<h3>Show Name, Age, ID, Email</h3>
<form method="post">
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age"><br>
    ID: <input type="text" name="id"><br>
    Email: <input type="email" name="email"><br>
    <input type="submit" name="show" value="Submit">
</form>

<?php
if(isset($_POST['show'])){
    echo "<h4>Output:</h4>";
    echo "Name: ".$_POST['name']."<br>";
    echo "Age: ".$_POST['age']."<br>";
    echo "ID: ".$_POST['id']."<br>";
    echo "Email: ".$_POST['email']."<br>";
}
?>
</body>
</html>
