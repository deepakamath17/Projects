<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $lastdate = $_POST['lastdate'];
    $courseid = $_POST['courseid'];
    $sem = $_POST['sem'];
    $subjectcode = $_POST['subjectcode'];
    $status = $_POST['status'];

    $sql = "INSERT INTO assignments (title, description, lastdate, courseid, sem, subjectcode, status)
            VALUES ('$title', '$description', '$lastdate', '$courseid', '$sem', '$subjectcode', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Assignment uploaded successfully'); window.location.href='faculty_subjects.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error uploading assignment');</script>";
    }
} else {
    if (!isset($_POST['courseid']) || !isset($_POST['sem']) || !isset($_POST['subjectcode'])) {
        echo "Invalid access.";
        exit;
    }
    $courseid = $_POST['courseid'];
    $sem = $_POST['sem'];
    $subjectcode = $_POST['subjectcode'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Assignment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f7fb;
            color: #2c3e50;
        }

        /* Header */
        header {
            background-color: #3498db;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { margin: 0; font-size: 20px; }
        .back-btn {
            background: white;
            color: #3498db;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .back-btn:hover { background: #e0e0e0; }

        /* Container */
        .container {
            max-width: 500px;
            background: white;
            margin: 30px auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #04121cff;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #555;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        textarea { resize: vertical; height: 100px; }

        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 18px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover { background-color: #2980b9; }

        /* Footer */
        footer {
            text-align: center;
            padding: 12px;
            background-color: #3498db;
            color: white;
            margin-top: 70px;
        }
    </style>
</head>
<body>

<header>
    <h1>Upload Assignment</h1>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
</header>

<div class="container">
    <h2>Subject: <?php echo htmlspecialchars($subjectcode); ?></h2>
    <form method="POST">
        <input type="hidden" name="courseid" value="<?php echo htmlspecialchars($courseid); ?>">
        <input type="hidden" name="sem" value="<?php echo htmlspecialchars($sem); ?>">
        <input type="hidden" name="subjectcode" value="<?php echo htmlspecialchars($subjectcode); ?>">

        <label>Assignment Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Last Date to Submit:</label>
        <input type="date" name="lastdate" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select>

        <button type="submit">Submit Assignment</button>
    </form>
</div>

<footer>
    Powered by Edutrack © 2025
</footer>

</body>
</html>
