<?php
session_start();
include('db.php');

$studentId = $_SESSION['studentid'] ?? null;

if (!$studentId) {
    echo "<script>alert('Unauthorized access');window.location.href='login.php';</script>";
    exit();
}

// Fetch student info
$sqlStudent = "SELECT * FROM student WHERE StudentId = '$studentId'";
$resultStudent = mysqli_query($conn, $sqlStudent);
$student = mysqli_fetch_assoc($resultStudent);

// Fetch marks with subject details
$sql = "
    SELECT s.subjectcode, s.subjectname AS subjectname,
           i.ExamMark, i.AttendanceMark, i.AssignmentMark
    FROM internmark i
    INNER JOIN subjects s ON i.SubjectId = s.subjectcode
    WHERE i.StudentId = '$studentId'
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Results</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        /* Additional specific styles for results page */
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
        
        /* Download Button */
        .download-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #2ecc71;
            color: white;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            border: none;
        }
        .download-btn:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>

<?php include('student_sidebar.php'); ?>

<!-- Wrapper -->
<div class="main-wrapper">
    <!-- Header -->
    <div class="header">
        <div>
            <h1>My Results</h1>
            <p>Academic performance for <?php echo htmlspecialchars($student['StudentName']); ?></p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

<div id="results-section">
<table>
    <tr>
        <th>Subject Code</th>
        <th>Subject Name</th>
        <th>Exam Mark</th>
        <th>Attendance Mark</th>
        <th>Assignment Mark</th>
        <th>Total</th>
        <th>Status</th>
    </tr>
    <?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $total = $row['ExamMark'] + $row['AttendanceMark'] + $row['AssignmentMark'];

            $status = ($total < 11) 
                ? "<span class='fail'>Fail</span>" 
                : "<span class='pass'>Pass</span>";

            echo "<tr>
                <td>" . htmlspecialchars($row['subjectcode']) . "</td>
                <td>" . htmlspecialchars($row['subjectname']) . "</td>
                <td>" . htmlspecialchars($row['ExamMark']) . "</td>
                <td>" . htmlspecialchars($row['AttendanceMark']) . "</td>
                <td>" . htmlspecialchars($row['AssignmentMark']) . "</td>
                <td><strong>$total</strong></td>
                <td>$status</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No results available.</td></tr>";
    }
    ?>
</table>

<!-- Download button placed BELOW the results -->
<div style="text-align:center;">
    <a href="download_results.php" class="download-btn">⬇ Download PDF</a>
</div>
</div>

    </div>
</div>

</body>
</html>
