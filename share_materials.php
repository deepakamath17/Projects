<?php
session_start();
include('db.php');

if (!isset($_SESSION['teacherid'])) {
    header("Location: login.php");
    exit();
}

$courseid = $_POST['courseid'];
$sem = $_POST['sem'];
$subjectcode = $_POST['subjectcode'];
$teacherid = $_SESSION['teacherid'];

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['material'])) {
    $fileName = $_FILES['material']['name'];
    $fileTmp = $_FILES['material']['tmp_name'];
    $uploadDir = "uploads/materials/";

    // Create directory if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filePath = $uploadDir . time() . "_" . basename($fileName);

    if (move_uploaded_file($fileTmp, $filePath)) {
        $sql = "INSERT INTO shared_materials (courseid, sem, subjectcode, filename, filepath, uploaded_by) 
                VALUES ('$courseid', '$sem', '$subjectcode', '$fileName', '$filePath', '$teacherid')";
        mysqli_query($conn, $sql);

        $msg = "Material uploaded successfully!";
    } else {
        $msg = "Error uploading file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Share Materials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f7fb;
            color: #2c3e50;
        }

        /* Header */
        header {
            background: #3498db;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        input[type="file"] { margin: 15px 0; }
        button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #2980b9; }

        .message {
            margin-top: 15px;
            font-weight: bold;
            color: green;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 12px;
            background-color: #3498db;
            color: white;
            margin-top: 450px;
        }
    </style>
</head>
<body>

<header>
    <h1>Share Materials</h1>
    <a href="javascript:history.back()" class="back-btn">← Back</a>
</header>

<div class="container">
    <p>Upload notes, slides, or reference materials for students.</p>

    <?php if (isset($msg)) echo "<div class='message'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="courseid" value="<?php echo $courseid; ?>">
        <input type="hidden" name="sem" value="<?php echo $sem; ?>">
        <input type="hidden" name="subjectcode" value="<?php echo $subjectcode; ?>">

        <input type="file" name="material" required><br>
        <button type="submit">Upload</button>
    </form>
</div>

<footer>
    Powered by Edutrack © 2025
</footer>

</body>
</html>
