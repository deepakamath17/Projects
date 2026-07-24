<?php
session_start();
include('db.php');

// Get student's course and semester from session
$courseid = isset($_SESSION['courseid']) ? $_SESSION['courseid'] : null;
$sem = isset($_SESSION['sem']) ? $_SESSION['sem'] : null;

if (!$courseid || !$sem) {
    echo "Course or Semester information missing. Please login again.";
    exit;
}

// Fetch subjects for this course and semester
$sql = "SELECT * FROM subjects WHERE courseid = '$courseid' AND sem = '$sem'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        /* Additional specific styles for subjects page */
        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        
        .action-buttons form {
            margin: 0;
        }

        .submit-btn {
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .submit-btn:hover {
            background-color: #27ae60;
        }

        .materials-btn {
            background-color: #4f46e5;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .materials-btn:hover {
            background-color: #4338ca;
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
            <h1>My Subjects</h1>
            <p>View all your enrolled subjects</p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

<h2>Subjects for Course ID: <?php echo htmlspecialchars($courseid); ?>, Semester: <?php echo htmlspecialchars($sem); ?></h2>

<table>
    <tr>
        <th>Subject Code</th>
        <th>Subject Name</th>
        <th>Action</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $subjectcode = htmlspecialchars($row['subjectcode']);
            $subjectname = isset($row['subjectname']) ? htmlspecialchars($row['subjectname']) : '-';

            echo "<tr>
                <td>$subjectcode</td>
                <td>$subjectname</td>
                <td>
                    <div class='action-buttons'>
                        <form method='POST' action='student_view_assignment.php'>
                            <input type='hidden' name='subjectcode' value='$subjectcode'>
                            <input type='hidden' name='courseid' value='" . htmlspecialchars($courseid) . "'>
                            <input type='hidden' name='sem' value='" . htmlspecialchars($sem) . "'>
                            <button type='submit' class='submit-btn'>View Assignments</button>
                        </form>

                        <form method='POST' action='student_view_materials.php'>
                            <input type='hidden' name='courseid' value='" . htmlspecialchars($courseid) . "'>
                            <input type='hidden' name='sem' value='" . htmlspecialchars($sem) . "'>
                            <input type='hidden' name='subjectcode' value='$subjectcode'>
                            <button type='submit' class='materials-btn'>View Materials</button>
                        </form>
                    </div>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No subjects found for your course and semester.</td></tr>";
    }
    ?>
</table>

    </div>
</div>

</body>
</html>
