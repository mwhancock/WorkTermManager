<?php
session_start();

require '../includes/db_connect.php';

define('ALLOWED', true);

if (($_SESSION['type'] ?? '') !== 'Coordinator') {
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
    <title>Co-op Coordinator Dashboard</title>
    <link rel="stylesheet" href="../styles/styles.css">
</head>
<body>
    <header>
        <h1><?php echo $name; ?> Co-op Dashboard</h1>
        <form action="dashboard.php" method="post">
            <button type="submit" name="logout" value="1">Log out</button>
        </form>
    </header>
    <hr>

<nav>
        <a href="dashboard.php?action=home">Home</a> |
        <a href="dashboard.php?action=pending_posts">Pending Position Postings</a> |
        <a href="dashboard.php?action=employer_records">Employer Records</a> |
        <a href="dashboard.php?action=student_workterms">Student Work Terms</a> |

    </nav>

    <hr>
    <main>
        <?php
        switch ($action) {
            case 'home': include 'modules/home.php';
                break;
            case 'pending_posts': include 'modules/pending_posts.php';
                break;
            case 'employer_records': include 'modules/manage_org.php';
                break;
            case 'student_workterms': include 'modules/student_workterms.php';
                break;
            default: include 'modules/home.php';
        }
?>
        <hr>
    </main>
    </body>
</html>
