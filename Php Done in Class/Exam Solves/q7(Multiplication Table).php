<!DOCTYPE html>
<html>
<head><title>Multiplication Table</title></head>
<body>
<h3>Multiplication Table</h3>
<form method="post">
    Enter a number: <input type="number" name="num">
    <input type="submit" name="show" value="Show Table">
</form>

<?php
if(isset($_POST['show'])){
    $n = $_POST['num'];
    for($i=1; $i<=10; $i++){
        echo "$n x $i = " . ($n*$i) . "<br>";
    }
}
?>
</body>
</html>
