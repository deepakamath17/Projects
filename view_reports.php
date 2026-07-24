<?php
session_start();
include('db.php');



$courseid = $_POST['courseid'];
$sem = $_POST['sem'];
$subjectcode = $_POST['subjectcode'];
$subjectname = $_POST['subjectname'];

// Fetch students + marks for this subject
$sql = "
    SELECT st.StudentId, st.StudentName,
           im.ExamMark, im.AttendanceMark, im.AssignmentMark
    FROM student st
    LEFT JOIN internmark im 
        ON st.StudentId = im.StudentId AND im.SubjectId = '$subjectcode'
    WHERE st.ClassId = '$courseid' AND st.Sem = '$sem'
    ORDER BY st.StudentName
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports for <?php echo $subjectcode; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f7fb;
            color: #2c3e50;
        }

        /* Header */
        header {
            background: #3498db;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { margin:0; font-size: 20px; }
        .back-btn {
            background:white;
            color:#3498db;
            padding:8px 14px;
            border-radius:5px;
            text-decoration:none;
            font-weight:bold;
        }
        .back-btn:hover { background:#e0e0e0; }

        /* Container */
        .container {
            max-width: 950px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 { text-align: center; color: #3498db; margin-bottom: 20px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #f2f2f2; }

        /* Footer */
        footer {
            text-align: center;
            padding: 12px;
            background-color: #3498db;
            color: white;
            margin-top: 400px;
        }
    </style>
</head>
<body>

<header>
    <h1>Subject Reports</h1>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
</header>

<div class="container">
    <h2>Reports for <?php echo $subjectcode . " - " . $subjectname; ?> <br>Course: <?php echo $courseid; ?>, Sem: <?php echo $sem; ?></h2>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Exam Mark</th>
            <th>Attendance Mark</th>
            <th>Assignment Mark</th>
            <th>Total</th>
            <th>Result</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $exam = $row['ExamMark'] ?? 0;
                $att = $row['AttendanceMark'] ?? 0;
                $ass = $row['AssignmentMark'] ?? 0;
                $total = $exam + $att + $ass;
                $resultStatus = ($total < 11) ? 'Fail' : 'Pass';
                $color = ($resultStatus === 'Pass') ? 'green' : 'red'; // set color dynamically
                echo "<tr>
                    <td>{$row['StudentId']}</td>
                    <td>{$row['StudentName']}</td>
                    <td>$exam</td>
                    <td>$att</td>
                    <td>$ass</td>
                    <td><strong>$total</strong></td>
                    <td><strong style='color:$color;'>$resultStatus</strong></td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No data found for this subject.</td></tr>";
        }
        ?>
    </table>
</div>

<footer>
    Powered by Edutrack © 2025
</footer>

</body>
</html>
