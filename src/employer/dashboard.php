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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();

    header('Location: ../index.php', true, 303);
    exit;
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Student Work Terms - Employer</title>
<link rel="stylesheet" href="../styles/styles.css">

</head>

    <body>
    <header>
        <h1><?php echo $name; ?> Company Dashboard</h1>
        <form id="logout" action="dashboard.php" method="post">
            <button type="submit" name="logout" value="1">Log out</button>
        </form>
    </header>
    <hr>

    <nav>
        <a href="dashboard.php?action=home">Home</a> |
        <a href="dashboard.php?action=manage_org">Organization Profile</a> |
        <a href="dashboard.php?action=post_job">Post Job</a> |
        <a href="dashboard.php?action=view_applicants">Applicants</a>
    </nav>

    <hr>

    <main>
        <?php
            switch ($action) {
                case 'home':
                    include 'modules/home.php';
                    break;
                case 'manage_org':
                    include 'modules/manage_org.php';
                    break;
                case 'post_job':
                    include 'modules/post_job.php';
                    break;
                case 'view_applicants':
                    include 'modules/view_applicants.php';
                    break;
                default:
                    include 'modules/home.php';
            }
        ?>
        <hr>
    </main>
    </body>
</html>
