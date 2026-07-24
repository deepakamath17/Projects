<?php
session_start();
if (!isset($_SESSION['teacherid'])) {
    header("Location: login.php");
    exit();
}

$courseid = $_GET['courseid'];
$sem = $_GET['sem'];
$subjectcode = $_GET['subjectcode'];
$subjectname = $_GET['subjectname'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subject Actions</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f7fb;
            color: #2c3e50;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Header */
        header {
            background-color: #3498db;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .back-btn {
            background-color: white;
            color: #3498db;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-btn:hover {
            background-color: #f0f0f0;
            color: #2980b9;
        }

        /* Layout */
        .main {
            flex: 1;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 6px rgba(0,0,0,0.1);
        }

        .sidebar form {
            margin: 0;
        }

        .sidebar .action-button {
            display: block;
            margin: 10px 15px;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
            width: calc(100% - 30px);
        }

        .sidebar .action-button:hover {
            background-color: #2980b9;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 40px;
        }

        .subject-info {
            font-size: 20px;
            margin-bottom: 20px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            background-color: #3498db;
            color: white;
        }
    </style>
</head>
<body>

<header>
    <h1>Subject Actions</h1>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
</header>

<div class="main">
    <!-- Sidebar with buttons -->
    <div class="sidebar">
        <form method="POST" action="view_students.php">
            <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
            <input type="hidden" name="sem" value="<?php echo $sem; ?>">
            <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">
            <button type="submit" class="action-button">View Students</button>
        </form>

        <form method="POST" action="upload_assignment.php">
            <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
            <input type="hidden" name="sem" value="<?php echo $sem; ?>">
            <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">
            <button type="submit" class="action-button">Create Assignment</button>
        </form>

        <form method="POST" action="view_assignments.php">
            <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
            <input type="hidden" name="sem" value="<?php echo $sem; ?>">
            <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">
            <button type="submit" class="action-button">View Assignments</button>
        </form>

        <form method="POST" action="share_materials.php">
            <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
            <input type="hidden" name="sem" value="<?php echo $sem; ?>">
            <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">
            <button type="submit" class="action-button">Share Materials</button>
        </form>

        <form method="POST" action="view_reports.php">
            <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
            <input type="hidden" name="sem" value="<?php echo $sem; ?>">
            <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">
            <input type="hidden" name="subjectname" value="<?php echo $subjectname; ?>">
            <button type="submit" class="action-button">View Reports</button>
        </form>
    </div>

    <!-- Right side content -->
    <div class="content">
        <div class="subject-info">
            <strong><?php echo $subjectcode . " - " . $subjectname; ?></strong><br>
            Course: <?php echo $courseid; ?> | Semester: <?php echo $sem; ?>
        </div>
        <p>Welcome! Choose an option from the sidebar to manage this subject.</p>
    </div>
</div>

<footer>
    Powered by Edutrack © 2025
</footer>

</body>
</html>
