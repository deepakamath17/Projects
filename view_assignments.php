<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['courseid'], $_POST['sem'], $_POST['subjectcode'])) {
    $courseid = $_POST['courseid'];
    $sem = $_POST['sem'];
    $subjectcode = $_POST['subjectcode'];
} 

$selected_assignment_id = isset($_POST['assignment_id']) ? $_POST['assignment_id'] : null;
$update_success = false;
$update_message = '';

// Update submission marks/remarks/status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $submission_id = $_POST['submission_id'];
    $mark = $_POST['mark'];
    $remarks = $_POST['remarks'];
    $status = $_POST['status'];

    // Fetch student ID from submission
    $fetchSubSql = "SELECT student_id, assignment_id FROM assignment_submissions WHERE id='$submission_id'";
    $fetchSubRes = mysqli_query($conn, $fetchSubSql);
    $subData = mysqli_fetch_assoc($fetchSubRes);

    if (!$subData) {
        $update_message = "Submission not found.";
    } else {
        $studentId = $subData['student_id'];

        // Fetch subject code from assignments
        $fetchAssignSql = "SELECT subjectcode FROM assignments WHERE id='" . $subData['assignment_id'] . "'";
        $fetchAssignRes = mysqli_query($conn, $fetchAssignSql);
        $assignData = mysqli_fetch_assoc($fetchAssignRes);

        if (!$assignData) {
            $update_message = "Assignment not found.";
        } else {
            $subjectCode = $assignData['subjectcode'];

            // Update assignment_submissions table
            $updateSql = "UPDATE assignment_submissions 
                          SET mark='$mark', remarks='$remarks', status='$status' 
                          WHERE id='$submission_id'";
            if (mysqli_query($conn, $updateSql)) {
                // Check if record exists in internmark table
                $checkSql = "SELECT * FROM internmark WHERE StudentId='$studentId' AND SubjectId='$subjectCode'";
                $checkRes = mysqli_query($conn, $checkSql);

                if (mysqli_num_rows($checkRes) > 0) {
                    // Update AssignmentMark
                    $updateInternSql = "UPDATE internmark 
                                        SET AssignmentMark='$mark' 
                                        WHERE StudentId='$studentId' AND SubjectId='$subjectCode'";
                    mysqli_query($conn, $updateInternSql);
                } else {
                    // Insert new record
                    $insertInternSql = "INSERT INTO internmark (StudentId, SubjectId, AssignmentMark) 
                                        VALUES ('$studentId', '$subjectCode', '$mark')";
                    mysqli_query($conn, $insertInternSql);
                }

                $update_success = true;
                $update_message = "Submission updated successfully. Assignment mark ($mark) saved to internal marks.";
            } else {
                $update_message = "Error updating submission: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch assignments for this subject
$sql = "SELECT * FROM assignments WHERE courseid='$courseid' AND sem='$sem' AND subjectcode='$subjectcode'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assignments for <?php echo htmlspecialchars($subjectcode); ?></title>
    <style>
        body { font-family: Arial,sans-serif; background:#f4f7fb; margin:0; color:#2c3e50; }

        /* Header */
        header {
            background:#3498db;
            color:white;
            padding:15px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        header h1 { margin:0; font-size:20px; }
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
        .container { max-width:1000px; margin:30px auto; padding:0 15px; }
        table { width:100%; border-collapse:collapse; background:white; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-bottom:30px; }
        th, td { padding:10px; border:1px solid #ddd; text-align:center; }
        th { background:#f2f2f2; }
        form button { padding:6px 12px; border:none; background:#3498db; color:white; font-weight:bold; border-radius:4px; cursor:pointer; }
        form button:hover { background:#2980b9; }
        input, textarea, select { width:95%; padding:5px; margin:5px 0; box-sizing:border-box; border-radius:4px; border:1px solid #ccc; }
        textarea { resize:vertical; height:60px; }
        a.filelink { color:#3498db; text-decoration:none; }
        a.filelink:hover { text-decoration:underline; }

        /* Success/Error Messages */
        .message {
            padding: 12px 20px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .success { 
            background-color: #d4edda; 
            color: #155724; 
            border: 1px solid #c3e6cb;
        }
        .error { 
            background-color: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb;
        }

        /* Footer */
        footer { text-align:center; padding:12px; background:#3498db; color:white; margin-top:30px; }
    </style>
</head>
<body>

<header>
    <h1>Assignments</h1>
    <a href="teacherdash.php" class="back-btn">← Back to Dashboard</a>
</header>

<div class="container">
    <h2>Assignments for Subject: <?php echo htmlspecialchars($subjectcode); ?></h2>

    <!-- Display update messages -->
    <?php if ($update_message): ?>
        <div class="message <?php echo $update_success ? 'success' : 'error'; ?>">
            <?php echo $update_message; ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Last Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo htmlspecialchars($row['lastdate']); ?></td>
            <td><?php echo ucfirst(htmlspecialchars($row['status'])); ?></td>
            <td>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="courseid" value="<?php echo htmlspecialchars($courseid); ?>">
                    <input type="hidden" name="sem" value="<?php echo htmlspecialchars($sem); ?>">
                    <input type="hidden" name="subjectcode" value="<?php echo htmlspecialchars($subjectcode); ?>">
                    <input type="hidden" name="assignment_id" value="<?php echo $row['id']; ?>">
                    <button type="submit">View Submissions</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php 
    if ($selected_assignment_id) {
        // Fetch selected assignment info
        $assignment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM assignments WHERE id='$selected_assignment_id'"));

        // Fetch submissions
        $subsRes = mysqli_query($conn, "SELECT s.*, st.StudentName FROM assignment_submissions s 
                                       JOIN student st ON s.student_id=st.StudentId 
                                       WHERE s.assignment_id='$selected_assignment_id'");
    ?>
        <h2>Submissions for: <?php echo htmlspecialchars($assignment['title']); ?></h2>

        <?php if (mysqli_num_rows($subsRes) > 0): ?>
        <table>
            <tr>
                <th>Student Name</th>
                <th>Uploaded File</th>
                <th>Mark</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
            <?php while ($sub = mysqli_fetch_assoc($subsRes)): ?>
            <tr>
                <form method="POST" style="margin:0;">
                    <td><?php echo htmlspecialchars($sub['StudentName']); ?></td>
                    <td>
                        <?php if(!empty($sub['studentfileupload'])): ?>
                            <a href="uploads/<?php echo htmlspecialchars($sub['studentfileupload']); ?>" target="_blank" class="filelink">View File</a>
                        <?php else: ?>
                            No file
                        <?php endif; ?>
                    </td>
                    <td><input type="text" name="mark" value="<?php echo htmlspecialchars($sub['mark']); ?>"></td>
                    <td><textarea name="remarks"><?php echo htmlspecialchars($sub['remarks']); ?></textarea></td>
                    <td>
                        <select name="status">
                            <option value="pending" <?php if ($sub['status']=='pending') echo 'selected'; ?>>Pending</option>
                            <option value="graded" <?php if ($sub['status']=='graded') echo 'selected'; ?>>Graded</option>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                        <input type="hidden" name="assignment_id" value="<?php echo $selected_assignment_id; ?>">
                        <input type="hidden" name="courseid" value="<?php echo htmlspecialchars($courseid); ?>">
                        <input type="hidden" name="sem" value="<?php echo htmlspecialchars($sem); ?>">
                        <input type="hidden" name="subjectcode" value="<?php echo htmlspecialchars($subjectcode); ?>">
                        <button type="submit" name="update">Update</button>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p style="text-align:center;">No submissions found for this assignment.</p>
        <?php endif; ?>
    <?php } ?>
</div>

<footer>
    Powered by Edutrack © 2025
</footer>

</body>
</html>