<?php
session_start();
include('db.php');

// Get values safely from POST (or default to null)
$courseid = $_POST['courseid'] ?? null;
$sem = $_POST['sem'] ?? null;
$subjectcode = $_POST['subjectcode'] ?? null;

// If values are missing, redirect back
if (!$courseid || !$sem || !$subjectcode) {
    echo "<script>alert('Invalid request. Please select a subject again.'); window.location.href='view_subjects.php';</script>";
    exit();
}

// Fetch materials
$sql = "SELECT * FROM shared_materials 
        WHERE courseid='" . mysqli_real_escape_string($conn, $courseid) . "' 
          AND sem='" . mysqli_real_escape_string($conn, $sem) . "' 
          AND subjectcode='" . mysqli_real_escape_string($conn, $subjectcode) . "'
        ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Materials</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .main-wrapper {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        /* Header - White with blue text */
        .header {
            background-color: white;
            color: #3498db;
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
        
        /* Blue button with white text */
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

        .container {
            margin: 30px auto;
            width: 85%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }

        /* Download button */
        .download-link {
            background: #3498db;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: background 0.3s;
        }
        .download-link:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<?php include('student_sidebar.php'); ?>

<!-- Wrapper -->
<div class="main-wrapper">
    <!-- Header - White with blue text and dashboard button -->
    <div class="header">
        <div>
            <h1>Study Materials - <?php echo htmlspecialchars($subjectcode); ?></h1>
            <p style="color: #666; margin: 5px 0 0 0;">Course: <?php echo htmlspecialchars($courseid); ?>, Sem: <?php echo htmlspecialchars($sem); ?></p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

    <div class="container">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<table>
                    <tr>
                        <th>File Name</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                        <th>Download</th>
                    </tr>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['filename']) . "</td>
                        <td>" . htmlspecialchars($row['uploaded_by']) . "</td>
                        <td>" . htmlspecialchars($row['uploaded_at']) . "</td>
                        <td><a class='download-link' href='" . htmlspecialchars($row['filepath']) . "' download>Download</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No materials shared yet for this subject.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>