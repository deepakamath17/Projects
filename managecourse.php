<?php
include('db.php');

$page = isset($_GET['page']) ? $_GET['page'] : 'add';

// ✅ Add Course
if (isset($_POST['add'])) {
    $coursename = $_POST['coursename'];
    $sem = $_POST['sem'];
    $deptid = $_POST['deptid'];
    $creation_date = date('Y-m-d H:i:s');

    $insert = "INSERT INTO course (deptid, coursename, sem, creation_date) 
               VALUES ('$deptid', '$coursename', '$sem', '$creation_date')";
    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('program added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add program');</script>";
    }
}

// ✅ Delete Course
if (isset($_POST['delete'])) {
    $courseid = $_POST['delete'];
    $delete = "DELETE FROM course WHERE courseid = '$courseid'";
    if (mysqli_query($conn, $delete)) {
        echo "<script>alert('program deleted successfully');</script>";
    } else {
        echo "<script>alert('Failed to delete program');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Programs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_styles.css">
    <style>
        .form-box {
            background: #ffffff;
            max-width: 480px;
            margin: 20px auto;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        .form-box label {
            display: block;
            margin: 12px 0 6px;
            font-weight: 600;
            color: #34495e;
        }

        .form-box input[type="text"], .form-box select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .form-box input[type="text"]:focus, .form-box select:focus {
            border-color: #6a11cb;
            outline: none;
        }

        .form-box .btn {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #2575fc;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .form-box .btn:hover { background: #1a5be0; }

        .btn-secondary {
            background: #27ae60;
        }
        .btn-secondary:hover {
            background: #1e8449;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .delete-btn:hover { background-color: #c0392b; }

        .back-link {
            display: inline-block;
            margin: 15px 0;
            color: #2575fc;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Programs</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

<?php
// =========================
// Add Course Page
// =========================
if ($page == 'add') {
?>
    <h2>Add New Program</h2>
    <div class="form-box">
        <form method="POST" action="">
            <label>Select Department:</label>
            <select name="deptid" required>
                <option value="">-- Select Department --</option>
                <?php
                $sql = "SELECT * FROM department"; 
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='{$row['deptid']}'>{$row['deptname']} ({$row['deptid']})</option>";
                }
                ?>
            </select>

            <label>Program Name:</label>
            <input type="text" name="coursename" required>

            <label>No of Semesters:</label>
            <input type="text" name="sem" required>

            <input type="submit" name="add" value="Add Program" class="btn">
        </form>

        <form method="GET" action="" style="margin-top:15px;">
            <input type="hidden" name="page" value="view">
            <button type="submit" class="btn btn-secondary">View Programs</button>
        </form>
    </div>
<?php
}

// =========================
// View Courses Page
// =========================
if ($page == 'view') {
    $selected_dept = isset($_GET['deptid']) ? $_GET['deptid'] : '';
?>
    <h2>View Programs</h2>
    <div class="form-box">
        <form method="GET" action="">
            <input type="hidden" name="page" value="view">
            <label>Select Department:</label>
            <select name="deptid" required>
                <option value="">-- Select Department --</option>
                <?php
                $sql = "SELECT * FROM department"; 
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    $sel = ($selected_dept == $row['deptid']) ? 'selected' : '';
                    echo "<option value='{$row['deptid']}' $sel>{$row['deptname']} ({$row['deptid']})</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn">View</button>
        </form>
    </div>

    <?php
    if ($selected_dept) {
        $query = "SELECT course.*, department.deptname 
                  FROM course 
                  JOIN department ON course.deptid = department.deptid
                  WHERE course.deptid = '$selected_dept'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Department</th>
                        <th>Semesters</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['courseid']}</td>
                        <td>{$row['coursename']}</td>
                        <td>{$row['deptname']}</td>
                        <td>{$row['sem']}</td>
                        <td>{$row['creation_date']}</td>
                        <td>
                            <form method='POST' style='display:inline;'>
                                <button class='delete-btn' name='delete' value='{$row['courseid']}'>Delete</button>
                            </form>
                        </td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align:center; color:red;'>No courses found for this department.</p>";
        }
    }
}
?>

</div>

</body>
</html>