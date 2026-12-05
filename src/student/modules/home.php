<?php

if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$studentID = $_SESSION['uid'];

$detailsStmt = $mysqli->prepare("
SELECT name, program, contactInfo, yearOfStudy, gpa, workTermStatus
FROM Students
WHERE studentID = ?
");
$detailsStmt->execute([$studentID]);
$student = $detailsStmt->get_result()->fetch_assoc();

if (!$student) {
    echo '<p> Student details could not be found.</p>';
    return;
}

$pendingApplicationsStmt = $mysqli->prepare("
SELECT p.jobTitle, e.orgName, a.applicationDate, a.interviewStatus
FROM Applications a
JOIN Positions p ON a.positionID = p.positionID
JOIN Employers e ON p.employerID = e.employerID
WHERE a.studentID = ?
AND a.applicationStatus = 'Pending'
ORDER BY a.applicationStatus DESC
");
$pendingApplicationsStmt->execute([$studentID]);
$pendingApplications = $pendingApplicationsStmt->get_result();
?>

<h3>Student Details</h3>

<dl>
    <dt>Name</dt>
        <dd><?= htmlspecialchars($student['name'] ?? '') ?></dd>
    <dt>Program</dt>
        <dd><?= htmlspecialchars($student['program'] ?? '') ?></dd>
    <dt>Email</dt>
        <dd><?= htmlspecialchars($student['contactInfo'] ?? '') ?></dd>
    <dt>Year of Study</dt>
        <dd><?= (int) $student['yearOfStudy'] ?></dd>
    <dt>GPA</dt>
        <dd><?= number_format((float) $student['gpa'], 2) ?></dd>
    <dt>Work-Term Status</dt>
        <dd><?= htmlspecialchars($student['workTermStatus'] ?? '') ?></dd>
</dl>

<h3>Pending Applications</h3>

<?php if ($pendingApplications->num_rows === 0) : ?>
    <p>You have no pending applications</p>
<?php else : ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Job Title</th>
                <th scope="col">Employer</th>
                <th scope="col">Application Date</th>
                <th scope="col">Interview Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($application = $pendingApplications->fetch_assoc()) : ?>
                <tr>
                    <td><?= htmlspecialchars($application['jobTitle'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['orgName'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['applicationDate'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['interviewStatus'] ?? '') ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a href="dashboard.php?action=view_applications">View all applications</a></p>
