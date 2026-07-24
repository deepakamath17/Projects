<?php
// This is a template for admin pages
// Include this at the top of admin pages after the PHP logic
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_styles.css">
    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body>

<?php include('admin_sidebar.php'); ?>

<!-- Main Content -->
<div class="content">
  <div class="topbar">
    <h2><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></h2>
    <a href="admin_profile.php" class="profile-link">
      <i class="fas fa-user-circle"></i> Admin
    </a>
  </div>

  <?php if (isset($page_content)) echo $page_content; ?>

</div>

<?php if (isset($additional_js)) echo $additional_js; ?>

</body>
</html>
