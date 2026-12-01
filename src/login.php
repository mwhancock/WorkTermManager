<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$emailInput = $_POST['email'] ?? '';
$email = is_string($emailInput) ? trim($emailInput) : '';
$role = $_POST['role'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || !in_array($role, ['Student', 'Employer', 'Coordinator'], true)) {
    header('Location: index.php?error=invalid');
    exit;
}

switch ($role) {
    case 'Student':
        $sql = 'SELECT studentID AS uid, name
                FROM Students
                WHERE contactInfo = ?';
        break;

    case 'Employer':
        $sql = 'SELECT employerID AS uid, orgName AS name
                FROM Employers
                WHERE contactInfo = ?';
        break;

    case 'Coordinator':
        $sql = 'SELECT coordinatorID AS uid, name
                FROM CoopCoordinators
                WHERE contactInfo = ?';
        break;
}

require __DIR__ . '/includes/db_connect.php';

$stmt = $mysqli->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: index.php?error=invalid');
    exit;
}

$user = $result->fetch_assoc();

session_regenerate_id(true);
$_SESSION['uid'] = $user['uid'];
$_SESSION['name'] = $user['name'];
$_SESSION['email'] = $email;
$_SESSION['type'] = $role;

$dashboards = [
    'Student'     => 'student/dashboard.php',
    'Employer'    => 'employer/dashboard.php',
    'Coordinator' => 'coordinator/dashboard.php',
];

header('Location: ' . $dashboards[$role]);
exit;

?>

