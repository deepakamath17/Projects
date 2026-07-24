<?php
// Assume 'db.php' provides $conn (mysqli connection)
include('db.php');

// --- 1. PARAMETER VALIDATION AND FETCHING ---
if (!isset($_GET['studentid'], $_GET['subjectcode'], $_GET['courseid'], $_GET['sem'])) {
    die("Invalid request parameters.");
}

$studentId = $_GET['studentid'];
$subjectCode = $_GET['subjectcode'];
$courseId = $_GET['courseid'];
$sem = $_GET['sem'];

// SQL to fetch existing marks (using prepared statement for safety)
$sql_fetch = "SELECT AssignmentMark, ExamMark 
              FROM internmark 
              WHERE StudentId = ? AND SubjectId = ?";

$stmt_fetch = mysqli_prepare($conn, $sql_fetch);
mysqli_stmt_bind_param($stmt_fetch, "ss", $studentId, $subjectCode);
mysqli_stmt_execute($stmt_fetch);
$result_fetch = mysqli_stmt_get_result($stmt_fetch);
$current_marks = mysqli_fetch_assoc($result_fetch);

$assignmentMark = $current_marks ? $current_marks['AssignmentMark'] : 0;
$examMark = $current_marks ? $current_marks['ExamMark'] : 0;
$marks_exist = (bool)$current_marks; // Flag if a record exists

// --- 2. HANDLE FORM SUBMISSION (UPDATE/INSERT) ---
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newInternal1 = filter_input(INPUT_POST, 'internal1', FILTER_VALIDATE_INT);
    $newInternal2 = filter_input(INPUT_POST, 'internal2', FILTER_VALIDATE_INT);

    if ($newInternal1 === false || $newInternal2 === false) {
        $message = "Invalid mark values.";
        $message_type = 'error';
    } else {
        if ($marks_exist) {
            // UPDATE existing record
            $sql_action = "UPDATE internmark 
                           SET AssignmentMark = ?, ExamMark = ?
                           WHERE StudentId = ? AND SubjectId = ?";
        } else {
            // INSERT new record (assuming default values for other columns like AttendanceMark)
            $sql_action = "INSERT INTO internmark (StudentId, SubjectId, AssignmentMark, ExamMark, AttendanceMark) 
                           VALUES (?, ?, ?, ?, 0)"; // Assuming AttendanceMark defaults to 0
        }

        $stmt_action = mysqli_prepare($conn, $sql_action);
        
        if ($marks_exist) {
            // Bind parameters for UPDATE
            mysqli_stmt_bind_param($stmt_action, "iiss", $newInternal1, $newInternal2, $studentId, $subjectCode);
        } else {
            // Bind parameters for INSERT
            mysqli_stmt_bind_param($stmt_action, "ssii", $studentId, $subjectCode, $newInternal1, $newInternal2);
        }

        if (mysqli_stmt_execute($stmt_action)) {
            // Redirect back to the main student list page after a successful update
            // Pass parameters and a success flag
            $redirect_url = "your_main_page.php?courseid=$courseId&sem=$sem&subjectcode=$subjectCode&success=1";
            header("Location: $redirect_url");
            exit();
        } else {
            $message = "Database error: " . mysqli_error($conn);
            $message_type = 'error';
        }
        mysqli_stmt_close($stmt_action);
    }
}
mysqli_stmt_close($stmt_fetch);
mysqli_close($conn);

// Re-assign values for the form in case of an error
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $message_type === 'error') {
    $assignmentMark = $newInternal1;
    $examMark = $newInternal2;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Marks</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fb; color: #2c3e50; padding: 20px; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1, h2 { text-align: center; color: #3498db; }
        form div { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input[type='number'] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #27ae60; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background-color: #2ecc71; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; font-weight: bold; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 4px; text-align: center; font-weight: bold; }
        .error { background-color: #fdd; border: 1px solid #f00; color: #f00; }
        .info { background-color: #ddf; border: 1px solid #00f; color: #3498db; }
    </style>
</head>
<body>

<div class="container">
    <h1>📝 Edit Internal Marks</h1>
    <h2>Student ID: <?php echo htmlspecialchars($studentId); ?> | Subject: <?php echo htmlspecialchars($subjectCode); ?></h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php elseif (!$marks_exist): ?>
        <div class="message info">
            No existing marks found. Submitting the form will **insert a new record**.
        </div>
    <?php endif; ?>

    <form method="post">
        <div>
            <label for="internal1">Internal 1 Mark (Max 40)</label>
            <input type="number" id="internal1" name="internal1" value="<?php echo htmlspecialchars($assignmentMark); ?>" min="0" max="40" required>
        </div>
        
        <div>
            <label for="internal2">Internal 2 Mark (Max 40)</label>
            <input type="number" id="internal2" name="internal2" value="<?php echo htmlspecialchars($examMark); ?>" min="0" max="40" required>
        </div>

        <button type="submit">
            <?php echo $marks_exist ? 'Update Marks' : 'Save Marks'; ?>
        </button>
    </form>
    
    <a href="view_students.php?courseid=<?php echo $courseId; ?>&sem=<?php echo $sem; ?>&subjectcode=<?php echo $subjectCode; ?>" class="back-link">← Go Back to Student List</a>

</div>

</body>
</html>