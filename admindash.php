<?php
include('db.php');

// Counts
$deptCount    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM department"))['total'];
$courseCount  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM course"))['total'];
$teacherCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM faculty"))['total'];
$studentCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM student"))['total'];
$parentCount  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM parent"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduTracker Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="admin_styles.css">
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2>Edu Tracker</h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

  <h1>Welcome to Edu Tracker</h1>
  <p style="margin-bottom:20px;color:#475569">Empowering education, shaping bright futures.</p>

  <div class="tiles">
    <div class="tile"><i class="fas fa-building"></i><h2><?php echo $deptCount; ?></h2><p>Departments</p></div>
    <div class="tile"><i class="fas fa-book"></i><h2><?php echo $courseCount; ?></h2><p>Courses</p></div>
    <div class="tile"><i class="fas fa-chalkboard-teacher"></i><h2><?php echo $teacherCount; ?></h2><p>Teachers</p></div>
    <div class="tile"><i class="fas fa-user-graduate"></i><h2><?php echo $studentCount; ?></h2><p>Students</p></div>
    <div class="tile"><i class="fas fa-users"></i><h2><?php echo $parentCount; ?></h2><p>Parents</p></div>
  </div>
</div>

</body>
</html>
