<!DOCTYPE html>
<html>
<head><title>Matrix Add / Subtract</title></head>
<body>
<h3>2x2 Matrix Addition and Subtraction</h3>

<form method="post">
    <p>Enter Matrix A:</p>
    <input type="number" name="a1"> <input type="number" name="a2"><br>
    <input type="number" name="a3"> <input type="number" name="a4"><br><br>

    <p>Enter Matrix B:</p>
    <input type="number" name="b1"> <input type="number" name="b2"><br>
    <input type="number" name="b3"> <input type="number" name="b4"><br><br>

    <input type="submit" name="add" value="Add">
    <input type="submit" name="sub" value="Subtract">
</form>

<?php
if(isset($_POST['add']) || isset($_POST['sub'])){
    // Get input values
    $a1=$_POST['a1']; $a2=$_POST['a2']; $a3=$_POST['a3']; $a4=$_POST['a4'];
    $b1=$_POST['b1']; $b2=$_POST['b2']; $b3=$_POST['b3']; $b4=$_POST['b4'];

    echo "<h4>Result:</h4>";

    // Perform addition or subtraction
    if(isset($_POST['add'])){
        echo ($a1+$b1) . "  " . ($a2+$b2) . "<br>";
        echo ($a3+$b3) . "  " . ($a4+$b4);
    } else {
        echo ($a1-$b1) . "  " . ($a2-$b2) . "<br>";
        echo ($a3-$b3) . "  " . ($a4-$b4);
    }
}
?>
</body>
</html>
