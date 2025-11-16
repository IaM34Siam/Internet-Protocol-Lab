
<!DOCTYPE html>
<html>
<head>
    <title>Multiplication Table</title>
</head>
<body>
    <h1> Multiplication Table</h1>

     <?php
    if ($_GET) {
        $num = $_GET['num'];
        echo "<h3>Multiplication Table of $num</h3>";
        for ($i = 1; $i <= 10; $i++) {
            echo "$num x $i = " . ($num * $i) . "<br>";
        }
    }
    ?>

    <form method="get">
        Enter a number: <input type="number" name="num" required>
        <input type="submit" value="Submit">
    </form>

</body>
</html>