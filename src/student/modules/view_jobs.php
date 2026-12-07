<?php
if (!defined("ALLOWED")) {
    die("Direct access is not permitted");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['position_id'])) {
    $positionID = filter_var(
        $_POST['position_id'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $positionStmt = $mysqli->prepare("SELECT positionID
        FROM Positions
        WHERE positionID = ? AND positionStatus = 'Open'
    ");
    $positionStmt->execute([$_SESSION["positionID"]]);
    $position = $positionStmt->get_result()->fetch_assoc();

    if (!$position) {
        echo "<p>No open positions found.</p>";
        return;
    }

    $applicationStmt = $mysqli->prepare("
        SELECT applicationID
        FROM Applications
        WHERE studentID = ? AND positionID = ?
    ");
    $applicationStmt->execute([$_SESSION["uid"], $positionID]);
    $applications = $applicationStmt->get_result()->fetch_assoc();

    if (applications) {
        echo "<p>Already applied to this position.</p?";
        return;
    }

    $submitApplicationStmt = $mysqli->prepare("
        INSERT INTO Applications (studentID, positionID, applicationDate, applicationStatus, interviewStatus)
        VALUES (?, ?, CURDATE(), 'Pending', 'Pending')
    ");
    $submitApplicationStmt->execute($_SESSION['uid']);
    $_SESSION

    header("Location: dashboard.php?action=view_jobs");
    exit();
}

$studentStmt = $mysqli->prepare("SELECT name, program, yearOfStudy, contactInfo, gpa, workTermStatus
    FROM Students
    WHERE studentID = ?
");
$studentStmt->execute([$_SESSION["uid"]]);
$student = $studentStmt->get_result()->fetch_assoc();

if (!$student) {
    echo "<p>Student details could not be found.</p>";
    return;
}
?>

<h3>Student Details</h3>
<?php if (isset($_SESSION["student_update_message"])): ?>
    <p role="status">
        <?= htmlspecialchars($_SESSION["student_update_message"]) ?>
    </p>
    <?php unset($_SESSION["student_update_message"]); ?>
<?php endif; ?>

<dl>
    <dt>Name</dt>
    <dd><?= htmlspecialchars($student["name"] ?? "") ?></dd>

    <dt>Program</dt>
    <dd><?= htmlspecialchars($student["program"] ?? "") ?></dd>

    <dt>Year of Study</dt>
    <dd><?= (int) $student["yearOfStudy"] ?></dd>

    <dt>GPA</dt>
    <dd><?= number_format((float) $student["gpa"], 2) ?></dd>

    <dt>Work Term Status</dt>
    <dd><?= htmlspecialchars($student["workTermStatus"] ?? "") ?></dd>
</dl>

<h4>Update Contact Info</h4>
<form id="details" method="post">
    <label>Email:
        <input type="email" name="contact_info" required maxlength="64"
               value="<?= htmlspecialchars($student["contactInfo"] ?? "") ?>">
    </label>
    <button type="submit">Update details</button>
</form>
