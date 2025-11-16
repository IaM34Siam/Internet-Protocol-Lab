<!DOCTYPE html>
<html>
<head><title>Truth Table Generator</title></head>
<body>
<h3>Logic Gates (AND, OR, NOR, NAND)</h3>

<form method="post">
    Value 1: <input type="number" name="a" min="0" max="1" required>
    Value 2: <input type="number" name="b" min="0" max="1" required>
    <input type="submit" name="submit" value="Show Results">
</form>

<?php
if(isset($_POST['submit'])){
    $a = $_POST['a'];
    $b = $_POST['b'];

    // Convert boolean results to 0/1 format manually
    $and  = ($a && $b) ? 1 : 0;
    $or   = ($a || $b) ? 1 : 0;
    $nor  = (!($a || $b)) ? 1 : 0;
    $nand = (!($a && $b)) ? 1 : 0;

    echo "<h4>Results for inputs ($a , $b):</h4>";
    echo "AND  = $and <br>";
    echo "OR   = $or <br>";
    echo "NOR  = $nor <br>";
    echo "NAND = $nand <br>";
}
?>
</body>
</html>
