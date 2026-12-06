<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$stmt1 = $mysqli->prepare("
    SELECT p.positionID, e.orgName, e.industrySector, p.jobTitle, p.location, p.salary, p.numOfOpenings
    FROM Positions p
    JOIN Employers e ON p.employerID = e.employerID
    WHERE p.positionStatus = 'Pending'
    ORDER BY p.positionID DESC
");
$stmt1->execute();
$pending_data = $stmt1->get_result();
$pendingCount = $pending_data ? $pending_data->num_rows : 0;

$posStatsStmt = $mysqli->prepare("
    SELECT COUNT(*) AS total_positions,
    SUM(CASE WHEN positionStatus = 'Open' THEN 1 ELSE 0 END) AS open_positions,
    SUM(CASE WHEN positionStatus = 'Pending' THEN 1 ELSE 0 END) AS pending_positions,
    SUM(CASE WHEN positionStatus = 'Filled' THEN 1 ELSE 0 END) AS filled_positions
    FROM Positions
");
$posStatsStmt->execute();
$pos_stats = $posStatsStmt->get_result()->fetch_assoc();

$totalPositions = (int) ($pos_stats['total_positions'] ?? 0);
$openPositions = (int) ($pos_stats['open_positions'] ?? 0);
$pendingPositions = (int) ($pos_stats['pending_positions'] ?? 0);
$filledPositions = (int) ($pos_stats['filled_positions'] ?? 0);

$stuStatsStmt = $mysqli->prepare("
    SELECT COUNT(DISTINCT s.studentID) AS total_students,
    COUNT(DISTINCT CASE WHEN w.workTermID IS NOT NULL OR 
        s.workTermStatus IN ('In Progress', 'Completed')
    THEN s.studentID
    END) AS placed_students
    FROM Students s
    LEFT JOIN WorkTerms w ON s.studentID = w.studentID
");
$stuStatsStmt->execute();
$stu_stats = $stuStatsStmt->get_result()->fetch_assoc();

$totalStudents = (int) ($stu_stats['total_students'] ?? 0);
$placedStudents = (int) ($stu_stats['placed_students'] ?? 0);
$lookingStudents = max($totalStudents - $placedStudents, 0);

$placedPercent = $totalStudents > 0 ? ($placedStudents / $totalStudents) * 100 : 0;
$lookingPercent = $totalStudents > 0 ? ($lookingStudents / $totalStudents) * 100 : 0;

$stmt2 = $mysqli->prepare("
    SELECT employerID, orgName, industrySector, contactInfo, contactPerson
    FROM Employers
    ORDER BY orgName ASC
");
$stmt2->execute();
$employer_data = $stmt2->get_result();
?>

<h3>Dashboard Overview</h3>
<p>
    <strong><?php echo (int) $pendingCount; ?></strong> pending position posting(s) awaiting review.
    <a href="dashboard.php?action=pending_posts">Review Pending Positions</a>
</p>

<hr>

<h3>Workterm Statistics</h3>
<table>
    <thead>
        <tr>
            <th>Metric</th>
            <th>Count / Value</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Total Positions</td>
            <td><?php echo $totalPositions; ?></td>
            <td>
                Open: <?php echo $openPositions; ?> |
                Pending: <?php echo $pendingPositions; ?> |
                Filled: <?php echo $filledPositions; ?>
            </td>
        </tr>
        <tr>
            <td>Students Lined Up / On Work Term</td>
            <td><?php echo number_format($placedPercent, 1); ?>%</td>
            <td><?php echo $placedStudents; ?> of <?php echo $totalStudents; ?> students</td>
        </tr>
        <tr>
            <td>Students Still Looking</td>
            <td><?php echo number_format($lookingPercent, 1); ?>%</td>
            <td><?php echo $lookingStudents; ?> of <?php echo $totalStudents; ?> students</td>
        </tr>
    </tbody>
</table>

<hr>

<h3>Employer Records</h3>
<table>
    <thead>
        <tr>
            <th>Organization</th>
            <th>Industry</th>
            <th>Email / Contact Info</th>
            <th>Contact Person</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($employer_data) {
            while ($row = $employer_data->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['orgName'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['industrySector'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['contactInfo'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['contactPerson'] ?? '') . "</td>";
                echo "<td><a href='dashboard.php?action=employer_records&employer_id=" . (int) $row['employerID'] . "'>Edit</a></td>";
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>