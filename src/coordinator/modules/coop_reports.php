<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$selectedStudentID = (int) ($_GET['studentID'] ?? 0);
$selectedSemester = trim($_GET['semesterOffered'] ?? '');
// AI assited to get year
$rawYear = $_GET['reportYear'] ?? '';
$selectedYear = (preg_match('/^\d{4}$/', trim($rawYear))) ? (int) trim($rawYear) : 0;
// End of AI assitance

$studentsStmt = $mysqli->prepare("SELECT studentID, name, program FROM Students ORDER BY name ASC");
$studentsStmt->execute();
$students = $studentsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$yearsStmt = $mysqli->prepare("
    SELECT DISTINCT YEAR(startDate) AS reportYear
    FROM WorkTerms
    WHERE startDate IS NOT NULL
    ORDER BY reportYear DESC
");
$yearsStmt->execute();
$years = $yearsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$semestersStmt = $mysqli->prepare("
    SELECT DISTINCT semesterOffered
    FROM Positions
    WHERE semesterOffered IS NOT NULL AND semesterOffered <> ''
    ORDER BY semesterOffered DESC
");
$semestersStmt->execute();
$semesters = $semestersStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// 1. Semester Co-op Report per Student
$semesterSql = "
    SELECT s.studentID, s.name AS studentName, s.program, s.yearOfStudy,
        s.workTermStatus AS currentStudentStatus,
        COALESCE(p.semesterOffered, 'Unspecified') AS semesterOffered,
        COUNT(w.workTermID) AS totalWorkTerms,
        SUM(CASE WHEN w.completionStatus = 'Complete' THEN 1 ELSE 0 END) AS completedTerms,
        SUM(CASE WHEN w.completionStatus = 'Active' THEN 1 ELSE 0 END) AS activeTerms,
        SUM(CASE WHEN w.completionStatus = 'Incomplete' THEN 1 ELSE 0 END) AS incompleteTerms,
        SUM(CASE WHEN w.evaluationStatus = 'Evaluated' THEN 1 ELSE 0 END) AS evaluatedTerms,
        SUM(CASE WHEN w.evaluationStatus = 'Pending' THEN 1 ELSE 0 END) AS pendingEvaluations,
        GROUP_CONCAT(DISTINCT e.orgName ORDER BY e.orgName SEPARATOR ', ') AS organizations
    FROM Students s
    INNER JOIN WorkTerms w ON s.studentID = w.studentID
    LEFT JOIN Positions p ON w.positionID = p.positionID
    LEFT JOIN Employers e ON p.employerID = e.employerID
    WHERE 1 = 1
";

$semTypes = '';
$semParams = [];

if ($selectedStudentID > 0) {
    $semesterSql .= " AND s.studentID = ?";
    $semTypes .= 'i';
    $semParams[] = $selectedStudentID;
}

if ($selectedSemester !== '') {
    $semesterSql .= " AND p.semesterOffered = ?";
    $semTypes .= 's';
    $semParams[] = $selectedSemester;
}

$semesterSql .= "
    GROUP BY s.studentID, s.name, s.program, s.yearOfStudy,
        s.workTermStatus, COALESCE(p.semesterOffered, 'Unspecified')
    ORDER BY semesterOffered DESC, s.name ASC
";

$semesterStmt = $mysqli->prepare($semesterSql);
if ($semTypes !== '') {
    $semesterStmt->bind_param($semTypes, ...$semParams);
}
$semesterStmt->execute();
$semesterReports = $semesterStmt->get_result();

// 2. Annual Co-op Report per Student
$yearSql = "
    SELECT s.studentID, s.name AS studentName, s.program,
        s.yearOfStudy, s.workTermStatus AS currentStudentStatus,
        YEAR(w.startDate) AS reportYear,
        COUNT(w.workTermID) AS totalWorkTerms,
        COUNT(DISTINCT p.semesterOffered) AS semestersActive,
        SUM(CASE WHEN w.completionStatus = 'Complete' THEN 1 ELSE 0 END) AS completedTerms,
        SUM(CASE WHEN w.completionStatus = 'Active' THEN 1 ELSE 0 END) AS activeTerms,
        SUM(CASE WHEN w.completionStatus = 'Incomplete' THEN 1 ELSE 0 END) AS incompleteTerms,
        SUM(CASE WHEN w.evaluationStatus = 'Evaluated' THEN 1 ELSE 0 END) AS evaluatedTerms,
        SUM(CASE WHEN w.evaluationStatus = 'Pending' THEN 1 ELSE 0 END) AS pendingEvaluations,
        GROUP_CONCAT(DISTINCT e.orgName ORDER BY e.orgName SEPARATOR ', ') AS organizations
    FROM Students s
    INNER JOIN WorkTerms w ON s.studentID = w.studentID
    LEFT JOIN Positions p ON w.positionID = p.positionID
    LEFT JOIN Employers e ON p.employerID = e.employerID
    WHERE 1 = 1
        AND w.startDate IS NOT NULL
";

$yearTypes = '';
$yearParams = [];

if ($selectedStudentID > 0) {
    $yearSql .= " AND s.studentID = ?";
    $yearTypes .= 'i';
    $yearParams[] = $selectedStudentID;
}

if ($selectedYear > 0) {
    $yearSql .= " AND YEAR(w.startDate) = ?";
    $yearTypes .= 'i';
    $yearParams[] = $selectedYear;
}

$yearSql .= "
    GROUP BY s.studentID, s.name, s.program,
        s.yearOfStudy, s.workTermStatus, YEAR(w.startDate)
    ORDER BY reportYear DESC, s.name ASC
";

$yearStmt = $mysqli->prepare($yearSql);
if ($yearTypes !== '') {
    $yearStmt->bind_param($yearTypes, ...$yearParams);
}
$yearStmt->execute();
$annualReports = $yearStmt->get_result();
?>

<h3>Semesterly Student Co-op Report</h3>

<form method="GET">
    <?php if (isset($_GET['action'])): ?>
    <input type="hidden" name="action" value="<?= htmlspecialchars($_GET['action']) ?>">
    <?php endif; ?>
    <?php if ($selectedYear > 0): ?>
    <input type="hidden" name="reportYear" value="<?= $selectedYear ?>">
    <?php endif; ?>

    <label for="sem_student">Student:</label>
    <select id="sem_student" name="studentID" style="width: auto; max-width: 260px;">
        <option value="">All Students</option>
        <?php foreach ($students as $stu): ?>
        <option value="<?= (int) $stu['studentID'] ?>" <?= $selectedStudentID === (int) $stu['studentID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($stu['name'] ?? '') ?> (<?= htmlspecialchars($stu['program'] ?? '') ?>)
        </option>
        <?php endforeach; ?>
    </select>

    <label for="sem_filter">Semester:</label>
    <select id="sem_filter" name="semesterOffered" style="width: auto; max-width: 200px;">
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

<table id="semester_coop_report">
    <thead>
        <tr>
            <th>Student</th>
            <th>Program</th>
            <th>Year of Study</th>
            <th>Overall Status</th>
            <th>Semester</th>
            <th>Total Terms</th>
            <th>Complete</th>
            <th>Active</th>
            <th>Incomplete</th>
            <th>Evaluated</th>
            <th>Pending Eval</th>
            <th>Organizations</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($semesterReports && $semesterReports->num_rows > 0): ?>
            <?php while ($row = $semesterReports->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['studentName'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['program'] ?? '') ?></td>
                <td><?= (int) ($row['yearOfStudy'] ?? 0) ?></td>
                <td><?= htmlspecialchars($row['currentStudentStatus'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['semesterOffered'] ?? '—') ?></td>
                <td><?= (int) $row['totalWorkTerms'] ?></td>
                <td><?= (int) $row['completedTerms'] ?></td>
                <td><?= (int) $row['activeTerms'] ?></td>
                <td><?= (int) $row['incompleteTerms'] ?></td>
                <td><?= (int) $row['evaluatedTerms'] ?></td>
                <td><?= (int) $row['pendingEvaluations'] ?></td>
                <td><?= htmlspecialchars($row['organizations'] ?? '—') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="12">No semesterly co-op records match the selected filter.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<hr>

<h3>Annual Student Co-op Report</h3>

<form method="GET">
    <?php if (isset($_GET['action'])): ?>
    <input type="hidden" name="action" value="<?= htmlspecialchars($_GET['action']) ?>">
    <?php endif; ?>
    <?php if ($selectedSemester !== ''): ?>
    <input type="hidden" name="semesterOffered" value="<?= htmlspecialchars($selectedSemester) ?>">
    <?php endif; ?>

    <label for="year_student">Student:</label>
    <select id="year_student" name="studentID" style="width: auto; max-width: 260px;">
        <option value="">All Students</option>
        <?php foreach ($students as $stu): ?>
        <option value="<?= (int) $stu['studentID'] ?>" <?= $selectedStudentID === (int) $stu['studentID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($stu['name'] ?? '') ?> (<?= htmlspecialchars($stu['program'] ?? '') ?>)
        </option>
        <?php endforeach; ?>
    </select>

    <label for="year_filter">Year:</label>
    <select id="year_filter" name="reportYear" style="width: auto; max-width: 160px;">
        <option value="">All Years</option>
        <?php foreach ($years as $yr): ?>
        <?php $yrVal = (int) ($yr['reportYear'] ?? 0); ?>
        <option value="<?= $yrVal ?>" <?= $selectedYear === $yrVal ? 'selected' : '' ?>>
            <?= $yrVal ?>
        </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filter</button>
    <a href="<?= isset($_GET['action']) ? '?action=' . urlencode($_GET['action']) : '?' ?>">Reset</a>
</form>

<table id="annual_coop_report">
    <thead>
        <tr>
            <th>Student</th>
            <th>Program</th>
            <th>Year of Study</th>
            <th>Overall Status</th>
            <th>Report Year</th>
            <th>Semesters Active</th>
            <th>Total Terms</th>
            <th>Complete</th>
            <th>Active</th>
            <th>Incomplete</th>
            <th>Evaluated</th>
            <th>Pending Eval</th>
            <th>Organizations</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($annualReports && $annualReports->num_rows > 0): ?>
            <?php while ($row = $annualReports->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['studentName'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['program'] ?? '') ?></td>
                <td><?= (int) ($row['yearOfStudy'] ?? 0) ?></td>
                <td><?= htmlspecialchars($row['currentStudentStatus'] ?? '') ?></td>
                <td><?= (int) $row['reportYear'] ?></td>
                <td><?= (int) $row['semestersActive'] ?></td>
                <td><?= (int) $row['totalWorkTerms'] ?></td>
                <td><?= (int) $row['completedTerms'] ?></td>
                <td><?= (int) $row['activeTerms'] ?></td>
                <td><?= (int) $row['incompleteTerms'] ?></td>
                <td><?= (int) $row['evaluatedTerms'] ?></td>
                <td><?= (int) $row['pendingEvaluations'] ?></td>
                <td><?= htmlspecialchars($row['organizations'] ?? '—') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="13">No annual co-op records match the selected filter.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>