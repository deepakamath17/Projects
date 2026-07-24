<?php
include('db.php');

// Add department
if (isset($_POST['add'])) {
    $deptname = $_POST['deptname'];
    $insert = "INSERT INTO department (deptname) VALUES ('$deptname')";
    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('Department added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add department');</script>";
    }
}

// Delete department
if (isset($_POST['delete'])) {
    $deptid = $_POST['delete'];
    $delete = "DELETE FROM department WHERE deptid = '$deptid'";
    if (mysqli_query($conn, $delete)) {
        echo "<script>alert('Department deleted successfully');</script>";
    } else {
        echo "<script>alert('Failed to delete department');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Departments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_styles.css">
    <style>
        .form-container {
            background: #fff;
            max-width: 420px;
            margin: 20px auto;
            padding: 20px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .form-container label {
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .form-container input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #bdc3c7;
            border-radius: 6px;
        }

        .form-container .btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .form-container .btn:hover {
            background: #2980b9;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            padding: 5px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 70%;
        }

        .delete-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Departments</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

  <h2 class="reghead">Department Management</h2>

  <div class="form-container">
    <form method="POST" action="">
        <label>Enter Department Name:</label>
        <input type="text" name="deptname" required>
        <input type="submit" name="add" value="Add Department" class="btn">
    </form>
  </div>

  <table>
      <tr>
          <th>Department ID</th>
          <th>Department Name</th>
          <th>Action</th>
      </tr>

      <?php
      $query = "SELECT * FROM department";
      $result = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$row['deptid']}</td>
                  <td>{$row['deptname']}</td>
                  <td>
                      <form method='POST' style='display:inline;'>
                          <button class='delete-btn' name='delete' value='{$row['deptid']}'>Delete</button>
                      </form>
                  </td>
                </tr>";
      }
      ?>
  </table>
</div>

</body>
</html>