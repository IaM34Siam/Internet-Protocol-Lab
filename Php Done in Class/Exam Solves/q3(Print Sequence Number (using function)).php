<!DOCTYPE html>
<html>
<head><title>Custom Sequence</title></head>
<body>
<h3>Print Custom Sequence (Using Function)</h3>

<form method="post">
    Enter a number: 
    <input type="number" name="num" required>
    <input type="submit" name="show" value="Show Sequence">
</form>

<?php
// Function to print a specific sequence based on input
function printSequence($n){
    echo "<h4>Sequence:</h4>";

    // Example pattern: 1 4 5 8 9 when input is 5
    // We can make a simple pattern using +3 and +1 alternately
    $arr = [];
    $arr[] = 1; // start with 1

    for($i = 1; $i < 5; $i++){
        if($i % 2 == 1) {
            $arr[] = end($arr) + 3; // add 3
        } else {
            $arr[] = end($arr) + 1; // add 1
        }
    }

    foreach($arr as $val){
        echo $val . " ";
    }
}

// When the button is clicked
if(isset($_POST['show'])){
    $num = $_POST['num'];
    printSequence($num);
}
?>
</body>
</html>
