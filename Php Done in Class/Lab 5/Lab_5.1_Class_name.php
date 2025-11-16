<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Form</title>
</head>
<body>
    <h3>Simple Addition Form</h3>

    <form method="get">
        Input 1: <input type="text" name="num1" id="num1" required><br><br>
        Input 2: <input type="text" name="num2" id="num2" required><br><br>
        <input type="submit" value="Submit !!">
    </form>

    <?php
    // Define a simple class
    class Calculator {
        public $a;
        public $b;

        function __construct($a, $b) {
            $this->a = $a;
            $this->b = $b;
        }

        function sum() {
            return $this->a + $this->b;
        }
    }

    // When the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['num1']) && isset($_GET['num2'])) {
        $num1 = $_GET['num1'];
        $num2 = $_GET['num2'];

        $calc = new Calculator($num1, $num2);
        $output = $calc->sum();

        echo "<h4>Output: $output</h4>";
    }
    ?>
</body>
</html>
