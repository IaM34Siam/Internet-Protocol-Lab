
<?php
include("connection.php");

if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $stid = $_POST['id'];
    $email = $_POST['email'];
    $pass = $_POST['Password'];
    $conpass = $_POST['confirmpass'];
    
    if (empty($username) || empty($stid) || empty($email) || empty($pass) || empty($conpass)) {
        echo '<script>alert("Please fill all the fields!");</script>';
    } 
    else if ($pass != $conpass) {
        echo '<script>alert("Passwords do not match!");</script>';
    } 
    else {
        $check_sql = "SELECT * FROM test WHERE Email='$email'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            echo '<script>alert("Email already exists! Please use another one.");</script>';
        } 
        else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO test (username, id, email, password) 
                    VALUES ('$username', '$stid', '$email', '$hash')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                echo '<script>alert("Registration successful!");</script>';
            } else {
                echo '<script>alert("Error: Could not register user.");</script>';
            } 
        }
    }
}
?>
