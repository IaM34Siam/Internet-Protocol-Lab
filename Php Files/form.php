<!DOCTYPE html>
<html>
<head>
  <title>Registration Form</title>
</head>
<body>

<h2>Sign Up</h2>
<form action="hashreg.php" method="POST">
  <label>Username:</label>
  <input type="text" name="username"><br><br>

  <label>Student ID:</label>
  <input type="text" name="id"><br><br>

  <label>Email:</label>
  <input type="email" name="email"><br><br>

  <label>Password:</label>
  <input type="password" name="Password"><br><br>

  <label>Confirm Password:</label>
  <input type="password" name="confirmpass"><br><br>

  <input type="submit" name="signup" value="Register">
</form>

</body>
</html>
