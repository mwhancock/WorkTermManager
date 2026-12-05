<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$employerID = $_SESSION['uid'];

$detailsStmt = $mysqli->prepare("
    SELECT orgName, industrySector, contactInfo, contactPerson
    FROM Employers
    WHERE employerID = ?
");
$detailsStmt->execute([$employerID]);
$employer = $detailsStmt->get_result()->fetch_assoc();

if (!$employer) {
    echo '<p>Employer details could not be found.</p>';
    return;
}

$workTermsStmt = $mysqli->prepare("
    SELECT p.jobTitle, s.name AS studentName, w.startDate, w.endDate, w.completionStatus
    FROM WorkTerms w
    JOIN Positions p ON w.positionID = p.positionID
    JOIN Students s ON w.studentID = s.studentID
    WHERE p.employerID = ?
    ORDER BY w.completionStatus, w.startDate DESC
");
$workTermsStmt->execute([$employerID]);
$workTerms = $workTermsStmt->get_result();

$applicationsStmt = $mysqli->prepare("
    SELECT s.name AS studentName, p.jobTitle,
           a.applicationDate, a.interviewStatus
    FROM Applications a
    JOIN Positions p ON a.positionID = p.positionID
    JOIN Students s ON a.studentID = s.studentID
    WHERE p.employerID = ?
      AND a.applicationStatus = 'Pending'
    ORDER BY a.applicationDate DESC
");
$applicationsStmt->execute([$employerID]);
$pendingApplications = $applicationsStmt->get_result();

$escape = static function ($value) {
    return htmlspecialchars($value ?? '');
};
?>

<h3>Organization Details</h3>

<dl>
    <dt>Organization</dt>
    <dd><?= htmlspecialchars($employer['orgName'] ?? '') ?></dd>

    <dt>Industry</dt>
    <dd><?= htmlspecialchars($employer['industrySector'] ?? '') ?></dd>

    <dt>Email</dt>
    <dd><?= htmlspecialchars($employer['contactInfo'] ?? '') ?></dd>

    <dt>Contact Person</dt>
    <dd><?= htmlspecialchars($employer['contactPerson'] ?? '') ?></dd>
</dl>

<h3>All Hires</h3>

<?php if ($workTerms->num_rows === 0) : ?>
    <p>There are no hires for your organization.</p>
<?php else : ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Job Title</th>
                <th scope="col">Student</th>
                <th scope="col">Start Date</th>
                <th scope="col">End Date</th>
                <th scope="col">Completion Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($workTerm = $workTerms->fetch_assoc()) : ?>
                <tr>
                    <td><?= htmlspecialchars($workTerm['jobTitle'] ?? '') ?></td>
                    <td><?= htmlspecialchars($workTerm['studentName'] ?? '') ?></td>
                    <td><?= htmlspecialchars($workTerm['startDate'] ?? '') ?></td>
                    <td><?= htmlspecialchars($workTerm['endDate'] ?? '') ?></td>
                    <td><?= htmlspecialchars($workTerm['completionStatus']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<h3>Pending Applications</h3>

<?php if ($pendingApplications->num_rows === 0) : ?>
    <p>There are no pending applications for your organization.</p>
<?php else : ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Applicant</th>
                <th scope="col">Job Title</th>
                <th scope="col">Application Date</th>
                <th scope="col">Interview Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($application = $pendingApplications->fetch_assoc()) : ?>
                <tr>
                    <td><?= htmlspecialchars($application['studentName'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['jobTitle'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['applicationDate'] ?? '') ?></td>
                    <td><?= htmlspecialchars($application['interviewStatus']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>
