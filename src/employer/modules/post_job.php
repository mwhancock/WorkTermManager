<?php

 if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

// 1. Process the form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt2 = $mysqli->prepare("INSERT INTO Positions (employerID, jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt2->execute([
        $_SESSION['uid'],
        $_POST['job_title'],
        $_POST['semester_offered'],
        $_POST['location'],
        $_POST['salary'],
        $_POST['num_openings'],
        ]);
    header("Location: dashboard.php?action=post_job");
    exit();
}

// 2. ALWAYS fetch the data for the table
$stmt1 = $mysqli->prepare("SELECT jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus
    FROM Positions
    WHERE employerID = ?");
$stmt1->execute([$_SESSION['uid']]);
$table_data = $stmt1->get_result();
?>

<html>
    <h3>Positions</h3>
        <h4>Add new Position</h4>
        <form id="Positions" method="post">
            <label>Job Title:
                <input type="text" name="job_title" placeholder="e.g. Junior Technician">
            </label>
            <label>Semester:
                <input type="text" name="semester_offered" placeholder="e.g. Winter 2027">
            </label>
            <label>Location:
                <input type="text" name="location" placeholder="e.g. St. John's, NL">
            </label>
            <label>Salary:
                <input type="number" step="0.01" name="salary" placeholder="e.g. 20.00 (hourly)">
            </label>
            <label>Number of Openings:
                <select name="num_openings">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                </select>
            </label>
            <button type="submit">Add position</button>
        </form>
        <h4>Positions Offered</h4>
        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Semester</th>
                    <th>Location</th>
                    <th>Salary</th>
                    <th>Openings</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                    <?php
                    // Check if $table_data is valid before calling fetch_assoc
                    if ($table_data) {
                        while ($row = $table_data->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['jobTitle']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['semesterOffered']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['location']) . "</td>";
                            echo "<td>" . number_format((float)$row['salary'], 2) . "</td>";
                            echo "<td>" . htmlspecialchars($row['positionStatus']) . "</td>";
                            echo "</tr>";
                        }
                    }
                    ?>
            </tbody>
        </table>
</html>
