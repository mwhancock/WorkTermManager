<?php
session_start();

//AI-assisted input validation
$fields = [
    'org_name'        => 'Organization name',
    'industry_sector' => 'Industry sector',
    'email'           => 'Email',
    'contact_person'  => 'Contact person',
];

$values = array_fill_keys(array_keys($fields), '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field => $label) {
        $submitted = $_POST[$field] ?? '';
        $values[$field] = is_string($submitted) ? trim($submitted) : '';

        if ($values[$field] === '') {
            $errors[] = "$label is required.";
        } elseif (mb_strlen($values[$field], 'UTF-8') > ($field === 'email' ? 64 : 32)) {
            $errors[] = "$label is too long.";
        }
    }

    if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (!$errors) {
        try {
            require __DIR__ . '/../includes/db_connect.php';

            //Check if the email is available
            $checkStmt = $mysqli->prepare("
                SELECT employerID
                FROM Employers
                WHERE contactInfo = ?
                LIMIT 1
            ");
            $checkStmt->execute([$values['email']]);

            if ($checkStmt->get_result()->num_rows > 0) {
                $errors[] = 'An employer account already uses that email.';
            } else {
                //Insert new employer
                $insertStmt = $mysqli->prepare("
                    INSERT INTO Employers (
                        orgName, industrySector, contactInfo, contactPerson, employerStatus
                    )
                    VALUES (?, ?, ?, ?, 'Potential')
                ");
                $insertStmt->execute([
                    $values['org_name'],
                    $values['industry_sector'],
                    $values['email'],
                    $values['contact_person'],
                ]);

                //Get the auto-incremented employerID and start employer session
                $employerID = $mysqli->insert_id;

                session_regenerate_id(true);
                $_SESSION['uid'] = $employerID;
                $_SESSION['name'] = $values['org_name'];
                $_SESSION['email'] = $values['email'];
                $_SESSION['type'] = 'Employer';

                header('Location: dashboard.php', true, 303);
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $errors[] = 'The account could not be created. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Student Work Terms - New Employer</title>
<link rel="stylesheet" href="../styles/styles.css">

</head>

    <body>
        <header>
            <h1>Create Employer Account</h1>
        </header>
        <hr>
        <main>
            <?php if ($errors) : ?>
                <ul role="alert">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form id="new_employer" method="post">
                <label>Organization Name:
                    <input type="text" name="org_name" required maxlength="32"
                           value="<?= htmlspecialchars($values['org_name']) ?>">
                </label>

                <label>Industry Sector:
                    <input type="text" name="industry_sector" required maxlength="32"
                           value="<?= htmlspecialchars($values['industry_sector']) ?>">
                </label>

                <label>Email:
                    <input type="email" name="email" required maxlength="64"
                           value="<?= htmlspecialchars($values['email']) ?>">
                </label>

                <label>Contact Person:
                    <input type="text" name="contact_person" required maxlength="32"
                           value="<?= htmlspecialchars($values['contact_person']) ?>">
                </label>

                <button type="submit">Create Account</button>
            </form>
        </main>
    </body>
</html>
