<!DOCTYPE html>
<html>
<head><title>Solve Equation</title></head>
<body>
<h3>Solve Equation</h3>
<form method="post">
    x: <input type="number" name="x">
    a: <input type="number" name="a">
    b: <input type="number" name="b">
    <input type="submit" name="linear" value="Linear Function">
    <input type="submit" name="quad" value="Quadratic Function">
</form>

<?php
$m = 3; $c = 5;

if(isset($_POST['linear'])){
    echo "Derivative of mx + c = m = $m";
}
if(isset($_POST['quad'])){
    $a = $_POST['a'];
    $b = $_POST['b'];
    echo "Derivative of ax² + bx + c = 2ax + b = " . (2*$a) . "x + " . $b;
}
?>
</body>
</html>
