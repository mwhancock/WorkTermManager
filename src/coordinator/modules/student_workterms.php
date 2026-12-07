<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

// AI Generate Query
$sql = "
    SELECT s.studentID, s.name, s.program, s.workTermStatus,
        COALESCE(wt_done.completed_count, 0) AS completed_count,
        2 AS required_count,
        GREATEST(2 - COALESCE(wt_done.completed_count, 0), 0) AS remaining_count,
        p.jobTitle, e.orgName, w.startDate, w.endDate, w.completionStatus, w.evaluationStatus
    FROM Students s
    LEFT JOIN (
        SELECT studentID, COUNT(*) AS completed_count
        FROM WorkTerms
        WHERE completionStatus = 'Complete'
        GROUP BY studentID
    ) wt_done ON s.studentID = wt_done.studentID
    LEFT JOIN WorkTerms w ON s.studentID = w.studentID
    LEFT JOIN Positions p ON w.positionID = p.positionID
    LEFT JOIN Employers e ON p.employerID = e.employerID
    ORDER BY s.studentID ASC, w.startDate DESC
";
// End of AI Gen

$stmt = $mysqli->prepare($sql);
$stmt->execute();
$table_data = $stmt->get_result();
?>

<h3>Student Work-Term Tracking</h3>
<table id="swt_tracking">
    <thead>
        <tr>
            <th>Student</th>
            <th>Program</th>
            <th>Work-Term Status</th>
            <th>Completed / Required</th>
            <th>Remaining</th>
            <th>Position</th>
            <th>Organization</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Term Status</th>
            <th>Evaluation</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($table_data && $table_data->num_rows > 0) {
            while ($row = $table_data->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['name'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['program'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['workTermStatus'] ?? '') . "</td>";
                echo "<td>" . (int) $row['completed_count'] . " / " . (int) $row['required_count'] . "</td>";
                echo "<td>" . (int) $row['remaining_count'] . "</td>";
                echo "<td>" . htmlspecialchars($row['jobTitle'] ?? 'None') . "</td>";
                echo "<td>" . htmlspecialchars($row['orgName'] ?? 'None') . "</td>";
                echo "<td>" . htmlspecialchars($row['startDate'] ?? '—') . "</td>";
                echo "<td>" . htmlspecialchars($row['endDate'] ?? '—') . "</td>";
                echo "<td>" . htmlspecialchars($row['completionStatus'] ?? '—') . "</td>";
                echo "<td>" . htmlspecialchars($row['evaluationStatus'] ?? '—') . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No student work-term records found.</td></tr>";
        }
?>
    </tbody>
</table>

<div class="bottom-action-bar" style="margin-top: 14px;">
    <a href="dashboard.php?action=workterm_evaluation">Evaluate</a>
</div>