<?php

 if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt2 = $mysqli->prepare("UPDATE EMPLOYERS SET orgName = ?, industrySector = ?, contactInfo = ?, contactPerson = ? WHERE employerID = ?");
    $stmt2->execute([
        $_POST['org_name'],
        $_POST['industry_sector'],
        $_POST['email'],
        $_POST['contact_person'],
        $_SESSION['uid']
        ]);
    $_SESSION['org_update_message'] = 'Employer details updated successfully.';
    header("Location: dashboard.php?action=manage_org");
    exit();
}

$stmt1 = $mysqli->prepare("SELECT orgName, industrySector, contactInfo, contactPerson
    FROM Employers
    WHERE employerID = ?");
$stmt1->execute([$_SESSION['uid']]);
$employer = $stmt1->get_result()->fetch_assoc();

if (!$employer) {
    echo '<p>Employer details could not be found.</p>';
    return;
}
?>

<html>
     <h3>Employer Details</h3>
     <?php if (isset($_SESSION['org_update_message'])): ?>
         <p class="success-message" role="status">
             <?= htmlspecialchars($_SESSION['org_update_message'], ENT_QUOTES, 'UTF-8') ?>
         </p>
         <?php unset($_SESSION['org_update_message']); ?>
     <?php endif; ?>
        <form id="details" method="post">
            <label>Organization:
                <input type="text" name="org_name" value="<?= htmlspecialchars($employer['orgName'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <label>Industry:
                <input type="text" name="industry_sector" value="<?= htmlspecialchars($employer['industrySector'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <label>Email
                <input type="text" name="email" value="<?= htmlspecialchars($employer['contactInfo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <label>Contact Person:
                <input type="text" name="contact_person" value="<?= htmlspecialchars($employer['contactPerson'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </label>
            <button type="submit">Update details</button>
        </form>
</html>
