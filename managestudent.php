<?php 
include('db.php');  

// --- Handle Block/Unblock ---
if (isset($_POST['block'])) {
    $id = $_POST['block'];
    mysqli_query($conn, "UPDATE `student` SET `Status`='blocked' WHERE StudentId='$id'");
    echo "<script>window.location.href='managestudent.php';</script>";
}

if (isset($_POST['unblock'])) {
    $id = $_POST['unblock'];
    mysqli_query($conn, "UPDATE `student` SET `Status`='active' WHERE StudentId='$id'");
    echo "<script>window.location.href='managestudent.php';</script>";
}

// --- Handle Add Student ---
if (isset($_POST['submit'])) {
    $name    = $_POST["name"];
    $roll    = $_POST["roll"];
    $email   = $_POST["email"];
    $gen     = $_POST["gen"];
    $dob     = $_POST["dob"];
    $classid = $_POST["clsid"];
    $sem     = $_POST["sem"];

    $sql = "INSERT INTO `student`
            (`StudentName`,`RollId`,`StudentEmail`,`password`,`Gender`,`DOB`,`ClassId`,`Sem`) 
            VALUES 
            ('$name','$roll','$email','$roll','$gen','$dob','$classid','$sem')";

    $sqllogin = "INSERT INTO `login`(`email`,`password`,`usertype`) 
                 VALUES ('$email','$roll','user')";

    mysqli_query($conn, $sql);
    echo "<script>window.location.href='managestudent.php';</script>";
}

// --- Filters ---
$filterDept   = $_GET['dept'] ?? '';
$filterCourse = $_GET['course'] ?? '';
$filterSem    = $_GET['sem'] ?? '';
?>  

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="admin_styles.css">
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Students & Parents</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

<!-- Student Registration Form -->
<form method="POST" action="" class="regform">
    <h2 class="reghead">Add Student</h2>
    <label>Name:</label><input type="text" name="name" class="inp" required>
    <label>Roll ID:</label><input type="text" name="roll" class="inp" required>
    <label>Email:</label><input type="email" name="email" class="inp" required>
    <label>Gender:</label>
    <select name="gen" class="inp" required>
        <option value="" selected disabled>Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
    </select>
    <label>Date of Birth:</label><input type="date" name="dob" class="inp" required>

    <!-- Course -->
    <label>Course:</label>
    <select name="clsid" class="inp" id="courseSelect" required>
        <option value="">-- Select Course --</option>
        <?php
        $sql = "SELECT * FROM course";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $sel = (isset($_POST['clsid']) && $_POST['clsid'] == $row['courseid']) ? "selected" : "";
            echo "<option value='{$row['courseid']}' $sel>{$row['coursename']} ({$row['courseid']})</option>";
        }
        ?>
    </select>

    <!-- Semester -->
    <label>Semester:</label>
    <select name="sem" class="inp" id="semesterSelect" required>
        <option value="">-- Select Semester --</option>
        <?php
        if (!empty($_POST['clsid'])) {
            $cid = $_POST['clsid'];
            $semres = mysqli_query($conn, "SELECT DISTINCT sem FROM subjects WHERE courseid='$cid' ORDER BY sem ASC");
            while ($s = mysqli_fetch_assoc($semres)) {
                $selected = (isset($_POST['sem']) && $_POST['sem'] == $s['sem']) ? "selected" : "";
                echo "<option value='{$s['sem']}' $selected>Semester {$s['sem']}</option>";
            }
        }
        ?>
    </select>

    <input type="submit" name="submit" value="Add Student" class="btn">
</form>

