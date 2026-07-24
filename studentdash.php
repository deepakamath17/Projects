<?php
session_start();
// Get student ID and Name from session
$studentId   = isset($_SESSION['studentid']) ? $_SESSION['studentid'] : null;
$studentName = isset($_SESSION['studentname']) ? $_SESSION['studentname'] : "Student";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        /* Additional specific styles for dashboard */
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* exactly 3 per row */
            gap: 20px;
        }
        
        .deadline-item {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }
        
        .deadline-item:last-child {
            border-bottom: none;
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
            <h1>Welcome, <?php echo htmlspecialchars($studentName); ?></h1>
            <p>Your personalized learning dashboard</p>
        </div>
        <!-- Student name shows here instead of generic "Student" -->
        <a href="profile.php" class="profile-btn"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($studentName); ?></a>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- My Subjects First -->
        <div class="card">
            <h2>📚 My Subjects</h2>
            <div class="subjects-grid">
            <?php
            include('db.php');
            if ($studentId) {
                $studentQuery = mysqli_query($conn, "SELECT ClassId, Sem FROM student WHERE StudentId='$studentId'");
                $studentData = mysqli_fetch_assoc($studentQuery);

                if ($studentData) {
                    $classId = $studentData['ClassId'];
                    $sem = $studentData['Sem'];

                    $subjectQuery = "
                        SELECT sub.subjectcode, sub.subjectname, f.FacultyName
                        FROM subjects sub
                        JOIN faculty f ON sub.facultyid = f.Id
                        WHERE sub.courseid = '$classId' AND sub.sem = '$sem'
                    ";

                    $subjectRes = mysqli_query($conn, $subjectQuery);

                    if ($subjectRes && mysqli_num_rows($subjectRes) > 0) {
                        while ($subj = mysqli_fetch_assoc($subjectRes)) {
                            echo "
                                <div class='subject-card'>
                                    <h3>" . htmlspecialchars($subj['subjectname']) . "</h3>
                                    <p>Code: " . htmlspecialchars($subj['subjectcode']) . "</p>
                                    <p class='faculty'>👨‍🏫 " . htmlspecialchars($subj['FacultyName']) . "</p>
                                </div>
                            ";
                        }
                    } else {
                        echo "<div class='no-data'>No subjects found 📭</div>";
                    }
                }
            }
            ?>
            </div>
        </div>

        <!-- Deadlines After -->
        <div class="card">
            <h2>📌 Upcoming Deadlines</h2>
            <?php
            if ($studentId) {
                $q = "SELECT a.title, a.lastdate, s.subjectname,
                             sub.status, sub.mark
                      FROM assignments a
                      JOIN subjects s ON a.subjectcode = s.subjectcode
                      JOIN student st ON st.ClassId = s.courseid
                      LEFT JOIN assignment_submissions sub 
                             ON sub.assignment_id = a.id AND sub.student_id = st.StudentId
                      WHERE st.StudentId = '$studentId'
                      AND a.lastdate >= CURDATE()
                      ORDER BY a.lastdate ASC LIMIT 5";

                $res = mysqli_query($conn, $q);

                if ($res && mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<div class='deadline-item'>
                                <strong>" . htmlspecialchars($row['title']) . "</strong> 
                                (" . htmlspecialchars($row['subjectname']) . ") 
                                - Due: " . htmlspecialchars($row['lastdate']);

                        if ($row['status'] == 'graded') {
                            echo " <span style='color:green;'> | ✅ Submitted & Graded (Mark: " . htmlspecialchars($row['mark']) . ")</span>";
                        } elseif ($row['status'] == 'submitted') {
                            echo " <span style='color:blue;'> | ✅ Submitted, waiting for grading</span>";
                        } else {
                            echo " <span style='color:red;'> | ❌ Not Submitted</span>";
                        }

                        echo "</div>";
                    }
                } else {
                    echo "<div class='no-data'>No upcoming deadlines </div>";
                }
            } else {
                echo "<div class='no-data'>Unauthorized access</div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
