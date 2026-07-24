<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="regform.css">
</head>
<body>
    <form method="POST" action="" class="regform">
  <h2 class="reghead">Registration Form</h2>
    Enter your name:<input type ="text" name="name" class="inp" required>
    Enter your email:<input type="email" name="mail"  class="inp" required>
    Enter phone no:<input type="text" name="phno"  class="inp" required>
    Enter password:<input type="password" name="pass"  class="inp" required>
    <input type="submit" name="submit" required class="btn">

</form> 
</body>
</html>
<?php
include('db.php');
if (isset($_POST['submit']))
{
  $name=$_POST["name"];
  $email=$_POST["mail"];
  $phno=$_POST["phno"];
  $password=$_POST["pass"]; 
  $sql="INSERT INTO `users`( `name`, `email`, `password`, `phno`) VALUES ('$name','$email','$password','$phno')";
  $result=mysqli_query($conn,$sql);
  $sqllogin="INSERT INTO `login`( `email`, `password`, `usertype`) VALUES ('$email','$password','user')";
  $resultlogin=mysqli_query($conn,$sqllogin);
  if($result && $resultlogin)
  {
    echo "<script>alert('user registration successfully')</script>";
  }
  else
  {
    echo "<script>alert('user registration failed')</script>";
  }
}
?>
