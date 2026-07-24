<?php
include('db.php');

$page = isset($_GET['page']) ? $_GET['page'] : 'add';

// ✅ Block Faculty
if (isset($_POST['block'])) {
    $id = $_POST['block'];
    $sql = "UPDATE faculty SET status='blocked' WHERE Id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Faculty blocked successfully'); window.location.href='?page=view&deptid={$_GET['deptid']}';</script>";
    }
}

// ✅ Unblock Faculty
if (isset($_POST['unblock'])) {
    $id = $_POST['unblock'];
    $sql = "UPDATE faculty SET status='active' WHERE Id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Faculty unblocked successfully'); window.location.href='?page=view&deptid={$_GET['deptid']}';</script>";
    }
}

// ✅ Register Faculty
if (isset($_POST['submit'])) {
    // Collect and trim input data
    $name = trim($_POST["name"]);
    $email = trim($_POST["mail"]);
    $phno = trim($_POST["phno"]);
    $address = trim($_POST["add"]);
    $qualification = trim($_POST["quali"]);
    $dob = trim($_POST["dob"]);
    $classid = trim($_POST["clsid"]);

    // Initialize an array to hold error messages
    $errors = [];

    // Validate Name (required)
    if (empty($name)) {
        $errors[] = "Faculty Name is required.";
    }

    // Validate Email (required + format)
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        // Check if email already exists in faculty table
        $email_check_sql = "SELECT * FROM faculty WHERE email_id = '$email'";
        $email_check_res = mysqli_query($conn, $email_check_sql);
        if (mysqli_num_rows($email_check_res) > 0) {
            $errors[] = "Email already registered.";
        }
    }

    // Validate Phone (required + digits only + length)
    if (empty($phno)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phno)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }

    // Validate Address (required)
    if (empty($address)) {
        $errors[] = "Address is required.";
    }

    // Validate Qualification (required)
    if (empty($qualification)) {
        $errors[] = "Qualification is required.";
    }

    // Validate Date of Birth (required + not future date)
    if (empty($dob)) {
        $errors[] = "Date of Birth is required.";
    } elseif (strtotime($dob) > time()) {
        $errors[] = "Date of Birth cannot be a future date.";
    }

    // Validate Department (required)
    if (empty($classid)) {
        $errors[] = "Please select a department.";
    }

    // If there are errors, display them; otherwise insert into DB
    if (!empty($errors)) {
        // Display all errors
        echo "<div style='background:#f8d7da; color:#842029; border:1px solid #f5c2c7; padding: 10px; max-width:600px; margin:20px auto; border-radius:6px;'>";
        echo "<strong>Please fix the following errors:</strong><ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul></div>";
    } else {
        // Insert into faculty table
        $sql = "INSERT INTO faculty(FacultyName,email_id,PhoneNumber,Address,LatestQualification,DateOfBirth,Password,ClassID,status,CreationDate) 
                VALUES ('$name','$email','$phno','$address','$qualification','$dob','$phno','$classid','active',NOW())";

        $result = mysqli_query($conn, $sql);

        // Insert into login table
        $sqllogin = "INSERT INTO login(email,password,usertype) 
                     VALUES ('$email','$phno','faculty')";

        $resultlogin = mysqli_query($conn, $sqllogin);

        if ($result && $resultlogin) {
            echo "<div style='background:#d1e7dd; color:#0f5132; border:1px solid #badbcc; padding: 10px; max-width:600px; margin:20px auto; border-radius:6px;'>";
            echo "Faculty registered successfully.";
            echo "</div>";
            // Optionally, redirect or clear form here
        } else {
            echo "<div style='background:#f8d7da; color:#842029; border:1px solid #f5c2c7; padding: 10px; max-width:600px; margin:20px auto; border-radius:6px;'>";
            echo "Registration failed due to a server error.";
            echo "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Faculty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_styles.css">
    <style>
        .form-box {
            background: #fff; max-width: 600px; margin: 20px auto;
            padding: 25px; border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        .form-box label { font-weight: 600; display: block; margin: 12px 0 6px; }
        .form-box input, .form-box select {
            width: 100%; padding: 10px; margin-bottom: 12px;
            border: 1px solid #ccc; border-radius: 8px;
        }
        .form-box input:focus, .form-box select:focus { border-color: #6a11cb; outline: none; }

        .form-box .btn {
            width: 100%; padding: 12px; margin-top: 10px;
            background: #2575fc; color: white; border: none;
            border-radius: 8px; font-weight: 600; cursor: pointer;
        }
        .form-box .btn:hover { background: #1a5be0; }

        .btn-secondary { background: #27ae60; }
        .btn-secondary:hover { background: #1e8449; }

        .action-btn { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .block { background: #e74c3c; color: white; }
        .unblock { background: #2ecc71; color: white; }
        .block:hover { background: #c0392b; }
        .unblock:hover { background: #1e8449; }
    </style>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Faculty</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

<?php
// ===================
// Add Faculty Page
// ===================
if ($page == 'add') {
?>
    <h2>Register Faculty</h2>
    <div class="form-box">
        <form method="POST">
            <label>Faculty Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="mail" required>

            <label>Phone:</label>
            <input type="text" name="phno" required>

            <label>Address:</label>
            <input type="text" name="add" required>

            <label>Latest Qualification:</label>
            <input type="text" name="quali" required>

            <label>Date of Birth:</label>
            <input type="date" name="dob" required>

            <label>Department:</label>
            <select name="clsid" required>
                <option value="">-- Select Department --</option>
                <?php
                $sql = "SELECT * FROM department";
                $res = mysqli_query($conn,$sql);
                while ($row=mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['deptid']}'>{$row['deptname']}</option>";
                }
                ?>
            </select>

            <input type="submit" name="submit" value="Register Faculty" class="btn">
        </form>

        <form method="GET" style="margin-top:15px;">
            <input type="hidden" name="page" value="view">
            <button type="submit" class="btn btn-secondary">View Faculty</button>
        </form>
    </div>
<?php
}

// ===================
// View Faculty Page
// ===================
if ($page == 'view') {
    $selected_dept = isset($_GET['deptid']) ? $_GET['deptid'] : '';
?>
    <h2>Faculty List</h2>
    <div class="form-box">
        <form method="GET">
            <input type="hidden" name="page" value="view">
            <label>Select Department:</label>
            <select name="deptid" required>
                <option value="">-- Select Department --</option>
                <?php
                $sql = "SELECT * FROM department";
                $res = mysqli_query($conn,$sql);
                while ($row=mysqli_fetch_assoc($res)) {
                    $sel = ($selected_dept==$row['deptid']) ? 'selected':'';
                    echo "<option value='{$row['deptid']}' $sel>{$row['deptname']}</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn">View</button>
        </form>
    </div>
<?php
    if ($selected_dept) {
        $sql = "SELECT * FROM faculty WHERE ClassID='$selected_dept'";
        $res = mysqli_query($conn,$sql);
        if (mysqli_num_rows($res)>0) {
            echo "<table>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Phone</th>
                    <th>Address</th><th>Qualification</th><th>DOB</th>
                    <th>Department</th><th>Creation</th><th>Status</th><th>Actions</th>
                </tr>";
            while ($f=mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>{$f['Id']}</td>
                    <td>{$f['FacultyName']}</td>
                    <td>{$f['email_id']}</td>
                    <td>{$f['PhoneNumber']}</td>
                    <td>{$f['Address']}</td>
                    <td>{$f['LatestQualification']}</td>
                    <td>{$f['DateOfBirth']}</td>
                    <td>{$f['ClassID']}</td>
                    <td>{$f['CreationDate']}</td>
                    <td>{$f['status']}</td>
                    <td>
                        <form method='POST'>
                            <button name='block' value='{$f['Id']}' class='action-btn block'>Block</button>
                            <button name='unblock' value='{$f['Id']}' class='action-btn unblock'>Unblock</button>
                        </form>
                    </td>
                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align:center;color:red;'>No faculty found in this department.</p>";
        }
    }
}
?>

</div>

</body>
</html>