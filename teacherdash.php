<?php
session_start();
include('db.php');

$facultyId   = $_SESSION['teacherid']   ?? null;
$teacherName = $_SESSION['teachername'] ?? 'Teacher';

if (!$facultyId) { 
    header("Location: login.php"); 
    exit(); 
}

// Upcoming deadlines
$q = "SELECT a.title,a.description,a.lastdate,s.subjectname,s.courseid,s.sem,s.subjectcode 
      FROM assignments a 
      JOIN subjects s ON a.subjectcode=s.subjectcode 
      WHERE s.facultyid='$facultyId' AND a.lastdate>=CURDATE() 
      ORDER BY a.lastdate ASC LIMIT 10";
$res = mysqli_query($conn,$q);

// Pending grading
$pendingQ = "SELECT asub.id, asub.assignment_id, asub.student_id, asub.submission_date, 
                    s.subjectname, s.subjectcode, a.title
             FROM assignment_submissions asub
             JOIN assignments a ON asub.assignment_id = a.id
             JOIN subjects s ON a.subjectcode = s.subjectcode
             WHERE s.facultyid = '$facultyId' 
               AND (asub.status != 'graded' OR asub.status IS NULL)
             ORDER BY asub.submission_date DESC LIMIT 10";
$pendingRes = mysqli_query($conn,$pendingQ);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Teacher Dashboard</title>
  <style>
    body{margin:0;font-family:Segoe UI,Arial;background:#f4f6fc;display:flex;}

    /* Sidebar */
    .sidebar{
      width:250px;background:#1f2937;color:#fff;height:100vh;position:fixed;
      display:flex;flex-direction:column;font-size:16px;overflow:hidden;
    }
    .sidebar h2{ text-align:center; margin:25px 0; font-size:24px; font-weight:700; color:#60a5fa; }
    .sidebar a, .sidebar button{
      display:flex;
      align-items:center;
      justify-content:flex-start;
      gap:12px;
      padding:15px 22px;
      color:#e5e7eb;
      text-decoration:none;
      font-size:16px;
      font-weight:500;
      transition:all 0.3s;
      border:none;
      background:none;
      width:100%;
      text-align:left;
      cursor:pointer;
    }
    .sidebar a:hover, .sidebar button:hover, .sidebar a.active{
      background:#374151;color:#fff;border-left:4px solid #60a5fa;
    }
    .sidebar button i.fa-caret-down{ margin-left:auto; transition:transform 0.3s; }
    .sidebar button.active i.fa-caret-down{ transform:rotate(-90deg); }

    /* Dropdown */
    .subject-dropdown {
      max-height: 0;
      overflow: hidden;
      flex-direction: column;
      background: #2d3748;
      transition: max-height 0.3s ease;
    }
    .subject-dropdown.open {
      max-height: 500px;
    }
    .subject-dropdown form{ margin:0; }
    .subject-dropdown button{
      padding:12px 40px;
      font-size:14px;
      color:#d1d5db;
      width:100%;
      text-align:left;
      display:flex;
      align-items:center;
      gap:14px;
    }
    .subject-dropdown button:hover{ background:#374151;color:#fff; }

    .sidebar-footer{ margin-top:auto; }
    .sidebar-footer a{ border-top:1px solid #374151; }

    /* Content */
    .content{ margin-left:250px; flex:1; display:flex; flex-direction:column; padding:20px; }
    .header{ background:#fff; padding:20px 30px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); margin-bottom:30px; display:flex; justify-content:space-between; align-items:center; }
    .header h1{ margin:0; font-size:28px; color:#1e40af; }
    .header p{ margin:5px 0 0 0; font-size:16px; color:#475569; }
    .profile-btn { background:#4f46e5;color:#fff;border:none;padding:10px 18px;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;transition:0.3s;text-decoration:none; }
    .profile-btn i { font-size:20px; }
    .profile-btn:hover { background:#4338ca; }

    /* Dashboard Layout */
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
      gap: 25px;
      width: 100%;
    }
    .widget{ background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
    .widget h3{ margin:0 0 20px; font-size:20px; border-bottom:2px solid #4f46e5; padding-bottom:8px; color:#1f2937; display:flex; align-items:center; gap:10px; }
    .empty { color:#6b7280; font-style:italic; }

    /* Table Styles */
    .data-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }
    .data-table th {
      background: #f3f4f6;
      text-align: left;
      padding: 10px;
      font-weight: 600;
      border-bottom: 2px solid #e5e7eb;
    }
    .data-table td {
      padding: 10px;
      border-bottom: 1px solid #f1f1f1;
    }
    .data-table tr:hover { background:#f9fafb; }

    .action-btn {
      background: #4f46e5;
      color: #fff;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: background 0.3s;
    }
    .action-btn:hover { background:#4338ca; }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
  <a href="teacherdash.php" class="active"><i class="fas fa-home"></i> <span>Home</span></a>

  <!-- My Subjects Dropdown -->
  <?php
  $subQuery = "SELECT subjectcode, subjectname, courseid, sem FROM subjects WHERE facultyid='$facultyId'";
  $subRes = mysqli_query($conn, $subQuery);
  if(mysqli_num_rows($subRes) > 0){
    while($sub = mysqli_fetch_assoc($subRes)){
      $subId = "sub_".md5($sub['subjectcode']); 
      echo "<button onclick=\"toggleSubject('$subId', this)\">
              <i class='fas fa-book'></i> {$sub['subjectname']} ({$sub['subjectcode']})
              <i class='fas fa-caret-down'></i>
            </button>";
      echo "<div class='subject-dropdown' id='$subId'>";
      $hiddenInputs = "
        <input type='hidden' name='courseid' value='{$sub['courseid']}'>
        <input type='hidden' name='sem' value='{$sub['sem']}'>
        <input type='hidden' name='subjectcode' value='{$sub['subjectcode']}'>
        <input type='hidden' name='subjectname' value=\"".htmlspecialchars($sub['subjectname'])."\">
      ";
      echo "<form method='POST' action='view_students.php'>$hiddenInputs<button type='submit'><i class='fas fa-user-graduate'></i> View Students</button></form>";
      echo "<form method='POST' action='upload_assignment.php'>$hiddenInputs<button type='submit'><i class='fas fa-edit'></i> Create Assignment</button></form>";
      echo "<form method='POST' action='view_assignments.php'>$hiddenInputs<button type='submit'><i class='fas fa-file-alt'></i> View Assignments</button></form>";
      echo "<form method='POST' action='share_materials.php'>$hiddenInputs<button type='submit'><i class='fas fa-folder'></i> Share Materials</button></form>";
      echo "<form method='POST' action='view_reports.php'>$hiddenInputs<button type='submit'><i class='fas fa-chart-bar'></i> View Reports</button></form>";
      echo "</div>";
    }
  } else {
    echo "<p style='padding:10px 20px; color:#9ca3af;'>No subjects assigned</p>";
  }
  ?>

  <div class="sidebar-footer">
  
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
  </div>
</div>

<div class="content">
  <div class="header">
    <div>
        <h1>Welcome to EduTrack</h1>
        <p>Empowering education, shaping bright futures.</p>
    </div>
  <a href="teacher_profile.php" class="profile-btn"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($teacherName); ?></a>
  </div>

  <div class="dashboard-grid">
    <!-- Upcoming Deadlines -->
    <div class="widget">
      <h3><i class="fas fa-calendar-alt"></i> Upcoming Deadlines</h3>
      <?php if(mysqli_num_rows($res)>0){ ?>
        <table class="data-table">
          <thead>
            <tr>
              <th>Title</th>
              <th>Subject</th>
              <th>Course/Sem</th>
              <th>Due Date</th>
            </tr>
          </thead>
          <tbody>
          <?php while($r=mysqli_fetch_assoc($res)){ ?>
            <tr>
              <td><?php echo htmlspecialchars($r['title']); ?></td>
              <td><?php echo htmlspecialchars($r['subjectname']); ?> (<?php echo $r['subjectcode']; ?>)</td>
              <td><?php echo $r['courseid']; ?> / <?php echo $r['sem']; ?></td>
              <td><?php echo $r['lastdate']; ?></td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      <?php } else { echo "<p class='empty'>No upcoming deadlines</p>"; } ?>
    </div>

    <!-- Pending Grading -->
    <div class="widget">
      <h3><i class="fas fa-tasks"></i> Pending Grading</h3>
      <?php if(mysqli_num_rows($pendingRes)>0){ ?>
        <table class="data-table">
          <thead>
            <tr>
              <th>Assignment</th>
              <th>Subject</th>
              <th>Student</th>
              <th>Submitted</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php while($p=mysqli_fetch_assoc($pendingRes)){ 
              $gradingLink = "grade_assignment.php?submission_id={$p['id']}"; ?>
            <tr>
              <td><?php echo htmlspecialchars($p['title']); ?></td>
              <td><?php echo htmlspecialchars($p['subjectname']); ?> (<?php echo $p['subjectcode']; ?>)</td>
              <td><?php echo $p['student_id']; ?></td>
              <td><?php echo $p['submission_date']; ?></td>
              <td><a href="<?php echo $gradingLink; ?>" class="action-btn">Grade</a></td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      <?php } else { echo "<p class='empty'>No pending grading</p>"; } ?>
    </div>
  </div>
</div>

<script>
function toggleSubject(id, btn) {
  const el = document.getElementById(id);
  const isOpen = el.classList.contains("open");
  document.querySelectorAll(".subject-dropdown").forEach(s => s.classList.remove("open"));
  document.querySelectorAll(".sidebar button").forEach(b => b.classList.remove("active"));
  if (!isOpen) { el.classList.add("open"); btn.classList.add("active"); }
}
</script>

</body>
</html>
