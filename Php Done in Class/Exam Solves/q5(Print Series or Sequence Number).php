<!DOCTYPE html>
<html>
<head><title>Print Series Pattern</title></head>
<body>
<h3>Print Series Pattern</h3>

<form method="post">
    Enter a number: 
    <input type="number" name="num" required>
    <input type="submit" name="show" value="Show Series">
</form>

<?php
if(isset($_POST['show'])){
    $n = $_POST['num'];
    echo "<h4>Series:</h4>";

    $sum = 1;    // start value
    $add = 3;    // first difference

    for($i = 1; $i <= $n; $i++){
        echo $sum . " ";
        $sum = $sum + $add;

        // increase the difference properly
        if($i == 1)
            $add += 2;   // jump by +2 after first term
        else
            $add += 1;   // then increase by +1 each time
    }
}
?>
</body>
</html>
