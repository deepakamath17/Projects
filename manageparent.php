<?php
include('db.php');
$studentid = $_GET['studentid'] ?? null;

// If no studentid is provided, show student selection page
if (!$studentid) {
    $page = 'select_student';
} else {
    $page = 'manage_parent';
}

// Fetch parent for the student (only if studentid is provided)
$parent = null;
if ($studentid) {
    $sql = "SELECT * FROM parent WHERE studentid='$studentid'";
    $parent = mysqli_fetch_assoc(mysqli_query($conn, $sql));
}

// Handle form submission
if (isset($_POST['addparent'])) {
    $pusername = $_POST['pusername'];
    $pemail = $_POST['pemail'];
    $ppass = $_POST['ppass'];
    $pphone = $_POST['pphone'];
    $paddress = $_POST['paddress'];

    $sql = "INSERT INTO parent (Studentid, Username, Email, Password, PhoneNumber, Address, CreationDate) 
            VALUES ('$studentid','$pusername','$pemail','$ppass','$pphone','$paddress',NOW())";
    $login = "INSERT INTO login (email,password,usertype) VALUES ('$pemail','$ppass','parent')";
    if (mysqli_query($conn,$sql)) {
        echo "<script>alert('Parent added successfully'); window.location.href='manageparent.php?studentid=$studentid'</script>";
    } else echo "<script>alert('Failed to add parent');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Parent</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="admin_styles.css">
<style>
/* Box */
.box {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    max-width: 700px;
    margin: 40px auto;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}

/* Headings */
.box h2 { color: #3498db; text-align: center; margin-bottom: 20px; }
.box h3 { color: #2980b9; margin-bottom: 15px; }

/* Buttons */
.box .btn {
    background: #3498db;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.box .btn:hover { background: #2980b9; }

/* Table */
.box table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.box th, .box td { padding: 12px; text-align: center; }
.box th { background: #3498db; color: white; }
.box tr:nth-child(even){ background: #f4f6f7; }
.box tr:hover{ background: #eaf3fb; }

/* Form Inputs */
.box form input { width: 100%; padding:10px; margin-bottom:15px; border-radius:6px; border:1px solid #bdc3c7; box-sizing:border-box; }

/* Back button styling */
.box a.btn {
    text-decoration: none;
    display: inline-block;
    margin-right: 10px;
}
</style>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Manage Parent</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

<?php if ($page == 'select_student'): ?>
<div class="box">
    <h2>Select Student to Manage Parent</h2>
    <p>Please select a student to manage their parent information:</p>
    
    <table>
        <tr><th>Student ID</th><th>Student Name</th><th>Email</th><th>Class</th><th>Action</th></tr>
        <?php
        $students_sql = "SELECT * FROM student ORDER BY StudentId ASC";
        $students_result = mysqli_query($conn, $students_sql);
        while ($student = mysqli_fetch_assoc($students_result)) {
            echo "<tr>
                    <td>{$student['StudentId']}</td>
                    <td>{$student['StudentName']}</td>
                    <td>{$student['StudentEmail']}</td>
                    <td>{$student['ClassId']}</td>
                    <td><a href='manageparent.php?studentid={$student['StudentId']}' class='btn'>Manage Parent</a></td>
                  </tr>";
        }
        ?>
    </table>
</div>

<?php else: ?>
<div class="box">
    <h2>Manage Parent for Student ID: <?= $studentid ?></h2>
    
    <div style="margin-bottom: 20px;">
        <a href="manageparent.php" class="btn" style="display: inline-block; text-decoration: none; margin-right: 10px;">
            <i class="fas fa-arrow-left"></i> Back to Student List
        </a>
    </div>

    <?php if($parent){ ?>
        <h3>Parent Details</h3>
        <table>
            <tr><th>Username</th><th>Phone</th><th>Address</th><th>Created</th></tr>
            <tr>
                <td><?= $parent['Username'] ?></td>
                <td><?= $parent['PhoneNumber'] ?></td>
                <td><?= $parent['Address'] ?></td>
                <td><?= $parent['CreationDate'] ?></td>
            </tr>
        </table>
    <?php } else { ?>
        <h3>Add Parent</h3>
        <form method="POST">
            <label>Username</label><input type="text" name="pusername" required>
            <label>Email</label><input type="email" name="pemail" required>
            <label>Password</label><input type="password" name="ppass" required>
            <label>Phone</label><input type="text" name="pphone" required>
            <label>Address</label><input type="text" name="paddress" required>
            <input type="submit" name="addparent" value="Add Parent" class="btn">
        </form>
    <?php } ?>
</div>
<?php endif; ?>

</div>

</body>
</html>
