<?php
session_start();
include('db.php');

// ✅ Check parent session
$email = $_SESSION['email'] ?? null;
if (!$email) {
    echo "<script>alert('Session expired. Please login again.'); window.location.href='login.php';</script>";
    exit();
}

// ✅ Fetch parent details
$stmt = $conn->prepare("SELECT * FROM parent WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$parentResult = $stmt->get_result();
$parent = $parentResult->fetch_assoc();
$stmt->close();

if (!$parent) {
    echo "<script>alert('Parent record not found.'); window.location.href='logout.php';</script>";
    exit();
}

$studentId = $parent['Studentid'] ?? null;
$student = null;
$class = null;
$resultMarks = [];
$upcomingDeadlines = [];

// Determine what to display based on GET parameter
$view = $_GET['view'] ?? 'overview';

if ($studentId) {
    // ✅ Fetch student
    $stmt = $conn->prepare("SELECT * FROM student WHERE StudentId = ?");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $studentResult = $stmt->get_result();
    $student = $studentResult->fetch_assoc();
    $stmt->close();

    if ($student) {
        // ✅ Fetch course/class
        $classId = $student['ClassId'] ?? null;
        if ($classId) {
            $stmt = $conn->prepare("SELECT * FROM course WHERE courseid = ?");
            $stmt->bind_param("i", $classId);
            $stmt->execute();
            $classResult = $stmt->get_result();
            $class = $classResult->fetch_assoc();
            $stmt->close();
        }

        // Fetch marks for results view
        $stmt = $conn->prepare("
            SELECT i.*, s.subjectcode, s.subjectname as subjectname
            FROM internmark i
            JOIN subjects s ON i.SubjectId = s.subjectcode
            WHERE i.StudentId = ?
        ");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $marksResult = $stmt->get_result();
        $resultMarks = $marksResult->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        // Fetch deadlines for deadlines view - CORRECTED QUERY
        $stmt = $conn->prepare("
            SELECT a.title, a.lastdate, s.subjectcode, sub.status, sub.mark
            FROM assignments a
            JOIN subjects s ON a.subjectcode = s.subjectcode
            LEFT JOIN assignment_submissions sub ON sub.assignment_id = a.id AND sub.student_id = ?
            WHERE a.courseid = ? AND a.sem = ?  -- Filter by student's course and semester
            ORDER BY a.lastdate ASC
        ");
        $stmt->bind_param("iis", $studentId, $classId, $student['Sem']);
        $stmt->execute();
        $deadlinesResult = $stmt->get_result();
        $upcomingDeadlines = $deadlinesResult->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

$parentName = $parent['Username'] ?? 'Parent';
$studentName = $student['StudentName'] ?? 'Student';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>
    <style>
        body{ margin:0; font-family:Segoe UI,Arial; background:#f4f6fc; display:flex; }

        /* Sidebar */
        .sidebar{ width:240px; background:#1f2937; color:#fff; height:100vh; position:fixed; top:0; left:0; display:flex; flex-direction:column; font-size:16px; }
        .sidebar h2{ text-align:center; margin:25px 0; font-size:22px; font-weight:700; color:#60a5fa; }
        .sidebar a{ display:flex; align-items:center; gap:12px; padding:15px 22px; color:#e5e7eb; text-decoration:none; font-size:16px; font-weight:500; transition:all 0.3s; border-left:4px solid transparent; }
        .sidebar a:hover, .sidebar a.active{ background:#374151; color:#fff; border-left:4px solid #60a5fa; }

        /* Wrapper for header + content */
        .main-wrapper{ margin-left:240px; width:calc(100% - 240px); display:flex; flex-direction:column; }

        /* Header */
        .header{ background:#fff; padding:20px 30px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); margin:20px; display:flex; justify-content:space-between; align-items:center; }
        .header h1{ margin:0; font-size:24px; color:#1e40af; }
        .header p{ margin:5px 0 0 0; font-size:15px; color:#475569; }

        /* Profile button */
        .profile-btn {
            background-color: #4f46e5;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
            text-decoration: none;
        }
        .profile-btn i { font-size: 20px; }
        .profile-btn:hover { background-color: #4338ca; }

        /* View Options */
        .view-options { display: flex; gap: 10px; margin: 15px; }
        .view-btn { flex: 1; padding: 10px; background: #4f46e5; color: white; border: none; border-radius: 5px; cursor: pointer; text-align: center; }
        .view-btn:hover { background: #4338ca; }
        .view-btn.active { background: #3730a3; }

        /* Main Content */
        .main-content{ padding:20px; }
        .welcome{ font-size:20px; margin-bottom:20px; color:#1f2937; font-weight:600; }

        .card{ background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1); margin-bottom:20px; }
        .card h2{ margin:0 0 15px; font-size:18px; border-bottom:2px solid #4f46e5; padding-bottom:6px; color:#1f2937; }

        .info-item{ padding:8px 0; border-bottom:1px solid #eee; display: flex; justify-content: space-between; }
        .info-item:last-child{ border-bottom:none; }
        .info-label{ font-weight: 600; color: #4b5563; }
        .info-value{ color: #1f2937; }

        .deadline-item{ padding:10px; border-bottom:1px solid #eee; }
        .deadline-item:last-child{ border-bottom:none; }
        .no-data{ color:#888; font-style:italic; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #3498db; color: #fff; }
        .status-badge { font-weight:bold; padding:4px 8px; border-radius:5px; color:#fff; display:inline-block; }
        .pass { background-color:green; }
        .fail { background-color:red; }

        .view-section { display: none; }
        .view-section.active { display: block; }

        /* ✅ Download Button */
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Edu Tracker</h2>
    <a href="parent_dashboard.php" class="active"><i class="fas fa-home"></i> Home</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Wrapper for header + content -->
<div class="main-wrapper">
    <!-- Header -->
    <div class="header">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($parentName); ?> </h1>
            <p>Parent of  <?php echo htmlspecialchars($studentName); ?></p>
        </div>
        <!-- Profile Button -->
        <a href="parent_profile.php" class="profile-btn"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($parentName); ?></a>
    </div>

    <!-- View Options -->
    <div class="view-options">
        <button class="view-btn <?= $view === 'overview' ? 'active' : '' ?>" onclick="showView('overview')">Overview</button>
        <button class="view-btn <?= $view === 'results' ? 'active' : '' ?>" onclick="showView('results')">View Results</button>
        <button class="view-btn <?= $view === 'deadlines' ? 'active' : '' ?>" onclick="showView('deadlines')">View Deadlines</button>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Overview Section -->
        <div class="view-section <?= $view === 'overview' ? 'active' : '' ?>" id="overview-view">
            <div class="welcome">Your Child's Academic Overview</div>
            
            <!-- Student Info -->
            <div class="card">
                <h2><i class="fas fa-graduation-cap"></i> Student Details</h2>
                <?php if ($student): ?>
                    <div class="info-item"><span class="info-label">Name:</span><span class="info-value"><?= htmlspecialchars($student['StudentName'] ?? 'N/A') ?></span></div>
                    <div class="info-item"><span class="info-label">Roll ID:</span><span class="info-value"><?= htmlspecialchars($student['RollId'] ?? 'N/A') ?></span></div>
                    <div class="info-item"><span class="info-label">Email:</span><span class="info-value"><?= htmlspecialchars($student['StudentEmail'] ?? 'N/A') ?></span></div>
                    <div class="info-item"><span class="info-label">Course:</span><span class="info-value"><?= htmlspecialchars($class['coursename'] ?? 'N/A') ?></span></div>
                    <div class="info-item"><span class="info-label">Semester:</span><span class="info-value"><?= htmlspecialchars($student['Sem'] ?? 'N/A') ?></span></div>
                    <div class="info-item"><span class="info-label">Status:</span><span class="info-value"><?= ucfirst(htmlspecialchars($student['Status'] ?? 'N/A')) ?></span></div>
                <?php else: ?>
                    <p class="no-data">No student record linked.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Results Section -->
        <div class="view-section <?= $view === 'results' ? 'active' : '' ?>" id="results-view">
            <div class="welcome">Academic Performance</div>
            
            <div class="card">
                <h2><i class="fas fa-chart-line"></i> Academic Performance</h2>
                <?php if (!empty($resultMarks)): ?>
                    <table>
                        <tr>
                            <th>Subject Name</th>
                            <th>Exam</th>
                            <th>Attendance</th>
                            <th>Assignment</th>
                            <th>Total</th>
                            <th>Result</th>
                        </tr>
                        <?php foreach ($resultMarks as $mark):
                            $exam = (float)($mark['ExamMark'] ?? 0);
                            $att = (float)($mark['AttendanceMark'] ?? 0);
                            $assign = (float)($mark['AssignmentMark'] ?? 0);
                            $total = $exam + $att + $assign;
                            $statusClass = ($total >= 11) ? 'pass' : 'fail';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($mark['subjectname'] ?? 'N/A') ?></td>
                            <td><?= $exam ?></td>
                            <td><?= $att ?></td>
                            <td><?= $assign ?></td>
                            <td><strong><?= $total ?></strong></td>
                            <td><span class="status-badge <?= $statusClass ?>"><?= ($total >= 11) ? 'Pass' : 'Fail' ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>

                    <!-- ✅ Download Button -->
                    <div style="text-align:center; margin-top:15px;">
                        <a href="download_results.php?studentid=<?= urlencode($studentId) ?>" class="download-btn">⬇ Download PDF</a>
                    </div>

                <?php else: ?>
                    <p class="no-data">No performance records found.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Deadlines Section -->
        <div class="view-section <?= $view === 'deadlines' ? 'active' : '' ?>" id="deadlines-view">
            <div class="welcome">Assignment Deadlines</div>
            
            <div class="card">
                <h2><i class="fas fa-calendar-alt"></i> Assignment Deadlines</h2>
                <?php if (!empty($upcomingDeadlines)): ?>
                    <?php foreach ($upcomingDeadlines as $deadline): ?>
                        <div class='deadline-item'>
                            <strong><?= htmlspecialchars($deadline['title']) ?></strong> 
                            (<?= htmlspecialchars($deadline['subjectcode']) ?>) 
                            - Due: <?= htmlspecialchars($deadline['lastdate']) ?>

                            <?php if ($deadline['status'] == 'graded'): ?>
                                <span style='color:green;'> | ✅ Submitted & Graded (Mark: <?= htmlspecialchars($deadline['mark']) ?>)</span>
                            <?php elseif ($deadline['status'] == 'pending'): ?>
                                <span style='color:blue;'> | ✅ Submitted, waiting for grading</span>
                            <?php else: ?>
                                <span style='color:red;'> | ❌ Not Submitted</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class='no-data'>No assignment deadlines found</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function showView(viewName) {
    const url = new URL(window.location);
    url.searchParams.set('view', viewName);
    window.history.replaceState({}, '', url);
    document.querySelectorAll('.view-section').forEach(section => section.classList.remove('active'));
    document.getElementById(viewName + '-view').classList.add('active');
    document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.view-btn[onclick="showView('${viewName}')"]`).classList.add('active');
}
</script>

</body>
</html>