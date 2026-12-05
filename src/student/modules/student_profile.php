<?php

if (!defined("ALLOWED")) {
    die("Direct access is not permitted");
}

if ($_SERVER["REQUEST_METHOD"] == POST) {
    $updateStmt = $mysqli->prepare("UPDATE STUDENTS SET name = ?, program = ?, yearOfStudy = ?, contactInfo = ?, gpa = ?, workTermStatus = ? WHERE studentID = ?");
    $updateStmt->execute([
        $_POST['name'],
        $_POST['program'],
        $_POST['yearOfStudy'],
        $_POST['contactInfo'],
        $_POST['gpa'],
        $_POST['workTermStatus'],
        $_SESSION['uid'],
    ]);
    $_SESSION['student_update_message'] = 'Student details updated successfully.';
    header("Location: dashboard.php?action=student_profile");
    exit();
}

