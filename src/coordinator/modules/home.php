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