<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Sequence Number</title>
</head>
<body>
    <h1> Print Sequence Number </h1>

   <?php
function sequence($n){
    $num = 1;
    for($i=1;$i<=$n;$i++){
        echo $num." ";
        $num += ($i%2==1)?3:1; 
    }
}

if(isset($_GET['n'])){   
    sequence($_GET['n']);
}
?>
    
    <form method="get">
         Enter a number: <input type="number" name="n" required>
         <input type="submit" value="Submit">
    </form>
</body>
</html>
