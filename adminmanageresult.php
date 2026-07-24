<?php
include('db.php');

// ---------------------------------------------------------------------
// Safe getters (avoid undefined notices + basic sanitization as integers)
// ---------------------------------------------------------------------
$deptid    = isset($_GET['deptid'])    ? (int)$_GET['deptid']    : null;
$courseid  = isset($_GET['courseid'])  ? (int)$_GET['courseid']  : null;
$subjectid = isset($_GET['subjectid']) ? (int)$subjectid = $_GET['subjectid'] : null;

// If a needed id is missing (e.g., direct link), fetch it from DB
if ($courseid && !$deptid) {
    $q = mysqli_query($conn, "SELECT deptid FROM course WHERE courseid = $courseid");
    if ($q && $row = mysqli_fetch_assoc($q)) $deptid = (int)$row['deptid'];
}
if ($subjectid && !$courseid) {
    $q = mysqli_query($conn, "SELECT courseid FROM subjects WHERE id = $subjectid");
    if ($q && $row = mysqli_fetch_assoc($q)) $courseid = (int)$row['courseid'];
    if ($courseid && !$deptid) {
        $q2 = mysqli_query($conn, "SELECT deptid FROM course WHERE courseid = $courseid");
        if ($q2 && $r2 = mysqli_fetch_assoc($q2)) $deptid = (int)$r2['deptid'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Results - EduTracker</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif}
body{background:#f0f4f8;color:#1e293b;display:flex}
.navbar{width:230px;min-height:100vh;background:#1e293b;padding-top:20px;position:fixed}
.navbar a{display:flex;align-items:center;gap:12px;padding:12px 18px;color:#e2e8f0;text-decoration:none;transition:.2s;border-left:4px solid transparent}
.navbar a:hover{background:#334155;border-left-color:#3b82f6}
.content{margin-left:230px;padding:30px;flex:1}
.topbar{background:#fff;padding:15px 20px;border-radius:10px;margin-bottom:25px;box-shadow:0 2px 6px rgba(0,0,0,.08);display:flex;justify-content:space-between;align-items:center}
.topbar h2{font-size:20px;color:#1e40af}
h2{margin-bottom:15px;color:#1e293b}
table{width:100%;border-collapse:collapse;margin:20px 0;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 6px rgba(0,0,0,.08)}
th,td{padding:12px;border:1px solid #ddd;text-align:left}
th{background:#1e40af;color:#fff}
a.button{padding:6px 12px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;font-size:14px}
a.button:hover{background:#1e3a8a}
.actions{display:flex;gap:10px;flex-wrap:wrap}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="navbar">
  <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
  <a href="managedept.php"><i class="fas fa-building"></i> Manage Departments</a>
  <a href="managecourse.php"><i class="fas fa-book"></i> Manage Courses</a>
  <a href="manageteacher.php"><i class="fas fa-chalkboard-teacher"></i> Manage Faculty</a>
  <a href="managesubject.php"><i class="fas fa-book-open"></i> Manage Subjects</a>
  <a href="managestudent.php"><i class="fas fa-user-graduate"></i> Manage Students</a>
  <a href="adminmanageresult.php" style="background:#334155;border-left-color:#3b82f6"><i class="fas fa-book-open"></i> Manage Result</a>
  <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">
  <div class="topbar"><h2>Manage Results</h2><div><i class="fas fa-user-circle"></i> Admin</div></div>

  <?php
  // Step 1: Department listing
  if (!$deptid && !$courseid && !$subjectid) {
      echo "<h2>Departments</h2>";
      $deptQuery = mysqli_query($conn, "SELECT * FROM department ORDER BY deptid DESC");
      echo "<table><tr><th>Department Name</th><th>Action</th></tr>";
      while ($dept = mysqli_fetch_assoc($deptQuery)) {
          $dId = (int)$dept['deptid'];
          echo "<tr>
                  <td>".htmlspecialchars($dept['deptname'])."</td>
                  <td class='actions'>
                    <a class='button' href='adminmanageresult.php?deptid=$dId'>View Courses</a>
                  </td>
                </tr>";
      }
      echo "</table>";
  }

  // Step 2: Courses under a Department (with sem from subjects)
  if ($deptid && !$courseid && !$subjectid) {
      echo "<h2>Courses</h2>";
      $courseQuery = mysqli_query($conn, "SELECT * FROM course WHERE deptid = $deptid");
      echo "<table><tr><th>Course Name</th><th>Sem</th><th>Action</th></tr>";
      while ($course = mysqli_fetch_assoc($courseQuery)) {
          $cId = (int)$course['courseid'];

          // Get distinct sem values from the subjects table
          $semQuery = mysqli_query($conn, "SELECT DISTINCT sem FROM subjects WHERE courseid = $cId ORDER BY sem ASC");
          $semList = [];
          while ($s = mysqli_fetch_assoc($semQuery)) {
              $semList[] = htmlspecialchars($s['sem']);
          }
          $semDisplay = $semList ? implode(', ', $semList) : 'N/A';

          echo "<tr>
                  <td>".htmlspecialchars($course['coursename'])."</td>
                  <td>$semDisplay</td>
                  <td class='actions'>
                    <a class='button' href='adminmanageresult.php?deptid=$deptid&courseid=$cId'>View Subjects</a>
                  </td>
                </tr>";
      }
      echo "</table>";
      echo "<div class='actions'><a class='button' href='adminmanageresult.php'>⬅ Back to Departments</a></div>";
  }

    // Step 3: Subjects & Faculty list (with semester filter)
  if ($courseid && !$subjectid) {

      // Fetch all semesters available for this course
      $semQuery = mysqli_query($conn, "SELECT DISTINCT sem FROM subjects WHERE courseid = $courseid ORDER BY sem ASC");
      $selectedSem = isset($_GET['sem']) ? (int)$_GET['sem'] : 0;

      echo "<h2>Subjects & Faculty</h2>";

      // Semester filter dropdown
      echo "<form method='get' style='margin-bottom:15px;'>
              <input type='hidden' name='deptid' value='$deptid'>
              <input type='hidden' name='courseid' value='$courseid'>
              <label for='sem'>Select Semester:</label>
              <select name='sem' id='sem' onchange='this.form.submit()'>
                <option value='0'>-- All Semesters --</option>";
      while ($s = mysqli_fetch_assoc($semQuery)) {
          $semVal = (int)$s['sem'];
          $sel = ($semVal == $selectedSem) ? "selected" : "";
          echo "<option value='$semVal' $sel>Semester $semVal</option>";
      }
      echo "  </select>
            </form>";

      // Subject query (filtered by selected semester)
      $subQueryStr = "
        SELECT s.*, f.FacultyName 
        FROM subjects s 
        LEFT JOIN faculty f ON s.facultyid = f.Id 
        WHERE s.courseid = $courseid
      ";
      if ($selectedSem > 0) {
          $subQueryStr .= " AND s.sem = $selectedSem";
      }

      $subQuery = mysqli_query($conn, $subQueryStr);

      echo "<table><tr><th>Subject</th><th>Code</th><th>Semester</th><th>Faculty</th><th>Action</th></tr>";

      if (mysqli_num_rows($subQuery) > 0) {
          while ($sub = mysqli_fetch_assoc($subQuery)) {
              $sId = (int)$sub['id'];
              echo "<tr>
                      <td>".htmlspecialchars($sub['subjectname'])."</td>
                      <td>".htmlspecialchars($sub['subjectcode'])."</td>
                      <td>".htmlspecialchars($sub['sem'])."</td>
                      <td>".htmlspecialchars($sub['FacultyName'])."</td>
                      <td class='actions'>
                        <a class='button' href='adminmanageresult.php?deptid=$deptid&courseid=$courseid&subjectid=$sId'>View Results</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='5' style='text-align:center;'>No subjects found for the selected semester.</td></tr>";
      }

      echo "</table>";
      echo "<div class='actions'><a class='button' href='adminmanageresult.php?deptid=$deptid'>⬅ Back to Courses</a></div>";
  }


  // Step 4: Student Results
  if ($subjectid) {
      echo "<div class='actions'>
          <a class='button' href='export_results.php?subjectid=$subjectid'>⬇ Download CSV</a>
        </div>";

      echo "<h2>Student Results</h2>";

      // Get subject's Course + Sem
      $subInfo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT courseid, sem FROM subjects WHERE id = $subjectid"));
      $courseid = (int)$subInfo['courseid'];
      $sem      = (int)$subInfo['sem'];

      $resultQuery = mysqli_query($conn, "
      SELECT st.StudentId, st.StudentName, st.RollId,
             i.ExamMark, i.AttendanceMark, i.AssignmentMark
      FROM student st
      JOIN subjects sub
           ON st.ClassId = sub.courseid AND st.Sem = sub.sem
      LEFT JOIN internmark i
           ON i.StudentId = st.StudentId AND i.SubjectId = sub.subjectcode
      WHERE sub.id = '$subjectid'
      ORDER BY st.StudentName ASC
      ");

      echo "<table><tr>
              <th>Student Name</th>
              <th>Roll No</th>
              <th>Exam Mark</th>
              <th>Attendance Mark</th>
              <th>Assignment Mark</th>
              <th>Total</th>
            </tr>";
while ($res = mysqli_fetch_assoc($resultQuery)) {
    $exam   = ($res['ExamMark'] !== null && $res['ExamMark'] !== '') ? $res['ExamMark'] : 'Not Awarded';
    $att    = ($res['AttendanceMark'] !== null && $res['AttendanceMark'] !== '') ? $res['AttendanceMark'] : 'Not Awarded';
    $assign = ($res['AssignmentMark'] !== null && $res['AssignmentMark'] !== '') ? $res['AssignmentMark'] : 'Not Awarded';

    // Calculate total only if all marks are numeric
    if (is_numeric($exam) || is_numeric($att) || is_numeric($assign)) {
        $total = ((is_numeric($exam)?$exam:0) + (is_numeric($att)?$att:0) + (is_numeric($assign)?$assign:0));
    } else {
        $total = 'Not Awarded';
    }

    echo "<tr>
            <td>".htmlspecialchars($res['StudentName'])."</td>
            <td>".htmlspecialchars($res['RollId'])."</td>
            <td>$exam</td>
            <td>$att</td>
            <td>$assign</td>
            <td><b>$total</b></td>
          </tr>";
}

      echo "</table>";

      echo "<div class='actions'>
              <a class='button' href='adminmanageresult.php?deptid=$deptid&courseid=$courseid'>⬅ Back to Subjects</a>
              <a class='button' href='adminmanageresult.php?deptid=$deptid'>⬅ Back to Courses</a>
              <a class='button' href='adminmanageresult.php'>⬅ Back to Departments</a>
            </div>";
  }
  ?>
</div>
</body>
</html>
