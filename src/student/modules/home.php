<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$studentID = $_SESSION['sid'];

$detailsStmt = $mysqli->prepare("
SELECT name, program, contactInfo, yearOfStudy, gpa
FROM Students
WHERE studentID = ?
");
$detailsStmt->execute([$studentID]);
$student = $detailsStmt->get_result()->fetch_assoc();

if (!$student) {
    echo '<p> Student details could not be found.</p>';
    return;
}

$applicationsStatus = $mysqli->prepare("
SELECT ")

?>
