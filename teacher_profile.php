<?php
session_start();
include("db.php");

if (!isset($_SESSION['teacherid'])) {
    header("Location: login.php");
    exit();
}

$teacherid = $_SESSION['teacherid'];

// Fetch teacher details
$query = "SELECT * FROM faculty WHERE Id = '$teacherid'";
$result = mysqli_query($conn, $query);
$teacher = mysqli_fetch_assoc($result);

if (!$teacher) {
    die("Teacher not found!");
}

$success = "";
$error = "";

// Handle update form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['FacultyName'];
    $email = $_POST['email_id'];
    $phone = $_POST['PhoneNumber'];
    $address = $_POST['Address'];
    $qualification = $_POST['LatestQualification'];
    $dob = $_POST['DateOfBirth'];
    $password = $_POST['Password'];

    $oldEmail = $teacher['email_id']; // store old email for login update

    // Update faculty table
    $updateFaculty = "UPDATE faculty 
                      SET FacultyName='$name', email_id='$email', PhoneNumber='$phone', 
                          Address='$address', LatestQualification='$qualification', 
                          DateOfBirth='$dob', Password='$password' 
                      WHERE Id='$teacherid'";
    if (mysqli_query($conn, $updateFaculty)) {
        // If email or password changed, update login table too
        if ($oldEmail != $email || $teacher['Password'] != $password) {
            $updateLogin = "UPDATE login SET email='$email', password='$password' WHERE email='$oldEmail'";
            mysqli_query($conn, $updateLogin);
        }

        $success = "Profile updated successfully!";
        // Refresh teacher data
        $result = mysqli_query($conn, "SELECT * FROM faculty WHERE Id = '$teacherid'");
        $teacher = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating profile: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }
        header {
            background: #3498db;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            margin-top: 20px;
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #2980b9;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<header>
    <h1>Faculty Profile</h1>
</header>

<div class="container">
    <?php if ($success) echo "<p class='message success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='message error'>$error</p>"; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="FacultyName" value="<?php echo $teacher['FacultyName']; ?>" required>

        <label>Email</label>
        <input type="email" name="email_id" value="<?php echo $teacher['email_id']; ?>" required>

        <label>Phone Number</label>
        <input type="text" name="PhoneNumber" value="<?php echo $teacher['PhoneNumber']; ?>" required>

        <label>Address</label>
        <textarea name="Address" required><?php echo $teacher['Address']; ?></textarea>

        <label>Qualification</label>
        <input type="text" name="LatestQualification" value="<?php echo $teacher['LatestQualification']; ?>">

        <label>Date of Birth</label>
        <input type="date" name="DateOfBirth" value="<?php echo $teacher['DateOfBirth']; ?>">

        <label>Password</label>
        <input type="text" name="Password" value="<?php echo $teacher['Password']; ?>" required>
<button type="submit">Update Profile</button>
</form>

<!-- Separate form for back button -->
<form action="teacherdash.php" method="get">
    <button type="submit" style="background:#3498db; margin-top:10px; width:100%;">⬅ Back to Dashboard</button>
</form>
</form>
    </form>
</div>
</body>
</html>
