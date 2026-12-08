<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$emailInput = $_POST['email'] ?? '';
$email = is_string($emailInput) ? trim($emailInput) : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=invalid');
    exit;
}

require __DIR__ . '/includes/db_connect.php';

//LOGIN LOGIC MADE WITHT THE ASSISTANCE OF GEN AI
$lookups = [
    'Student'     => 'SELECT studentID AS uid, name FROM Students WHERE contactInfo = ?',
    'Employer'    => 'SELECT employerID AS uid, orgName AS name FROM Employers WHERE contactInfo = ?',
    'Coordinator' => 'SELECT coordinatorID AS uid, name FROM CoopCoordinators WHERE contactInfo = ?',
];

$matches = [];
$duplicate = false;

foreach ($lookups as $matchRole => $sql) {
    $stmt = $mysqli->prepare($sql);
    $stmt->execute([$email]);
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $matches[$matchRole] = $result->fetch_assoc();
    } elseif ($result->num_rows > 1) {
        $matches[$matchRole . '-duplicate'] = true;   // duplicate email, treat as invalid
    }
}

if ($duplicate || count($matches) !== 1) {
    header('Location: index.php?error=invalid');
    exit;
}

$role = array_key_first($matches);
$user = $matches[$role];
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

