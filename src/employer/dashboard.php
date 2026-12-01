<?php
session_start();

require '../includes/db_connect.php';

define('ALLOWED', true);

if (($_SESSION['type'] ?? '') !== 'Employer') {
    header('Location: ../index.php');
    exit;
}

$action = $_GET['action'] ?? 'home';

$name = $_SESSION['name'] ?? '';
?>

<!DOCTYPE html>

<html>

<head>

<title>Student Work Terms - Student</title>
<link rel="stylesheet" href="css/style.css">

</head>

    <body>
    <header>
        <h1><?php echo $name; ?> Company Dashboard</h1>
    </header>
    <hr>

    <nav>
        <a href="dashboard.php">Home</a> |
        <a href="dashboard.php?action=manage_org">Organization Profile</a> |
        <a href="dashboard.php?action=post_job">Post Job</a> |
         <a href="dashboard.php?action=view_applicants">Applicants</a>
    </nav>

    <main>
        <?php
        switch ($action) {
            case 'manage_org': include 'modules/manage_org.php'; break;
            case 'post_job': include 'modules/post_job.php'; break;
            case 'view_applicants': include 'modules/view_applicants.php'; break;
            default: echo "";
        }
        ?>
        <hr>
    </main>
    </body>
</html>