<!-- Filter Students by Department & Course & Semester -->
<form method="GET" class="filterform">
    <h2 class="reghead">Filter Students By Department, Course & Semester</h2>
    <label>Department:</label>
    <select name="dept" class="inp" onchange="this.form.submit()">
        <option value="">-- Select Department --</option>
        <?php
        $dept_sql = "SELECT * FROM department";
        $dept_res = mysqli_query($conn, $dept_sql);
        while ($dept = mysqli_fetch_assoc($dept_res)) {
            $selected = ($filterDept == $dept['deptid']) ? "selected" : "";
            echo "<option value='{$dept['deptid']}' $selected>{$dept['deptname']}</option>";
        }
        ?>
    </select>

    <?php if ($filterDept != ''): ?>
        <label>Course:</label>
        <select name="course" class="inp" onchange="this.form.submit()">
            <option value="">-- Select Course --</option>
            <?php
            $course_sql = "SELECT * FROM course WHERE deptid='$filterDept'";
            $course_res = mysqli_query($conn, $course_sql);
            while ($course = mysqli_fetch_assoc($course_res)) {
                $selected = ($filterCourse == $course['courseid']) ? "selected" : "";
                echo "<option value='{$course['courseid']}' $selected>{$course['coursename']}</option>";
            }
            ?>
        </select>
    <?php endif; ?>

    <?php if ($filterCourse != ''): ?>
        <label>Semester:</label>
        <select name="sem" class="inp" onchange="this.form.submit()">
            <option value="">-- Select Semester --</option>
            <?php
            $sem_sql = "SELECT DISTINCT sem FROM subjects WHERE courseid='$filterCourse' ORDER BY sem ASC";
            $sem_res = mysqli_query($conn, $sem_sql);
            while ($sem = mysqli_fetch_assoc($sem_res)) {
                $selected = ($filterSem == $sem['sem']) ? "selected" : "";
                echo "<option value='{$sem['sem']}' $selected>Semester {$sem['sem']}</option>";
            }
            ?>
        </select>
    <?php endif; ?>
</form>

<!-- Student Table -->
<?php if ($filterCourse != ''): ?>
<table>
    <tr>
        <th>ID</th><th>Name</th><th>Roll</th><th>Email</th><th>Gender</th><th>DOB</th>
        <th>Course</th><th>Created</th><th>Updated</th><th>Sem</th><th>Status</th>
        <th>Actions</th><th>Parent</th>
    </tr>
    <?php
    $sql = "SELECT s.StudentId, s.StudentName, s.RollId, s.StudentEmail, s.Gender, s.DOB,
                   c.coursename, s.RegDate, s.Updationdate, s.Sem, s.Status
            FROM student s LEFT JOIN course c ON s.ClassId = c.courseid
            WHERE s.ClassId='$filterCourse'";

    if ($filterSem != '') {
        $sql .= " AND s.Sem='$filterSem'";
    }

    $result = mysqli_query($conn, $sql);
    while ($data = mysqli_fetch_assoc($result)) {
        $id = $data['StudentId'];
        echo "<tr>
            <td>{$data['StudentId']}</td>
            <td>{$data['StudentName']}</td>
            <td>{$data['RollId']}</td>
            <td>{$data['StudentEmail']}</td>
            <td>{$data['Gender']}</td>
            <td>{$data['DOB']}</td>
            <td>{$data['coursename']}</td>
            <td>{$data['RegDate']}</td>
            <td>{$data['Updationdate']}</td>
            <td>{$data['Sem']}</td>
            <td>{$data['Status']}</td>
            <td>
                <form method='POST'>
                    <button name='block' value='$id'>Block</button>
                    <button name='unblock' value='$id'>Unblock</button>
                </form>
            </td>
            <td>
                <form method='GET' action='manageparent.php'>
                    <input type='hidden' name='studentid' value='$id'>
                    <button type='submit'>Manage Parent</button>
                </form>
            </td>
        </tr>";
    }
    ?>
</table>
  <?php endif; ?>
</div>

<script>
document.getElementById('courseSelect').addEventListener('change', function() {
    var courseId = this.value;
    var semesterSelect = document.getElementById('semesterSelect');
    
    // Clear existing options
    semesterSelect.innerHTML = '<option value="">-- Select Semester --</option>';
    
    if (courseId) {
        // Use AJAX to fetch semesters
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'get_semesters.php?courseid=' + courseId, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                semesterSelect.innerHTML = '<option value="">-- Select Semester --</option>' + xhr.responseText;
            }
        };
        xhr.send();
    }
});
</script>

</body>
</html>
