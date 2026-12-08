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

    if ($positionID === false) {
        $_SESSION['application_message'] = 'Position Not Found.';
    } else {
        $positionStmt = $mysqli->prepare("SELECT positionID
            FROM Positions
            WHERE positionID = ? AND positionStatus = 'Open'
        ");
        $positionStmt->execute([$_SESSION["positionID"]]);
        $position = $positionStmt->get_result()->fetch_assoc();

        $applicationStmt = $mysqli->prepare("
            SELECT applicationID
            FROM Applications
            WHERE studentID = ? AND positionID = ?
        ");
        $applicationStmt->execute([$_SESSION["uid"], $positionID]);
        $applications = $applicationStmt->get_result()->fetch_assoc();

        if (!$position) {
            $_SESSION['application_message'] = 'Position no longer available';
        } elseif ($applications) {
            $_SESSION['application_messgae'] = 'Already applied to position';
        } else {
            $submitApplicationStmt = $mysqli->prepare("
                INSERT INTO Applications (studentID, positionID, applicationDate, applicationStatus, interviewStatus)
                VALUES (?, ?, CURDATE(), 'Pending', 'Pending')
            ");
            $submitApplicationStmt->execute($_SESSION['uid'], $positionID);
            $_SESSION['application_message'] = 'Successfully applied to position,';
        }
    }
    header("Location: dashboard.php?action=view_jobs");
    exit();
}

$keyword = is_string($_GET['keyword'] ?? '') ? trim($_GET['keyword'] ?? '') : '';
$employer = (int) ($_GET['employer'] ?? 0);
$location = is_string($_GET['location'] ?? '') ? trim($_GET['location'] ?? '') : '';
$semester = is_string($_GET['semester'] ?? '') ? trim($_GET['semester'] ?? '') : '';

$employerStmt = $mysqli->prepare("
    SELECT DISTINCT e.employerID, e.orgName
    FROM Employers e
    JOIN Positions p ON p.employerID = e.employerID
    WHERE p.positionStatus = 'Open'
    ORDER BY e.orgName
");
$employerStmt->execute();
$employers = $employerStmt->get_result();

$locationStmt = $mysqli->prepare("
    SELECT DISTINCT location
    FROM Positions
    WHERE positionStatus = 'Open'
    ORDER BY location
");
$locationStmt->execute();
$locations = $locationStmt->get_result();

$semesterStmt = $mysqli->prepare("
    SELECT DISTINCT semesterOffered
    FROM Positions
    WHERE positionStatus = 'Open'
    ORDER BY semesterOffered
");
$semesterStmt->execute();
$semesters = $semesterStmt->get_result();

$where = ["p.positionStatus = 'Open'"];
$params = [$_SESSION['uid']];

if ($keyword !== '') {
    $where[] = 'p.jobTitle LIKE ?';
    $params[] = '%' . $keyword . '%';
}
if ($employer > 0) {
    $where[] = 'p.employerID = ?';
    $params[] = $employer;
}
if ($location !== '') {
    $where[] = 'p.location = ?';
    $params[] = $location;
}
if ($semester !== '') {
    $where[] = 'p.semesterOffered = ?';
    $params[] = $semester;
}

$jobStmt = $mysqli->prepare("
    SELECT p.positionID, p.jobTitle, e.orgName, e.industrySector, p.location, p.semesterOffered, p.salary, (a.applicationID IS NOT NULL) AS applied
    FROM Positions p
    JOIN Employers e ON p.employerID = e.employerID
    LEFT JOIN Applications a ON a.positionID = p.positionID AND a.studentID = ?
    WHERE " . implode(' AND ', $where) . "
    ORDER BY p.semesterOffered, p.jobTitle
");
$jobStmt->execute($params);
$jobs = $jobStmt->get_result();
?>

<h3>Available Work Terms</h3>
<?php if (isset($_SESSION['application_message'])) : ?>
    <p role="status">
        <?= htmlspecialchars($_SESSION['application_message']) ?>
    </p>
    <?php unset($_SESSION['applicatoin_messgae']); ?>
<?php endif; ?>

<form id="filters" method="get" action="dashboard.php">
    <input type="hidden" name="action" value="view_jobs">
    <label>Search by job title:
        <input type="search" name="keyword" placeholder="e.g. technician" value="<?= htmlspecialchars($keyword) ?>">
    </label>

    <label>Employer:
        <select name="employer">
            <option value="">ALL employers</option>
            <?php while ($row = $employers->fetch_assoc()) : ?>
                <option value="<?= (int) $row['employerID'] ?>"
                    <?= $employer === (int) $row['employerID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($row['orgName'] ?? '') ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>Location:
        <select name="location">
            <option value="">ALL locations</option>
            <?php while ($row = $locations->fetch_assoc()) : ?>
                <option value="<?= htmlspecialchars($row['location'] ?? '') ?>"
                    <?= $location === $row['location'] ? 'selection' : '' ?>>
                    <?= htmlspecialchars($row['location'] ?? '') ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <label>Semester:
        <select name="semester">
            <option value="">ALL semesters</option>
            <?php while ($row = $semesters->fetch_assoc()) : ?>
                <option value="<?= htmlspecialchars($row['semesterOffered'] ?? '') ?>"
                    <?= $semester === $row['semesterOffered'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($row['semesterOffered'] ?? '') ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <button type="submit">Search Positions</button>
    <a href="dashboard.php?action=view_jobs">Clear Filters</a>
</form>

<hr>

<table>
    <thead>
        <tr>
            <th>Position</th>
            <th>Employer</th>
            <th>Industry</th>
            <th>Location</th>
            <th>Semester</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($jobs->num_rows === 0) : ?>
            <tr><td colspan="7">No positions match your search.</td></tr>
        <?php else : ?>
            <?php while ($job = $jobs->fetch_assoc()) : ?>
                <tr>
                    <td><?= htmlspecialchars($job['jobTitle'] ?? '') ?></td>
                    <td><?= htmlspecialchars($job['orgName'] ?? '') ?></td>
                    <td><?= htmlspecialchars($job['industrySector'] ?? '') ?></td>
                    <td><?= htmlspecialchars($job['location'] ?? '') ?></td>
                    <td><?= htmlspecialchars($job['semesterOffered'] ?? '') ?></td>
                    <td><?= number_format((float) $job['salary'], 2) ?></td>
                    <td>
                        <?php if ($job['applied']) : ?>
                            Applied
                        <?php else : ?>
                            <form method="post" action="dashboard.php?action=view_jobs">
                                <input type="hidden" name="position_id" value="<?= (int) $job['positionID'] ?>">
                                <button type="submit"><Apply</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
</table>
