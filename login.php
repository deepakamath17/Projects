<?php 
session_start();
include('db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduTrack Login</title>
<style>
    body {
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background: #eaf0f6;
        margin:0;
        font-family: 'Segoe UI', sans-serif;
    }
    .login-container {
        display:flex;
        width: 1150px;
        height: 550px;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .login-form {
        flex: 1;
        display:flex;
        flex-direction:column;
        justify-content:center;
        padding: 60px 50px;
    }
    .login-form h2 {
        margin-bottom: 20px;
        color:#1e40af;
        font-size:30px;
        text-align:center;
        font-weight:700;
    }
    .back-btn { text-align:center; margin-bottom: 30px; }
    .back-btn a {
        text-decoration:none; color:#4f46e5; font-weight:600;
        padding:8px 16px; border:1px solid #4f46e5; border-radius:6px;
        transition: all 0.3s;
    }
    .back-btn a:hover { background:#4f46e5; color:#fff; }
    .input-group { margin-bottom: 20px; }
    .input-group label { display:block; margin-bottom: 8px; font-weight:600; color:#1e3a8a; }
    .input-group input {
        width:100%; padding:14px; border-radius:8px; border:1px solid #ccc;
        font-size:16px; outline:none; transition: all 0.3s;
    }
    .input-group input:focus { border-color:#4f46e5; box-shadow:0 0 8px rgba(79,70,229,0.2); }
    .btn {
        width:100%; padding:14px; background:#4f46e5; color:#fff; font-weight:600;
        border:none; border-radius:8px; cursor:pointer; font-size:16px;
    }
    .btn:hover { background:#4338ca; }
    .login-image {
        flex:1.5; background: url('image/scms.png') no-repeat center center/cover;
    }
</style>

</head>
<body>
<div class="login-container">
    <div class="login-form">
        <h2>EduTrack Login</h2>
        <div class="back-btn">
            <a href="index.php">← Back to Home</a>
        </div>
        <form method="POST" action="">
            <div class="input-group">
                <label for="usertype">User Type</label>
                <select name="usertype" id="usertype" required style="width:100%; padding:14px; border-radius:8px; border:1px solid #ccc; font-size:16px; outline:none; transition: all 0.3s;">
                    <option value="">Select User Type</option>
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="parent">Parent</option>
                </select>
            </div>
            <div class="input-group">
                <label for="mail">Email</label>
                <input type="email" name="mail" id="mail" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label for="pass">Password</label>
                <input type="password" name="pass" id="pass" placeholder="Enter your password" required>
            </div>
            <input type="submit" name="submit" value="Login" class="btn">
        </form>
    </div>
    <div class="login-image"></div>
</div>

<?php 
if (isset($_POST['submit'])) {
    $email = $_POST["mail"];
    $password = $_POST["pass"];
    $usertype = $_POST["usertype"];
    
    if($usertype == 'admin') {
        // Admin login - check login table
        $sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            $_SESSION['adminid'] = $data['id'];
            $_SESSION['email'] = $data['email'];
            $_SESSION['usertype'] = 'admin';
            header('Location: admindash.php');
            exit();
        } else {
            echo "<script>alert('Invalid admin credentials')</script>";
        }
        
    } elseif($usertype == 'student') {
        // Student login - check student table
        $sql = "SELECT * FROM student WHERE StudentEmail='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            if($data['Status'] == 'active') {
                $_SESSION['studentid'] = $data['StudentId'];
                $_SESSION['courseid'] = $data['ClassId'];
                $_SESSION['sem'] = $data['Sem'];
                $_SESSION['usertype'] = 'student';
                header('Location: studentdash.php');
                exit();
            } else {
                echo "<script>alert('Student account is restricted')</script>";
            }
        } else {
            echo "<script>alert('Invalid student credentials')</script>";
        }
        
    } elseif($usertype == 'teacher') {
        // Teacher/Faculty login - check faculty table
        $sql = "SELECT * FROM faculty WHERE email_id='$email' AND Password='$password'";
        $result = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            if($data['status'] == 'active') {
                $_SESSION['teacherid'] = $data['Id'];
                $_SESSION['courseid'] = $data['ClassID'];
                $_SESSION['usertype'] = 'teacher';
                header('Location: teacherdash.php');
                exit();
            } else {
                echo "<script>alert('Teacher account is restricted')</script>";
            }
        } else {
            echo "<script>alert('Invalid teacher credentials')</script>";
        }
        
    } elseif($usertype == 'parent') {
        // Parent login - check parent table
        $sql = "SELECT * FROM parent WHERE Email='$email' AND Password='$password'";
        $result = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            if($data['status'] == 'active') {
                $_SESSION['parentid'] = $data['Parentid'];
                $_SESSION['studentid'] = $data['Studentid'];
                $_SESSION['email'] = $data['Email'];
                $_SESSION['usertype'] = 'parent';
                header('Location: parentdash.php');
                exit();
            } else {
                echo "<script>alert('Parent account is restricted')</script>";
            }
        } else {
            echo "<script>alert('Invalid parent credentials')</script>";
        }
    } else {
        echo "<script>alert('Please select a valid user type')</script>";
    }
}

?>
</body>
</html>
