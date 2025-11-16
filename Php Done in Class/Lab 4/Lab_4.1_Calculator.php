<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
</head>
<body>
    <h2>Uits er Shosta Calculator</h2>

    <form method="get">
        Input 1: <input type="number" name="num1" required><br><br>
        Input 2: <input type="number" name="num2" required><br><br>

        <input type="submit" name="operation" value="Add">
        <input type="submit" name="operation" value="Sub">
        <input type="submit" name="operation" value="Mul">
        <input type="submit" name="operation" value="Div">
    </form>

    <?php
    if (isset($_GET['num1']) && isset($_GET['num2']) && isset($_GET['operation'])) {
        $num1 = $_GET['num1'];
        $num2 = $_GET['num2'];
        $operation = $_GET['operation'];

        if ($operation == "Add") {
            $result = $num1 + $num2;
        } elseif ($operation == "Sub") {
            $result = $num1 - $num2;
        } elseif ($operation == "Mul") {
            $result = $num1 * $num2;
        } elseif ($operation == "Div") {
            if ($num2 == 0) {
                $result = "Cannot divide by zero!";
            } else {
                $result = $num1 / $num2;
            }
        }

        echo "<h3>Result: $result</h3>";
    }
    ?>
</body>
</html>
