<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$selectedStudentID = (int) ($_GET['studentID'] ?? 0);
$selectedEmployerID = (int) ($_GET['employerID'] ?? 0);
$selectedSemester = trim($_GET['semesterOffered'] ?? '');

$studentsStmt = $mysqli->prepare("SELECT studentID, name, program FROM Students ORDER BY name ASC");
$studentsStmt->execute();
$students = $studentsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$employersStmt = $mysqli->prepare("
    SELECT DISTINCT e.employerID, e.orgName
    FROM Employers e
    JOIN Positions p ON e.employerID = p.employerID
    JOIN WorkTerms w ON p.positionID = w.positionID
    ORDER BY e.orgName ASC
");
$employersStmt->execute();
$hirersList = $employersStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$semestersStmt = $mysqli->prepare("
    SELECT DISTINCT semesterOffered
    FROM Positions
    WHERE semesterOffered IS NOT NULL AND semesterOffered <> ''
    ORDER BY semesterOffered DESC
");
$semestersStmt->execute();
$semesters = $semestersStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// 1. Application Reports per Student
$appSql = "
    SELECT a.applicationID, s.name AS studentName, s.program,
        p.jobTitle, p.semesterOffered, e.orgName,
        a.applicationDate, a.applicationStatus, a.interviewStatus
    FROM Applications a
    JOIN Students s ON a.studentID = s.studentID
    JOIN Positions p ON a.positionID = p.positionID
    JOIN Employers e ON p.employerID = e.employerID
    WHERE 1 = 1
";

$appTypes = '';
$appParams = [];

if ($selectedStudentID > 0) {
    $appSql .= " AND a.studentID = ?";
    $appTypes .= 'i';
    $appParams[] = $selectedStudentID;
}

if ($selectedSemester !== '') {
    $appSql .= " AND p.semesterOffered = ?";
    $appTypes .= 's';
    $appParams[] = $selectedSemester;
}

$appSql .= " ORDER BY a.applicationDate DESC, a.applicationID DESC";

$appStmt = $mysqli->prepare($appSql);
if ($appTypes !== '') {
    $appStmt->bind_param($appTypes, ...$appParams);
}
$appStmt->execute();
$applications = $appStmt->get_result();

// 2. Hiring Reports per Student
$hireSql = "
    SELECT w.workTermID, e.orgName, e.industrySector, e.contactPerson, e.contactInfo, e.employerStatus,
        p.jobTitle, p.semesterOffered, p.location,
        s.name AS studentName, s.program,
        w.startDate, w.endDate, w.completionStatus, w.evaluationStatus
    FROM WorkTerms w
    JOIN Positions p ON w.positionID = p.positionID
    JOIN Employers e ON p.employerID = e.employerID
    JOIN Students s ON w.studentID = s.studentID
    WHERE 1 = 1
";

$hireTypes = '';
$hireParams = [];

if ($selectedEmployerID > 0) {
    $hireSql .= " AND e.employerID = ?";
    $hireTypes .= 'i';
    $hireParams[] = $selectedEmployerID;
}

if ($selectedSemester !== '') {
    $hireSql .= " AND p.semesterOffered = ?";
    $hireTypes .= 's';
    $hireParams[] = $selectedSemester;
}

$hireSql .= " ORDER BY w.startDate DESC, e.orgName ASC, s.name ASC";

$hireStmt = $mysqli->prepare($hireSql);
if ($hireTypes !== '') {
    $hireStmt->bind_param($hireTypes, ...$hireParams);
}
$hireStmt->execute();
$hiringRecords = $hireStmt->get_result();
?>

<h3>Application Records</h3>

<form method="GET">
    <?php if (isset($_GET['action'])): ?>
    <input type="hidden" name="action" value="<?= htmlspecialchars($_GET['action']) ?>">
    <?php endif; ?>
    <?php if ($selectedEmployerID > 0): ?>
    <input type="hidden" name="employerID" value="<?= $selectedEmployerID ?>">
    <?php endif; ?>

    <label for="filter_student">Student:</label>
    <select id="filter_student" name="studentID" style="width: auto; max-width: 260px;">
        <option value="">All Students</option>
        <?php foreach ($students as $stu): ?>
        <option value="<?= (int) $stu['studentID'] ?>" <?= $selectedStudentID === (int) $stu['studentID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($stu['name'] ?? '') ?> (<?= htmlspecialchars($stu['program'] ?? '') ?>)
        </option>
        <?php endforeach; ?>
    </select>

    <label for="filter_app_semester">Semester:</label>
    <select id="filter_app_semester" name="semesterOffered" style="width: auto; max-width: 200px;">
        <option value="">All Semesters</option>
        <?php foreach ($semesters as $sem): ?>
        <?php $semVal = $sem['semesterOffered'] ?? ''; ?>
        <option value="<?= htmlspecialchars($semVal) ?>" <?= $selectedSemester === $semVal ? 'selected' : '' ?>>
            <?= htmlspecialchars($semVal) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
    <a href="<?= isset($_GET['action']) ? '?action=' . urlencode($_GET['action']) : '?' ?>">Reset</a>
</form>

<table id="application_records">
    <thead>
        <tr>
            <th>Student</th>
            <th>Program</th>
            <th>Organization</th>
            <th>Position</th>
            <th>Semester</th>
            <th>Application Date</th>
            <th>Interview Status</th>
            <th>Outcome</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($applications && $applications->num_rows > 0): ?>
            <?php while ($row = $applications->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['studentName'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['program'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['orgName'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['jobTitle'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['semesterOffered'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['applicationDate'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['interviewStatus'] ?? 'Pending') ?></td>
                <td><?= htmlspecialchars($row['applicationStatus'] ?? 'Pending') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">No application records match the selected filter.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<hr>

<h3>Hiring Records</h3>

<form method="GET">
    <?php if (isset($_GET['action'])): ?>
    <input type="hidden" name="action" value="<?= htmlspecialchars($_GET['action']) ?>">
    <?php endif; ?>
    <?php if ($selectedStudentID > 0): ?>
    <input type="hidden" name="studentID" value="<?= $selectedStudentID ?>">
    <?php endif; ?>

    <label for="filter_hirers">Organization:</label>
    <select id="filter_hirers" name="employerID" style="width: auto; max-width: 260px;">
        <option value="">All Hirers</option>
        <?php foreach ($hirersList as $hirer): ?>
        <option value="<?= (int) $hirer['employerID'] ?>" <?= $selectedEmployerID === (int) $hirer['employerID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($hirer['orgName'] ?? '') ?>
        </option>
        <?php endforeach; ?>
    </select>

    <label for="filter_hire_semester">Semester:</label>
    <select id="filter_hire_semester" name="semesterOffered" style="width: auto; max-width: 200px;">
        <option value="">All Semesters</option>
        <?php foreach ($semesters as $sem): ?>
        <?php $semVal = $sem['semesterOffered'] ?? ''; ?>
        <option value="<?= htmlspecialchars($semVal) ?>" <?= $selectedSemester === $semVal ? 'selected' : '' ?>>
            <?= htmlspecialchars($semVal) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
    <a href="<?= isset($_GET['action']) ? '?action=' . urlencode($_GET['action']) : '?' ?>">Reset</a>
</form>

<table id="hiring_records">
    <thead>
        <tr>
            <th>Organization</th>
            <th>Sector</th>
            <th>Contact Person</th>
            <th>Contact Info</th>
            <th>Employer Status</th>
            <th>Position</th>
            <th>Semester</th>
            <th>Student Hired</th>
            <th>Term Dates</th>
            <th>Completion</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($hiringRecords && $hiringRecords->num_rows > 0): ?>
            <?php while ($row = $hiringRecords->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['orgName'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['industrySector'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['contactPerson'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['contactInfo'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['employerStatus'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['jobTitle'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['semesterOffered'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['studentName'] ?? '') ?></td>
                <td><?= htmlspecialchars(($row['startDate'] ?? '—') . ' to ' . ($row['endDate'] ?? '—')) ?></td>
                <td><?= htmlspecialchars($row['completionStatus'] ?? '') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="10">No hiring records match the selected filter.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>