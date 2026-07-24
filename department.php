<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #333;
            padding: 10px 20px;
            color: white;
        }

        nav h2 {
            margin: 0;
            display: inline-block;
        }

        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        form button {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        form button[name="block"] {
            background-color: #e74c3c;
            color: white;
        }

        form button[name="unblock"] {
            background-color: #2ecc71;
            color: white;
        }

        form button:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>

<nav>
    <h2>Admin Panel</h2>
    <a href="admindash.php">Dashboard</a>
    <a href="department.php">Deartment</a>
    <a href="logout.php">Logout</a>
</nav>
    <form method="POST" action="" class="regform">
  <h2 class="reghead">Registration Form</h2>
    Enter your name:<input type ="text" name="name" class="inp" required>
    Enter your email:<input type="email" name="mail"  class="inp" required>
    Enter phone no:<input type="text" name="phno"  class="inp" required>
    Enter password:<input type="password" name="pass"  class="inp" required>
    <input type="submit" name="submit" required class="btn">

</form> 

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        
    </tr>
    <?php
    include('db.php');
    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);
    while ($data = mysqli_fetch_assoc($result)) {
        $id = $data['id'];
        echo "<tr>
            <td>{$data['id']}</td>
            <td>{$data['name']}</td>
            
            <td>
                <form method='POST'>
                    <button name='block' value='$id'>Block</button>
                    <button name='unblock' value='$id'>Unblock</button>
                </form>
            </td>
        </tr>";
    }
    ?>
</table>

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
  if($result)
  {
    echo "<script>alert('user registration successfully')</script>";
  }
  else
  {
    echo "<script>alert('user registration failed')</script>";
  }
}
?>
