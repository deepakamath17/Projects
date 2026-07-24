<?php
session_start();
include('db.php');

// Get session data
$studentId = $_SESSION['studentid'] ?? null;
$courseid = $_POST['courseid'] ?? null;
$sem = $_POST['sem'] ?? null;
$subjectcode = $_POST['subjectcode'] ?? null;

if (!$studentId || !$courseid || !$sem || !$subjectcode) {
    echo "Missing data. Please login again.";
    exit;
}

// Handle file upload submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_assignment'])) {
    $assignmentId = $_POST['assignment_id'];

    if (isset($_FILES['studentfileupload']) && $_FILES['studentfileupload']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['studentfileupload']['tmp_name'];
        $fileName = basename($_FILES['studentfileupload']['name']);
        $uploadFileDir = 'uploads/';
        $dest_path = $uploadFileDir . time() . '_' . $fileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $relativePath = basename($dest_path);

            // Insert submission
            $insertSql = "INSERT INTO assignment_submissions 
                (assignment_id, student_id, studentfileupload, status, submission_date)
                VALUES ('$assignmentId', '$studentId', '$relativePath', 'submitted', NOW())";

            mysqli_query($conn, $insertSql);
            echo "<script>alert('Assignment uploaded successfully!');</script>";
        } else {
            echo "<script>alert('Failed to move uploaded file.');</script>";
        }
    } else {
        echo "<script>alert('File upload error.');</script>";
    }
}

// Fetch assignments
$sql = "SELECT * FROM assignments 
        WHERE courseid = '$courseid' AND sem = '$sem' AND subjectcode = '$subjectcode'
        ORDER BY creation_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assignments - <?php echo htmlspecialchars($subjectcode); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; 
            background-color: #f8f9fa;
        }
        
        .main-wrapper {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        
        /* Header */
        .header {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            color: #3498db;
        }
        
        .header p {
            margin: 5px 0 0 0;
            font-size: 16px;
            color: #666666;
        }
        
        .profile-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .profile-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        /* Table */
        table {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        th {
            background-color: #3498db;
            color: white;
            padding: 16px;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
        }
        
        td {
            padding: 16px;
            border-bottom: 1px solid #e9ecef;
            text-align: center;
            color: #495057;
            background-color: white;
        }
        
        tr:hover td {
            background-color: #f8f9fa;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .status-open { 
            color: #10b981; 
            font-weight: 600;
            background-color: #ecfdf5;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .status-closed { 
            color: #ef4444; 
            font-weight: 600;
            background-color: #fef2f2;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .button {
            padding: 10px 20px;
            background-color: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .button:hover {
            background-color: #059669;
            transform: translateY(-2px);
        }
        
        input[type="file"] {
            padding: 10px;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            margin-bottom: 12px;
            width: 100%;
            background-color: #f9fafb;
            transition: border-color 0.3s ease;
        }
        
        input[type="file"]:hover {
            border-color: #3498db;
        }
        
        .no-assignments {
            text-align: center;
            color: #6b7280;
            font-size: 18px;
            margin-top: 50px;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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
            <h1>Assignments - <?php echo htmlspecialchars($subjectcode); ?></h1>
            <p>View and submit your assignments</p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Last Date</th>
                <th>Status</th>
                <th>Your Submission</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $assignmentId = $row['id'];
        $title = htmlspecialchars($row['title']);
        $desc = htmlspecialchars($row['description']);
        $lastdate = htmlspecialchars($row['lastdate']);
        $status = strtolower($row['status']); 

        // Check if student has submitted
        $subSql = "SELECT * FROM assignment_submissions 
                   WHERE assignment_id = '$assignmentId' AND student_id = '$studentId'";
        $subRes = mysqli_query($conn, $subSql);
        $submission = mysqli_fetch_assoc($subRes);

        echo "<tr>
                <td>$title</td>
                <td>$desc</td>
                <td>$lastdate</td>
                <td class='status-$status'>" . ucfirst($status) . "</td>
                <td>";

        if ($submission) {
            $marks = htmlspecialchars($submission['mark'] ?? 'N/A');
            $remarks = htmlspecialchars($submission['remarks'] ?? 'No remarks');
            echo "<div style='text-align: left;'>
                    <strong style='color: #3498db;'>Marks:</strong> <span style='color: #10b981; font-weight: 600;'>$marks</span><br>
                    <strong style='color: #3498db;'>Remarks:</strong> <span style='color: #6b7280;'>$remarks</span>
                  </div>";
        } elseif ($status === 'open') {
            echo "
            <form method='POST' enctype='multipart/form-data' style='max-width: 300px; margin: 0 auto;'>
                <input type='hidden' name='assignment_id' value='$assignmentId'>
                <input type='hidden' name='subjectcode' value='" . htmlspecialchars($subjectcode) . "'>
                <input type='hidden' name='courseid' value='" . htmlspecialchars($courseid) . "'>
                <input type='hidden' name='sem' value='" . htmlspecialchars($sem) . "'>
                <input type='file' name='studentfileupload' required>
                <input type='submit' name='upload_assignment' value='Upload Assignment' class='button'>
            </form>";
        } else {
            echo "<span style='color: #6b7280; font-style: italic;'>Not Submitted</span>";
        }

        echo "</td></tr>";
    }

    echo "</table>";
} else {
    echo "<div class='no-assignments'>
            <i class='fas fa-file-alt' style='font-size: 48px; color: #9ca3af; margin-bottom: 20px;'></i>
            <p>No assignments found for this subject.</p>
          </div>";
}
?>

</div>
</div>

</body>
</html>