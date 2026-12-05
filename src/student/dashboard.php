<<?php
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
        case 'home' :
            include 'modules/home.php';
            break;
        case 'student_profile' :
            include 'modules/student_profile.php';
            break;
        case 'view_jobs' :
            include 'modules/view_jobs.php';
            break;
        case 'view_records' :
            include 'modules/view_records.php';
            break;
        default :
            include 'modules/home.php';
    }
    ?>
        <h3>Available Positions</h3>
        <form id="filters" method="get">
            <label>Search by job title
                <input type="search" name="keyword" placeholder="e.g. technician">
            </label>
            <label>Employer
                <select name="employer"><option value="">All employers</option></select>









                   </label>
            <label>Location
                <select name="location"><option value="">All locations</option></select>
            </label>
            <label>Semester
                <select name="semester"><option value="">All semesters</option></select>
            </label>
            <label>Job type
                <select name="type"><option value="">All types</option></select>
            </label>
            <button type="submit">Search positions</button>
            <button type="reset">Clear filters</button>
        </form>
        <hr>
        <table>
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employer</th>
                    <th>Industry</th>
                    <th>Location</th>
                    <th>Semester</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sample</td>
                    <th>Sample</td>
                    <th>Sample</td>
                    <th>Sample</td>
                    <th>Sample</td>
                    <td>Sample</td>
                    <td><button>Apply</button></td>
                </tr>
            </tbody>
        </table>
        <hr>
        <h3>My Applications</h3>
        <table>
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employer</th>
                    <th>Application date</th>
                    <th>Application status</th>
                    <th>Interview status</th>
                </tr>
            </thead>
            <tbody>
              <tr>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
              </tr>
            </tbody>
        </table>
        <hr>
        <h3>Work Term Records</h3>
        <table>
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employer</th>
                    <th>Work-term start date</th>
                    <th>Work-term end date</th>
                    <th>Status</th>
                    <th>Evaluation</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sample</td>
                    <td>Sample</td>
                    <td>Sample</td>
                    <td>Sample</td>
                    <td>Sample</td>
                </tr>
          </tbody>
        </table>
    </main>

</body>

</html>
