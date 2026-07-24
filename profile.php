<?php
session_start();
include("db.php");

if (!isset($_SESSION['studentid'])) {
    header("Location: login.php");
    exit();
}

$studentid = $_SESSION['studentid'];

// Fetch student details
$query = "SELECT * FROM student WHERE StudentId = '$studentid'";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found!");
}

$success = "";
$error = "";

// Handle update form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['StudentName'];
    $rollid = $_POST['RollId'];
    $email = $_POST['StudentEmail'];
    $gender = $_POST['Gender'];
    $dob = $_POST['DOB'];
    $classid = $_POST['ClassId'];
    $sem = $_POST['Sem'];
    $password = $_POST['password'];

    $oldEmail = $student['StudentEmail']; // store old email for login update

    // Update student table
    $updateStudent = "UPDATE student 
                      SET StudentName='$name', RollId='$rollid', StudentEmail='$email', 
                          password='$password', Gender='$gender', DOB='$dob', 
                          ClassId='$classid', Sem='$sem', 
                          Updationdate=NOW()
                      WHERE StudentId='$studentid'";
    if (mysqli_query($conn, $updateStudent)) {
        // If email or password changed, update login table too
        if ($oldEmail != $email || $student['password'] != $password) {
            $updateLogin = "UPDATE login SET email='$email', password='$password' WHERE email='$oldEmail'";
            mysqli_query($conn, $updateLogin);
        }

        $success = "Profile updated successfully!";
        // Refresh student data
        $result = mysqli_query($conn, "SELECT * FROM student WHERE StudentId = '$studentid'");
        $student = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating profile: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #f8f9fa;
        }
        
        .main-wrapper {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        /* Header - White with blue text */
        .header {
            background-color: white;
            color: #3498db;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            color: #3498db;
        }
        
        .header p {
            margin: 5px 0 0 0;
            color: #666666;
        }
        
        .profile-btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .profile-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        /* Responsive container */
        .container {
            max-width: 90%;
            width: 100%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        
        /* Media queries for responsive design */
        @media (min-width: 768px) {
            .container {
                max-width: 700px;
            }
        }
        
        @media (max-width: 767px) {
            .main-wrapper {
                margin-left: 0;
                padding: 15px;
            }
            
            .header {
                padding: 15px;
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 15px;
                margin: 15px auto;
            }
        }
        
        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #3498db;
        }
        
        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
            color: #495057;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        
        .submit-btn {
            margin-top: 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 6px;
        }
        
        .success { 
            color: #10b981; 
            background-color: #ecfdf5;
            border: 1px solid #10b981;
        }
        
        .error { 
            color: #ef4444; 
            background-color: #fef2f2;
            border: 1px solid #ef4444;
        }
    </style>
</head>
<body>

<?php include('student_sidebar.php'); ?>

<!-- Wrapper -->
<div class="main-wrapper">
    <!-- Header -->
    <div class="header">
        <div>
            <h1>Student Profile</h1>
            <p>Update your personal information and account details</p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

    <div class="container">
        <?php if ($success) echo "<p class='message success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='message error'>$error</p>"; ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="StudentName" value="<?php echo $student['StudentName']; ?>" required>

            <label>Roll Number</label>
            <input type="text" name="RollId" value="<?php echo $student['RollId']; ?>" required>

            <label>Email</label>
            <input type="email" name="StudentEmail" value="<?php echo $student['StudentEmail']; ?>" required>

            <label>Password</label>
            <input type="text" name="password" value="<?php echo $student['password']; ?>" required>

            <label>Gender</label>
            <select name="Gender" required>
                <option value="male" <?php if($student['Gender']=="male") echo "selected"; ?>>Male</option>
                <option value="female" <?php if($student['Gender']=="female") echo "selected"; ?>>Female</option>
            </select>

            <label>Date of Birth</label>
            <input type="date" name="DOB" value="<?php echo $student['DOB']; ?>">

            <label>Class ID</label>
            <input type="text" name="ClassId" value="<?php echo $student['ClassId']; ?>">

            <label>Semester</label>
            <input type="number" name="Sem" value="<?php echo $student['Sem']; ?>">

            <button type="submit" class="submit-btn">Update Profile</button>
        </form>

        <!-- Back to Dashboard button has been removed as requested -->
    </div>
</div>

</body>
</html>