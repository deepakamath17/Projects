<?php
include('db.php');

// Dropdown persistence
$selectedDeptId = isset($_POST['deptid']) ? $_POST['deptid'] : '';
$selectedCourseId = isset($_POST['courseid']) ? $_POST['courseid'] : '';
$selectedSem = isset($_POST['sem']) ? $_POST['sem'] : '';
$teachers = [];

// Fetch teachers for selected department
if (!empty($selectedDeptId)) {
    $teacherQuery = "SELECT * FROM faculty WHERE ClassID = '$selectedDeptId'";
    $teacherResult = mysqli_query($conn, $teacherQuery);
    while ($row = mysqli_fetch_assoc($teacherResult)) {
        $teachers[] = $row;
    }
}

// Add subject
if (isset($_POST['add'])) {
    $subjectname = isset($_POST['subjectname']) ? $_POST['subjectname'] : '';
    $subjectcode = isset($_POST['subjectcode']) ? $_POST['subjectcode'] : '';
    $courseid = isset($_POST['courseid']) ? $_POST['courseid'] : '';
    $sem = isset($_POST['sem']) ? $_POST['sem'] : '';
    $facultyid = isset($_POST['facultyid']) ? $_POST['facultyid'] : '';
    $creation_date = date('Y-m-d H:i:s');

    if ($subjectname && $subjectcode && $courseid && $sem && $facultyid) {
        $insert = "INSERT INTO subjects (subjectname, subjectcode, courseid, sem, facultyid, creation_date) 
                   VALUES ('$subjectname', '$subjectcode', '$courseid', '$sem', '$facultyid', '$creation_date')";
        if (mysqli_query($conn, $insert)) {
            echo "<script>alert('✅ Subject added successfully');</script>";
        } else {
            echo "<script>alert('❌ Failed to add subject');</script>";
        }
    } else {
        echo "<script>alert('⚠️ Please fill all fields');</script>";
    }
}

// Delete subject
if (isset($_POST['delete'])) {
    $id = $_POST['delete'];
    $delete = "DELETE FROM subjects WHERE id = '$id'";
    if (mysqli_query($conn, $delete)) {
        echo "<script>alert('🗑️ Subject deleted successfully');</script>";
    } else {
        echo "<script>alert('❌ Failed to delete subject');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_styles.css">
    <style>
    .container {
        width: 95%;
        max-width: 950px;
        margin: 25px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .container h2 { text-align: center; color: #34495e; margin-bottom: 20px; }
    .container label { display: block; margin: 15px 0 6px; font-weight: 500; }
    .container input[type="text"], .container select {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        background: #fafafa;
        transition: 0.3s;
    }
    .container input[type="text"]:focus, .container select:focus {
        border-color: #3498db;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
        outline: none;
    }
    .container .btn {
        width: 100%;
        margin-top: 20px;
        background: #3498db;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }
    .container .btn:hover { background: #2980b9; }
    .delete-btn {
        background: #e74c3c;
        color: #fff;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        transition: background 0.3s ease;
    }
    .delete-btn:hover { background: #c0392b; }
    </style>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Subjects</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

<!-- Add Subject -->
<div class="container">
    <h2>Add New Subject</h2>
    <form method="POST" action="">
        <label>Select Department:</label>
        <select name="deptid" onchange="this.form.submit()" required>
            <option value="">-- Select Department --</option>
            <?php
            $sql = "SELECT * FROM department"; 
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $selected = ($selectedDeptId == $row['deptid']) ? "selected" : "";
                echo "<option value='{$row['deptid']}' $selected>{$row['deptname']}</option>";
            }
            ?>
        </select>

        <?php if (!empty($selectedDeptId)): ?>
            <label>Select Program / Course:</label>
            <select name="courseid" onchange="this.form.submit()" required>
                <option value="">-- Select Program --</option>
                <?php
                $sql = "SELECT * FROM course WHERE deptid = '$selectedDeptId'";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    $selected = ($selectedCourseId == $row['courseid']) ? "selected" : "";
                    echo "<option value='{$row['courseid']}' $selected>{$row['coursename']} (Sem: {$row['sem']})</option>";
                }
                ?>
            </select>

            <label>Semester:</label>
            <input type="text" name="sem" required>

            <label>Subject Name:</label>
            <input type="text" name="subjectname" required>

            <label>Subject Code:</label>
            <input type="text" name="subjectcode" required>

            <label>Select Faculty:</label>
            <select name="facultyid" required>
                <option value="">-- Select Faculty --</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?php echo $teacher['Id']; ?>">
                        <?php echo $teacher['FacultyName']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" name="add" value="Add Subject" class="btn">
        <?php endif; ?>
    </form>
</div>

<!-- View Subjects -->
<div class="container">
    <h2> View Subjects</h2>
    <form method="POST">
        <label>Select Department:</label>
        <select name="deptid" onchange="this.form.submit()" required>
            <option value="">-- Select Department --</option>
            <?php
            $sql = "SELECT * FROM department";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $selected = ($selectedDeptId == $row['deptid']) ? "selected" : "";
                echo "<option value='{$row['deptid']}' $selected>{$row['deptname']}</option>";
            }
            ?>
        </select>

        <?php if (!empty($selectedDeptId)): ?>
        <label>Select Course:</label>
        <select name="courseid" onchange="this.form.submit()" required>
            <option value="">-- Select Course --</option>
            <?php
            $sql = "SELECT * FROM course WHERE deptid = '$selectedDeptId'";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $selected = ($selectedCourseId == $row['courseid']) ? "selected" : "";
                echo "<option value='{$row['courseid']}' $selected>{$row['coursename']}</option>";
            }
            ?>
        </select>
        <?php endif; ?>

        <?php if (!empty($selectedCourseId)): ?>
        <label>Select Semester:</label>
        <select name="sem" onchange="this.form.submit()" required>
            <option value="">-- Select Semester --</option>
            <?php
            $sql = "SELECT DISTINCT sem FROM subjects WHERE courseid = '$selectedCourseId' ORDER BY sem ASC";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                $sel = ($selectedSem == $row['sem']) ? "selected" : "";
                echo "<option value='{$row['sem']}' $sel>Semester {$row['sem']}</option>";
            }
            ?>
        </select>
        <?php endif; ?>
    </form>

    <?php if (!empty($selectedCourseId) && !empty($selectedSem)): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Code</th>
            <th>Semester</th>
            <th>Faculty</th>
            <th>Action</th>
        </tr>
        <?php
        $query = "SELECT s.*, f.FacultyName 
                  FROM subjects s 
                  LEFT JOIN faculty f ON s.facultyid = f.Id
                  WHERE s.courseid = '$selectedCourseId' AND s.sem = '$selectedSem'";
        $result = mysqli_query($conn, $query);
        if(mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['subjectname']}</td>
                        <td>{$row['subjectcode']}</td>
                        <td>{$row['sem']}</td>
                        <td>{$row['FacultyName']}</td>
                        <td>
                            <form method='POST' style='display:inline;'>
                                <button class='delete-btn' name='delete' value='{$row['id']}'>Delete</button>
                            </form>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No subjects found for this semester.</td></tr>";
        }
        ?>
    </table>
    <?php endif; ?>
</div>

</div>

</body>
</html>
