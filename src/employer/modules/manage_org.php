<?php

if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateStmt = $mysqli->prepare("UPDATE EMPLOYERS SET orgName = ?, industrySector = ?, contactInfo = ?, contactPerson = ? WHERE employerID = ?");
    $updateStmt->execute([
        $_POST['org_name'],
        $_POST['industry_sector'],
        $_POST['email'],
        $_POST['contact_person'],
        $_SESSION['uid'],
    ]);
    $_SESSION['org_update_message'] = 'Employer details updated successfully.';
    header("Location: dashboard.php?action=manage_org");
    exit();
}

$employerStmt = $mysqli->prepare("SELECT orgName, industrySector, contactInfo, contactPerson
    FROM Employers
    WHERE employerID = ?");
$employerStmt->execute([$_SESSION['uid']]);
$employer = $employerStmt->get_result()->fetch_assoc();

if (!$employer) {
    echo '<p>Employer details could not be found.</p>';
    return;
}
?>


<h3>Employer Details</h3>
<?php if (isset($_SESSION['org_update_message'])) : ?>
    <p class="success-message" role="status">
        <?= htmlspecialchars($_SESSION['org_update_message']) ?>
    </p>
    <?php unset($_SESSION['org_update_message']); ?>
<?php endif; ?>
    <form id="details" method="post">
        <label>Organization:
            <input type="text" name="org_name" value="<?= htmlspecialchars($employer['orgName'] ?? '') ?>">
        </label>
        <label>Industry:
            <input type="text" name="industry_sector" value="<?= htmlspecialchars($employer['industrySector'] ?? '') ?>">
        </label>
        <label>Email
            <input type="text" name="email" value="<?= htmlspecialchars($employer['contactInfo'] ?? '') ?>">
        </label>
        <label>Contact Person:
            <input type="text" name="contact_person" value="<?= htmlspecialchars($employer['contactPerson'] ?? '') ?>">
        </label>
        <button type="submit">Update details</button>
    </form>
