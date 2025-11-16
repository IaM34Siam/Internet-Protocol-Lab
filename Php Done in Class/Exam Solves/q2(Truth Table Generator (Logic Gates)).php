<!DOCTYPE html>
<html>
<head><title>Truth Table Generator</title></head>
<body>
<h3>Logic Gates (AND, OR, NOR, NAND)</h3>
<form method="post">
    Value 1: <input type="number" name="a" min="0" max="1">
    Value 2: <input type="number" name="b" min="0" max="1">
    <input type="submit" name="submit" value="Show Result">
</form>

<?php
if(isset($_POST['submit'])){
    $a = $_POST['a'];
    $b = $_POST['b'];
    echo "AND: " . ($a && $b) . "<br>";
    echo "OR: " . ($a || $b) . "<br>";
    echo "NOR: " . (!($a || $b)) . "<br>";
    echo "NAND: " . (!($a && $b));
}
?>
</body>
</html>
