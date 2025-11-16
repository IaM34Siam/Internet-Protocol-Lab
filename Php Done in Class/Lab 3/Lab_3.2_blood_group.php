
<form method="post">
  First Name: <input type="text" name="fname"><br><br>
  Last Name: <input type="text" name="lname"><br><br>
  Mobile: <input type="text" name="mobile"><br><br>
  Blood Group: 
  <select name="blood">
    <option value="A+">A+</option>
    <option value="A-">A-</option>
    <option value="B+">B+</option>
    <option value="B-">B-</option>
    <option value="AB+">AB+</option>
    <option value="AB-">AB-</option>
    <option value="O+">O+</option>
    <option value="O-">O-</option>
  </select><br><br>
  <input type="submit" value="Submit">
</form>

<?php
if($_POST){
  echo "First Name: ".$_POST['fname']."<br>";
  echo "Mobile: ".$_POST['mobile']."<br>";
  echo "Blood Group: ".$_POST['blood'];
}
?>
