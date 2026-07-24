<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    // File upload handling
    $title = $_POST['title'];
    $description = $_POST['description'];
    $courseid = $_POST['courseid'];
    $sem = $_POST['sem'];
    $subjectcode = $_POST['subjectcode'];
    $status = $_POST['status'];

    // File upload check
    if (isset($_FILES['material_file']) && $_FILES['material_file']['error'] === 0) {
        $file_name = $_FILES['material_file']['name'];
        $file_tmp = $_FILES['material_file']['tmp_name'];
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

        // Allowed file types
        $allowed_ext = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'png', 'txt'];
        if (!in_array(strtolower($file_ext), $allowed_ext)) {
            echo "<script>alert('Invalid file type!'); window.history.back();</script>";
            exit;
        }

        // Unique file name
        $new_file_name = time() . "_" . basename($file_name);
        $upload_path = "uploads/" . $new_file_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            // Save to course_material_uploads table
            $sql = "INSERT INTO course_material_uploads (title, description, file_path, courseid, sem, subjectcode, status)
                    VALUES ('$title', '$description', '$upload_path', '$courseid', '$sem', '$subjectcode', '$status')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Course material uploaded successfully'); window.location.href='faculty_subjects.php';</script>";
                exit;
            } else {
                echo "<script>alert('Database error: Unable to save course material');</script>";
            }
        } else {
            echo "<script>alert('Error uploading file');</script>";
        }
    } else {
        echo "<script>alert('Please select a file to upload');</script>";
    }
} else {
    // Coming from previous page with subject info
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
    <title>Upload Course Material</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .navbar {
            background-color: #333;
            overflow: hidden;
            padding: 0 20px;
        }
        .navbar a {
            float: left;
            color: #f2f2f2;
            padding: 14px 16px;
            text-decoration: none;
            font-weight: bold;
        }
        .navbar a:hover {
            background-color: #575757;
        }
        .container {
            width: 50%;
            margin: 40px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
        }
        h2 {
            background-color: #ddd;
            margin: 0;
            padding: 20px;
            border-bottom: 1px solid #ccc;
        }
        label, input, textarea, select {
            display: block;
            width: 100%;
            margin: 10px 0;
        }
        textarea { resize: vertical; height: 100px; }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background-color: #2980b9; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="teacherdash.php">Dashboard</a>
    <a href="faculty_subjects.php">My Subjects</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Upload Course Material for Subject: <?php echo htmlspecialchars($subjectcode); ?></h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="courseid" value="<?php echo htmlspecialchars($courseid); ?>">
        <input type="hidden" name="sem" value="<?php echo htmlspecialchars($sem); ?>">
        <input type="hidden" name="subjectcode" value="<?php echo htmlspecialchars($subjectcode); ?>">

        <label>Material Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Select File:</label>
        <input type="file" name="material_file" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="open">Open</option>
            <option value="closed">Closed</option>
        </select>

        <button type="submit">Upload Material</button>
    </form>
</div>

</body>
</html>
