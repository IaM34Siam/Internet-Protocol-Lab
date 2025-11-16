<!DOCTYPE html>
<html>
<head>
    <title>Magazine</title>
</head>
<body>
    <h2>Basic Form</h2>

    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Age: <input type="number" name="age" required><br><br>
        <input type="submit" value="Submit !!">
    </form>

    <?php
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];   
        $age = $_POST["age"];
        function display($name,$age)
        {
            return "My name is $name and my age is $age.";
        }    

        $output= display ($name,$age);
        //echo "My name is $name and age is $age"; 
        echo $output;
    }
    ?>
</body>
</html>




