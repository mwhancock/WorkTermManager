<!DOCTYPE html>

<html>

<head>

<title>Student Work Terms</title>
<link rel="stylesheet" href="./css/styles.css">

</head>

<body>
    <header>
        <h1>Student Work Term System</h1>
    </header>

    <main>
        <form action="login.php" method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <button type="submit" name="role" value="Student">Student</button>
            <button type="submit" name="role" value="Employer">Employer</button>
            <button type="submit" name="role" value="Coordinator">Coordinator</button>
        </form>
        <a href="employer/create_employer.php">Need an Employer account?</a>
    </main>

    <?php if (($_GET['error'] ?? '') === 'invalid') : ?>
        <p>Enter an email that matches one account for the selected role.</p>
    <?php endif; ?>

</body>

</html>
