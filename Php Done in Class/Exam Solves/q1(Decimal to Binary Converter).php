<!DOCTYPE html>
<html>
<head><title>Decimal to Binary Converter</title></head>
<body>
<h3>Decimal / Binary Converter</h3>
<form method="post">
    Enter Number: <input type="number" name="num">
    <input type="submit" name="submit" value="Convert">
</form>

<?php
if(isset($_POST['submit'])){
    $n = $_POST['num'];
    echo "Binary equivalent of $n is: " . decbin($n);
}
?>
</body>
</html>
