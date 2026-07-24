<?php
include('db.php');

// --- SECURE INPUT HANDLING ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseid = filter_var($_POST['courseid'], FILTER_SANITIZE_STRING);
    $sem = filter_var($_POST['sem'], FILTER_SANITIZE_STRING);
    $subjectcode = filter_var($_POST['subjectcode'], FILTER_SANITIZE_STRING);
} elseif (isset($_GET['courseid'])) {
    $courseid = filter_var($_GET['courseid'], FILTER_SANITIZE_STRING);
    $sem = filter_var($_GET['sem'], FILTER_SANITIZE_STRING);
    $subjectcode = filter_var($_GET['subjectcode'], FILTER_SANITIZE_STRING);
} else {
    echo "Invalid access.";
    exit;
}

// --- FETCH STUDENT DETAILS ---
$student_sql = "SELECT StudentId, StudentName, RollId, StudentEmail, Gender, DOB, Status 
                FROM student WHERE ClassId = ? AND Sem = ?";
$stmt = mysqli_prepare($conn, $student_sql);
mysqli_stmt_bind_param($stmt, 'ss', $courseid, $sem);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// --- FETCH EXISTING MARKS ---
$mark_sql = "SELECT StudentId, 
                    COALESCE(ExamMark,0) AS exam_mark,
                    COALESCE(AttendanceMark,0) AS att_mark
             FROM internmark 
             WHERE SubjectId = ?";
$mark_stmt = mysqli_prepare($conn, $mark_sql);
mysqli_stmt_bind_param($mark_stmt, 's', $subjectcode);
mysqli_stmt_execute($mark_stmt);
$mark_result = mysqli_stmt_get_result($mark_stmt);

$student_marks = [];
while ($row = mysqli_fetch_assoc($mark_result)) {
    $student_marks[$row['StudentId']] = [
        'exam_mark' => $row['exam_mark'],
        'att_mark' => $row['att_mark']
    ];
}
mysqli_stmt_close($mark_stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students in Course</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7fb;
            margin: 0;
        }
        header {
            background-color: #3498db;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .back-btn {
            background-color: white;
            color: #3498db;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            color: #3498db;
            text-align: center;
        }
        .top-buttons {
            text-align: right;
            margin-bottom: 15px;
        }
        .top-buttons button {
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            background-color: #27ae60;
            cursor: pointer;
            margin-left: 10px;
        }
        .top-buttons button.attendance {
            background-color: #f39c12;
        }
        #attendance-header {
            display: none;
            text-align: right;
            margin-bottom: 15px;
        }
        #attendance-header input {
            padding: 6px;
            width: 100px;
            margin-left: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        input[type='number'] {
            width: 80px;
            padding: 5px;
        }
        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }
        .save-marks-btn {
            background-color: #27ae60;
        }
        .save-att-btn {
            background-color: #f39c12;
        }
    </style>
</head>
<body>

<header>
    <h1>Students in Course</h1>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
</header>

<div class="container">
    <h2>Course: <?php echo htmlspecialchars($courseid); ?> | Sem: <?php echo htmlspecialchars($sem); ?></h2>

    <div class="top-buttons">
        <button onclick="showMode('marks')">Add Marks</button>
        <button class="attendance" onclick="showMode('attendance')">Add Attendance</button>
    </div>

    <div id="attendance-header">
        <label><strong>Total Working Days:</strong></label>
        <input type="number" id="global_total_days" min="1" placeholder="e.g. 30">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll No</th>
                <th>Email</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Status</th>
                <th>Internal (/5)</th>
                <th>Attendance (/5)</th>
                <th class="marks-col">Internal 1</th>
                <th class="marks-col">Internal 2</th>
                <th class="attendance-col">Days Present</th>
                <th class="attendance-col">Total Days</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): 
            $studentId = htmlspecialchars($row['StudentId']);
            $marks = $student_marks[$studentId] ?? ['exam_mark' => 0, 'att_mark' => 0];
        ?>
            <tr>
                <td><?= $studentId ?></td>
                <td><?= htmlspecialchars($row['StudentName']) ?></td>
                <td><?= htmlspecialchars($row['RollId']) ?></td>
                <td><?= htmlspecialchars($row['StudentEmail']) ?></td>
                <td><?= htmlspecialchars($row['Gender']) ?></td>
                <td><?= htmlspecialchars($row['DOB']) ?></td>
                <td><?= htmlspecialchars($row['Status']) ?></td>
                <td><strong><?= number_format($marks['exam_mark'], 2) ?></strong></td>
                <td><strong><?= $marks['att_mark'] ?></strong></td>

                <!-- Marks + Attendance forms (same row) -->
                <td class="marks-col">
                    <form method="POST" action="batch_update.php" id="form_<?= $studentId ?>">
                        <input type="hidden" name="subjectcode" value="<?= htmlspecialchars($subjectcode) ?>">
                        <input type="hidden" name="courseid" value="<?= htmlspecialchars($courseid) ?>">
                        <input type="hidden" name="sem" value="<?= htmlspecialchars($sem) ?>">

                        <input type="hidden" name="submit_marks" value="1">
                        <input type="number" name="internal1[<?= $studentId ?>]" min="0" max="40" placeholder="Int 1">
                </td>
                <td class="marks-col">
                        <input type="number" name="internal2[<?= $studentId ?>]" min="0" max="40" placeholder="Int 2">
                </td>

                <td class="attendance-col">
                        <input type="hidden" name="submit_attendance" value="1">
                        <input type="hidden" name="total_days[<?= $studentId ?>]" id="total_days_<?= $studentId ?>" value="0">
                        <input type="number" name="attendance[<?= $studentId ?>]" min="0" placeholder="Present">
                </td>
                <td class="attendance-col">
                        <input type="number" class="total-days" value="0" onchange="updateTotalDays('<?= $studentId ?>', this.value)">
                </td>

                <td>
                    <button type="submit" class="save-marks-btn marks-col">Save Marks</button>
                    <button type="submit" class="save-att-btn attendance-col">Save Attendance</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<footer style="text-align:center; margin-top:30px; background:#3498db; color:white; padding:10px;">
    Powered by Edutrack © 2025
</footer>

<script>
function showMode(mode) {
    const marksCols = document.querySelectorAll('.marks-col');
    const attCols = document.querySelectorAll('.attendance-col');
    const attHeader = document.getElementById('attendance-header');

    if (mode === 'marks') {
        marksCols.forEach(el => el.style.display = 'table-cell');
        attCols.forEach(el => el.style.display = 'none');
        attHeader.style.display = 'none';
    } else if (mode === 'attendance') {
        marksCols.forEach(el => el.style.display = 'none');
        attCols.forEach(el => el.style.display = 'table-cell');
        attHeader.style.display = 'block';
    }
}

// Copy total working days globally
document.getElementById('global_total_days').addEventListener('input', function() {
    const value = this.value;
    document.querySelectorAll('.total-days').forEach(el => {
        el.value = value;
    });
    document.querySelectorAll('input[id^="total_days_"]').forEach(el => {
        el.value = value;
    });
});

document.addEventListener('DOMContentLoaded', () => {
    showMode('marks');
});

function updateTotalDays(id, value) {
    document.getElementById('total_days_' + id).value = value;
}
</script>

</body>
</html>
