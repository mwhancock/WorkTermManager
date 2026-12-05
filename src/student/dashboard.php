<?php
session_start();

require '../includes/db_connect.php';

define('ALLOWED', true);

if (($_SESSION['type'] ?? '') !== 'Student') {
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

<title>Student Work Terms - Student</title>
<link rel="stylesheet" href="css/style.css">

</head>

<body>
    <header>
        <h1>Student Dashboard</h1>
        <form action="dashboard.php" method="post">
            <button type="submit" name="logout" value="1">Log Out</button>
        </form>
        <hr>
        <h2>Welcome <?php echo $name; ?></h2>
    </header>

    <nav>
        <a href="dashboard.php?action=home">Home</a> |
        <a href="dashboard.php?action=student_profile">Student Profile</a> |
        <a href="dashboard.php?action=view_jobs">Job Postings</a> |
        <a href="dashboard.php?action=view_records">Work Term Records</a>
    </nav>

    <hr>

    <main>
        <?php
            switch ($action) {
                case 'home':
                    include 'modules/home.php';
                    break;
                case 'student_profile':
                    include 'modules/student_profile.php';
                    break;
                case 'view_jobs':
                    include 'modules/view_jobs.php';
                    break;
                case 'view_records':
                    include 'modules/view_records.php';
                    break;
                default:
                    include 'modules/home.php';
            }
        ?>
        <hr>
    </main>
    </body>
</html>
