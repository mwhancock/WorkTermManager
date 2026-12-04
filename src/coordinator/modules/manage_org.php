<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$selectedID = (int) ($_POST['employer_id'] ?? $_GET['employer_id'] ?? 0);

// 1. Process the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $selectedID > 0) {
    $stmt2 = $mysqli->prepare("UPDATE Employers SET orgName = ?, industrySector = ?, contactInfo = ?, contactPerson = ?, employerStatus = ? WHERE employerID = ?");
    $stmt2->execute([
        $_POST['org_name'],
        $_POST['industry_sector'],
        $_POST['email'],
        $_POST['contact_person'],
        $_POST['employer_status'],
        $selectedID,
    ]);
    $_SESSION['org_update_message'] = 'Employer details updated successfully.';
    header("Location: dashboard.php?action=employer_records&employer_id=" . $selectedID);
    exit();
}

// 2. ALWAYS fetch all employers for the table
$stmt1 = $mysqli->prepare("SELECT employerID, orgName, industrySector, contactInfo, contactPerson FROM Employers ORDER BY orgName ASC");
$stmt1->execute();
$table_data = $stmt1->get_result();

// 3. Fetch the selected employer if one was clicked
$employer = null;
if ($selectedID > 0) {
    $stmt3 = $mysqli->prepare("SELECT employerID, orgName, industrySector, contactInfo, contactPerson, employerStatus FROM Employers WHERE employerID = ?");
    $stmt3->execute([$selectedID]);
    $employer = $stmt3->get_result()->fetch_assoc();
}
?>

<h3>Employer Records</h3>
<?php if (isset($_SESSION['org_update_message'])): ?>
    <p class="success-message" role="status">
        <?= htmlspecialchars($_SESSION['org_update_message']) ?>
    </p>
    <?php unset($_SESSION['org_update_message']); ?>
<?php endif; ?>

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
        if ($table_data && $table_data->num_rows > 0) {
            while ($row = $table_data->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['orgName'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['industrySector'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['contactInfo'] ?? '') . "</td>";
                echo "<td>" . htmlspecialchars($row['contactPerson'] ?? '') . "</td>";
                echo "<td><a href='dashboard.php?action=employer_records&employer_id=" . (int) $row['employerID'] . "'>Edit</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No employers found.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php if ($employer): ?>
    <h4>Edit Employer Details</h4>
    <form id="details" method="post" action="dashboard.php?action=employer_records&employer_id=<?= (int) $employer['employerID'] ?>">
        <input type="hidden" name="employer_id" value="<?= (int) $employer['employerID'] ?>">
        <label>Organization:
            <input type="text" name="org_name" value="<?= htmlspecialchars($employer['orgName'] ?? '') ?>">
        </label>
        <label>Industry:
            <input type="text" name="industry_sector" value="<?= htmlspecialchars($employer['industrySector'] ?? '') ?>">
        </label>
        <label>Email:
            <input type="text" name="email" value="<?= htmlspecialchars($employer['contactInfo'] ?? '') ?>">
        </label>
        <label>Contact Person:
            <input type="text" name="contact_person" value="<?= htmlspecialchars($employer['contactPerson'] ?? '') ?>">
        </label>
        <label>Employer Status:
            <select name="employer_status" aria-label="Employer status">
                <?php foreach (['Current', 'Potential', 'Past'] as $status): ?>
                    <option value="<?= $status ?>"
                        <?= $employer['employerStatus'] === $status ? 'selected' : '' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Update details</button>
    </form>
<?php endif; ?>
