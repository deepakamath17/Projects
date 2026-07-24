<?php
session_start();
include("db.php");

if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

$adminid = $_SESSION['adminid'];
$msg = "";

// Handle password update
if (isset($_POST['update'])) {
    $old     = mysqli_real_escape_string($conn, $_POST['oldpass']);
    $new     = mysqli_real_escape_string($conn, $_POST['newpass']);
    $confirm = mysqli_real_escape_string($conn, $_POST['confirmpass']);

    if (strlen($new) < 5 || !preg_match('/[@#$%^&*!]/', $new)) {
        $msg = "Password must be at least 5 characters and include a symbol.";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM login WHERE id='$adminid' AND password='$old'");
        if (mysqli_num_rows($check) > 0) {
            if ($new === $confirm) {
                mysqli_query($conn, "UPDATE login SET password='$new' WHERE id='$adminid'");
                $msg = "Password updated successfully.";
            } else {
                $msg = "New and confirm password do not match.";
            }
        } else {
            $msg = "Old password is incorrect.";
        }
    }
}

// Get admin details
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM login WHERE id='$adminid'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 40px;
        }
        .container {
            background: #fff;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #1e40af;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        input[type=password], input[type=submit] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            background: #2563eb;
            color: #fff;
            font-weight: bold;
            border: none;
            margin-top: 20px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background: #1e3a8a;
        }
        .msg {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
        .success {
            color: green;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 8px;
        }
        .back-link {
            margin-bottom: 20px;
        }
        .back-link a {
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="back-link">
        <a href="admindash.php">← Back to Dashboard</a>
    </div>

    <h2>Admin Profile</h2>

    <?php if ($msg): ?>
        <p class="msg <?php echo (strpos($msg, 'successfully') !== false) ? 'success' : ''; ?>">
            <?php echo $msg; ?>
        </p>
    <?php endif; ?>

    <div class="info">
        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
        <p><strong>User Type:</strong> <?php echo ucfirst($admin['usertype']); ?></p>
    </div>

    <form method="POST">
        <label>Old Password</label>
        <input type="password" name="oldpass" required>

        <label>New Password</label>
        <input type="password" name="newpass" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirmpass" required>

        <input type="submit" name="update" value="Update Password">
    </form>
</div>

</body>
</html>
