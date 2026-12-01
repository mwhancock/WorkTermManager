<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

echo "Welcome, " . htmlspecialchars($_SESSION['name']);

 $stmt1 = $mysqli->prepare("SELECT COUNT(*) FROM Positions WHERE employerID = ? AND positionStatus = 'active'");
 $stmt1->execute([$_SESSION['user_id']]);
 $active_jobs = $stmt1->fetchColumn();

 $stmt2 = $dbName->prepare("SELECT COUNT(*)
     FROM Applications a
     JOIN Positions p ON a.positionID = p.positionID
     WHERE p.employerID = ?
     AND a.applicationStatus = 'pending'");
 $stmt2->execute([$_SESSION['user_id']]);
 $pending_apps = $stmt2->fetchColumn();
?>

<h1>Jobs Overview</h1>

<div class="stats-container">
    <div class="card">
        <h3>Active Jobs</h3>
        <p><?php echo $active_jobs; ?></p>
    </div>
    <div class="card">
        <h3>Pending Applicants</h3>
        <p><?php echo $pending_apps; ?></p>
    </div>
</div>

<div class="quick-actions">
    <a href="dashboard.php?action=post_job" class="button">Post New Job</a>
    <a href="dashboard.php?action=view_applicants" class="button">Review Applicants</a>
</div>
