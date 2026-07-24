<?php
session_start();
include('db.php');

$facultyId = $_SESSION['teacherid']; // Should be set during login

$sql = "SELECT * FROM subjects WHERE facultyid = '$facultyId'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Subjects</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f7fb;
            color: #2c3e50;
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

        /* Home button in header */
        .home-btn {
            background-color: white;
            color: #3498db;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .home-btn:hover {
            background-color: #f0f0f0;
            color: #2980b9;
        }

        h2 {
            padding: 20px;
            margin: 0;
            text-align: center;
            color: #6a11cb;
        }

        /* Subject boxes */
        .subject-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 30px;
            gap: 20px;
        }

        .subject-box {
            background-color: #ffffff;
            padding: 20px;
            min-width: 220px;
            text-align: center;
            font-weight: bold;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: transform 0.2s, background 0.2s;
        }

        .subject-box:hover {
            transform: scale(1.05);
            background-color: #f0f4ff;
        }

        .subject-link {
            text-decoration: none;
            color: #2c3e50;
            display: block;
        }

        .subject-code {
            font-size: 14px;
            color: #000000ff;
            margin-bottom: 8px;
        }

        .subject-name {
            font-size: 18px;
            color: #05010aff;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            background: #3498db;
            color: white;
            margin-top: 400px;
        }
    </style>
</head>
<body>

<header>
    <h1>EduTracker - My Community</h1>
    <a href="teacherdash.php" class="home-btn">Home</a>
</header>

<h2>Subjects Assigned to You</h2>

<div class="subject-container">
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo "
        <a class='subject-link' href='subject_actions.php?courseid={$row['courseid']}&sem={$row['sem']}&subjectcode={$row['subjectcode']}&subjectname=" . urlencode($row['subjectname']) . "'>
            <div class='subject-box'>
                <div class='subject-code'>{$row['subjectcode']}</div>
                <div class='subject-name'>{$row['subjectname']}</div>
            </div>
        </a>";
    }
    ?>
</div>

<footer>Powered by Edutrack © 2025</footer>

</body>
</html>
