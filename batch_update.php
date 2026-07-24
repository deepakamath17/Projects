<?php
include('db.php');

// --- Basic Validation and Helper Function ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $courseid = $_POST['courseid'] ?? '';
    $sem = $_POST['sem'] ?? '';
    $subjectcode = $_POST['subjectcode'] ?? '';
    redirect_back('Invalid request method.', $courseid, $sem, $subjectcode);
}

// Helper function for redirection
function redirect_back($message, $courseid, $sem, $subjectcode) {
    $url = "view_students.php?";
    $params = [
        'courseid' => $courseid,
        'sem' => $sem,
        'subjectcode' => $subjectcode
    ];
    $queryString = http_build_query($params);
    echo "<script>alert('{$message}'); window.location.replace('{$url}{$queryString}');</script>";
    exit;
}

$subjectcode = $_POST['subjectcode'] ?? '';
$courseid = $_POST['courseid'] ?? '';
$sem = $_POST['sem'] ?? '';


// --- MARKS UPDATE (Convert Internals → /5 and store in ExamMark only) ---
if (isset($_POST['submit_marks']) && isset($_POST['internal1']) && isset($_POST['internal2'])) {
    
    $sql = "INSERT INTO internmark (StudentId, SubjectId, ExamMark) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            ExamMark = VALUES(ExamMark)";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        redirect_back('Database statement preparation failed for marks.', $courseid, $sem, $subjectcode);
    }

    foreach ($_POST['internal1'] as $studentId => $mark1) {
        $mark2 = $_POST['internal2'][$studentId] ?? 0;

        $studentId = htmlspecialchars($studentId);
        $int1 = (int) $mark1;
        $int2 = (int) $mark2;

        // Skip invalid values
        if ($int1 < 0 || $int1 > 40 || $int2 < 0 || $int2 > 40) continue;

        // ✅ Convert total (out of 80) → mark out of 10
        $total_raw = $int1 + $int2;  // total out of 80
        $converted_mark = round(($total_raw / 80) * 10, 2);  // convert to /10

        // Bind params and execute
        mysqli_stmt_bind_param($stmt, 'ssd', $studentId, $subjectcode, $converted_mark);
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Mark update failed for Student $studentId: " . mysqli_stmt_error($stmt));
        }
    }

    mysqli_stmt_close($stmt);
    redirect_back('Internal marks  saved successfully!', $courseid, $sem, $subjectcode);
}



// --- ATTENDANCE UPDATE (unchanged) ---
if (isset($_POST['submit_attendance']) && isset($_POST['attendance']) && isset($_POST['total_days'])) {
    
    $gender_sql = "SELECT StudentId, Gender FROM student";
    $gender_result = mysqli_query($conn, $gender_sql);
    $genders = [];
    if ($gender_result) {
        while ($row = mysqli_fetch_assoc($gender_result)) {
            $genders[$row['StudentId']] = strtolower($row['Gender']);
        }
    }

    $sql = "INSERT INTO internmark (StudentId, SubjectId, AttendanceMark) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            AttendanceMark = VALUES(AttendanceMark)";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        redirect_back('Database statement preparation failed for attendance.', $courseid, $sem, $subjectcode);
    }

    foreach ($_POST['attendance'] as $studentId => $daysPresent) {
        $studentId = htmlspecialchars($studentId);
        $totalDays = (int) ($_POST['total_days'][$studentId] ?? 0);
        $daysPresent = (int) $daysPresent;

        if ($totalDays <= 0 || $daysPresent < 0 || $daysPresent > $totalDays) continue;

        $gender = $genders[$studentId] ?? null;
        if ($gender === null) continue;

        $percentage = ($daysPresent / $totalDays) * 100;
        if ($gender === 'female') $percentage += 2;

        $attendance_mark = 0;
        if ($percentage >= 90) $attendance_mark = 5;
        elseif ($percentage >= 85) $attendance_mark = 4;
        elseif ($percentage >= 80) $attendance_mark = 3;
        elseif ($percentage >= 76) $attendance_mark = 2;
        elseif ($percentage >= 75) $attendance_mark = 1;

        mysqli_stmt_bind_param($stmt, 'ssi', $studentId, $subjectcode, $attendance_mark);
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Attendance update failed for Student $studentId: " . mysqli_stmt_error($stmt));
        }
    }

    mysqli_stmt_close($stmt);
    redirect_back('Attendance updated successfully!', $courseid, $sem, $subjectcode);
}



// --- Fallback ---
redirect_back('Invalid form submission parameters.', $courseid, $sem, $subjectcode);
?>
