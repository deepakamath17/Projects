<?php
// Student page template
// Usage: Set $page_title and $page_content before including this file
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo isset($page_title) ? $page_title : 'Student Portal'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="student_styles.css">
    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body>

<?php include('student_sidebar.php'); ?>

<!-- Wrapper -->
<div class="main-wrapper">
    <!-- Header -->
    <div class="header">
        <div>
            <h1><?php echo isset($page_title) ? $page_title : 'Student Portal'; ?></h1>
            <p><?php echo isset($page_description) ? $page_description : 'Welcome to your student portal'; ?></p>
        </div>
        <a href="studentdash.php" class="profile-btn">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php if (isset($page_content)) echo $page_content; ?>
    </div>
</div>

<?php if (isset($additional_js)) echo $additional_js; ?>

</body>
</html>
