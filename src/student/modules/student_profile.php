<?php

if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['contact_info'] ?? '');

    $checkStmt = $mysqli->prepare("SELECT studentID FROM Students WHERE contactInfo = ? AND studentID <> ?");
    $checkStmt->execute([$email, $_SESSION['uid']]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 64) {
        $_SESSION['student_update_message'] = 'Enter a valid email address.';
    } elseif ($checkStmt->get_result()->num_rows > 0) {
        $_SESSION['student_update_message'] = 'That email is already in use.';
    } else {
        $updateStmt = $mysqli->prepare("UPDATE Students SET contactInfo = ? WHERE studentID = ?");
        $updateStmt->execute([$email, $_SESSION['uid']]);
        $_SESSION['email'] = $email;
        $_SESSION['student_update_message'] = 'Contact info updated successfully.';
    }

    header('Location: dashboard.php?action=student_profile');
    exit();
}

$studentStmt = $mysqli->prepare("SELECT name, program, yearOfStudy, contactInfo, gpa, workTermStatus
    FROM Students
    WHERE studentID = ?
");
$studentStmt->execute([$_SESSION['uid']]);
$student = $studentStmt->get_result()->fetch_assoc();

if (!$student) {
    echo '<p>Student details could not be found.</p>';
    return;
}
?>

<h3>Student Details</h3>
<?php if (isset($_SESSION['student_update_message'])) : ?>
    <p role="status">
        <?= htmlspecialchars($_SESSION['student_update_message']) ?>
    </p>
    <?php unset($_SESSION['student_update_message']); ?>
<?php endif; ?>

<dl>
    <dt>Name</dt>
    <dd><?= htmlspecialchars($student['name'] ?? '') ?></dd>

    <dt>Program</dt>
    <dd><?= htmlspecialchars($student['program'] ?? '') ?></dd>

    <dt>Year of Study</dt>
    <dd><?= (int) $student['yearOfStudy'] ?></dd>

    <dt>GPA</dt>
    <dd><?= number_format((float) $student['gpa'], 2) ?></dd>

    <dt>Work-Term Status</dt>
    <dd><?= htmlspecialchars($student['workTermStatus'] ?? '') ?></dd>
</dl>

<h4>Update Contact Info</h4>
<form id="details" method="post">
    <label>Email:
        <input type="email" name="contact_info" required maxlength="64"
               value="<?= htmlspecialchars($student['contactInfo'] ?? '') ?>">
    </label>
    <button type="submit">Update details</button>
</form>
