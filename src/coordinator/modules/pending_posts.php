<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

// 1. Process the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $positionID = (int) ($_POST['position_id'] ?? 0);
    $newStatus = '';

    if (isset($_POST['approve'])) {
        $newStatus = 'Open';
    } elseif (isset($_POST['reject'])) {
        $newStatus = 'Cancelled';
    }

    if ($positionID > 0 && $newStatus !== '') {
        $stmt2 = $mysqli->prepare("UPDATE Positions SET positionStatus = ? WHERE positionID = ?");
        $stmt2->execute([
            $newStatus,
            $positionID,
        ]);
        $_SESSION['position_update_message'] = ($newStatus === 'Open')
            ? 'Position approved.'
            : 'Position rejected.';
    }

    header("Location: dashboard.php?action=pending_posts");
    exit();
}

// 2. ALWAYS fetch the data for the table
$stmt1 = $mysqli->prepare("
    SELECT p.positionID, e.orgName, e.industrySector, p.jobTitle, p.location, p.salary, p.numOfOpenings
    FROM Positions p
    JOIN Employers e ON p.employerID = e.employerID
    WHERE p.positionStatus = 'Pending'
    ORDER BY p.positionID DESC
");
$stmt1->execute();
$table_data = $stmt1->get_result();
?>

<h3>Pending Positions</h3>
<?php if (isset($_SESSION['position_update_message'])): ?>
    <p class="success-message" role="status">
        <?= htmlspecialchars($_SESSION['position_update_message']) ?>
    </p>
    <?php unset($_SESSION['position_update_message']); ?>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Organization</th>
            <th>Industry</th>
            <th>Job Title</th>
            <th>Location</th>
            <th>Salary</th>
            <th>Openings</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($table_data && $table_data->num_rows > 0) {
            while ($row = $table_data->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['orgName'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['industrySector'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['jobTitle'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['location'] ?? '') . "</td>";
                echo "<td>" . number_format((float) $row['salary'], 2) . "</td>";
                echo "<td>" . (int) $row['numOfOpenings'] . "</td>";
                echo "<td>";
                echo "<form method='post' action='dashboard.php?action=pending_posts' style='display: inline;'>";
                echo "<input type='hidden' name='position_id' value='" . (int) $row['positionID'] . "'>";
                echo "<button type='submit' name='approve' value='1'>Approve</button> ";
                echo "<button type='submit' name='reject' value='1'>Reject</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No pending positions found.</td></tr>";
        }
        ?>
    </tbody>
</table>