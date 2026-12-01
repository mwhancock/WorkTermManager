<?php
session_start();

if (($_SESSION['type'] ?? '') !== 'Employer') {
    header('Location: ../index.php');
    exit;
}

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
        <h1>Employer Dashboard</h1>
        <hr>
        <h2>Welcome <?php echo $name; ?></h2>
    </header>

    <main>
        <h3>Employer Details</h3>
        <form id="details" method="get">
            <label>Organization:
                <input type="text" name="orgName" placeholder="Sample">
            </label>
            <label>Industry:
                <input type="text" name="industrySector" placeholder="Sample">
            </label>
            <label>Email
                <input type="text" name="email" placeholder="Sample">
            </label>
            <label>Contact Person:
                <input type="text" name="contactPerson" placeholder="Sample">
            </label>
            <button type="submit">Update details</button>
        </form>
        <hr>
        <h3>Positions</h3>
        <h4>Add new Position</h4>
        <form id="positions" method="get">
            <label>Job Title:
                <input type="text" name="jobTitle" placeholder="Sample">
            </label>
            <label>Semester:
                <input type="text" name="semesterOffered" placeholder="Sample">
            </label>
            <label>Location:
                <input type="text" name="location" placeholder="Sample">
            </label>
            <label>Salary:
                <input type="text" name="salary" placeholder="Sample">
            </label>
            <label>Number of Openings:
                <select name="numOfOpenings">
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
              <tr>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
                  <td>Sample</td>
              </tr>
            </tbody>
        </table>
        <hr>
        <h3>Applicants</h3>
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>Job Title</th>
                    <th>Application date</th>
                    <th>Interview Status</th>
                    <th>Application Status</th>
                    <th>Student Info</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sample</td>
                    <td>Sample</td>
                    <td>Sample</td>
                    <td>
                        <select name="interviewStatus">
                            <option value="Pending">Pending</option>
                            <option value="Scheduled">Accepted</option>
                            <option value="Completed">Rejected</option>
                        </select>
                    </td>
                    <td>
                        <select name="applicationStatus">
                            <option value="Pending">Pending</option>
                            <option value="Accepted">Accepted</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </td>
                    <td><button type="submit" id="viewStudent">View Student Info</button></td>
                    <td><button type="submit" id="updateApplication">Update</button></td>
                </tr>
          </tbody>
        </table>
    </main>

</body>

</html>
