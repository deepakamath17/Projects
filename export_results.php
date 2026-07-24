<?php
include('db.php');

$subjectid = isset($_GET['subjectid']) ? $_GET['subjectid'] : null;
if (!$subjectid) {
    die("Subject not specified");
}

// Get subject info
$subInfo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT subjectname, subjectcode, courseid, sem FROM subjects WHERE id = '$subjectid'"));
$subjectName = $subInfo['subjectname'];
$subjectCode = $subInfo['subjectcode'];
$courseid    = (int)$subInfo['courseid'];
$sem         = (int)$subInfo['sem'];

// Fetch results
$query = "
SELECT st.StudentId, st.StudentName, st.RollId,
       i.ExamMark, i.AttendanceMark, i.AssignmentMark
FROM student st
JOIN subjects sub
     ON st.ClassId = sub.courseid AND st.Sem = sub.sem
LEFT JOIN internmark i
     ON i.StudentId = st.StudentId AND i.SubjectId = sub.subjectcode
WHERE sub.id = '$subjectid'
ORDER BY st.StudentName ASC
";

$result = mysqli_query($conn, $query);

// Send headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Results_'.$subjectCode.'.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Write header row
fputcsv($output, ['Student Name', 'Roll No', 'Exam Mark', 'Attendance Mark', 'Assignment Mark', 'Total']);

// Write data
while ($row = mysqli_fetch_assoc($result)) {
    $exam   = $row['ExamMark'] ?? 0;
    $att    = $row['AttendanceMark'] ?? 0;
    $assign = $row['AssignmentMark'] ?? 0;
    $total  = $exam + $att + $assign;

    fputcsv($output, [
        $row['StudentName'],
        $row['RollId'],
        $exam,
        $att,
        $assign,
        $total
    ]);
}

fclose($output);
exit;
?>
