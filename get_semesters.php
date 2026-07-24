<?php
include('db.php');

if (isset($_GET['courseid'])) {
    $courseid = $_GET['courseid'];
    
    $sql = "SELECT DISTINCT sem FROM subjects WHERE courseid='$courseid' ORDER BY sem ASC";
    $result = mysqli_query($conn, $sql);
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='{$row['sem']}'>Semester {$row['sem']}</option>";
    }
}
?>
