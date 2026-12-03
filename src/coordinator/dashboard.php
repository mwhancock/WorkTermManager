<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Co-op Coordinator Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Co-op Coordinator Dashboard</h1>
        <p>Coordinator Name | <button type="button">Log Out</button></p>
    </header>
    <hr>

    <nav>
        <a href="#overview">Overview</a> |
        <a href="#postings">Position Postings</a> |
        <a href="#employers">Employers</a> |
        <a href="#students">Students</a> |
        <a href="#reports">Reports</a>
    </nav>
    <hr>

    <main>
        <section id="overview">
            <h2>Placement Overview</h2>
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Employer</th>
                        <th>Job Title</th>
                        <th>Semester</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sample Student</td>
                        <td>Sample Org</td>
                        <td>Junior Technician</td>
                        <td>Winter 2027</td>
                        <td>St. John's, NL</td>
                    </tr>
                </tbody>
            </table>
        </section>
        <hr>

        <section id="postings">
            <h2>Pending Position Postings</h2>
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Semester</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Openings</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Junior Developer</td>
                        <td>Winter 2027</td>
                        <td>St. John's, NL</td>
                        <td>$22.00/hr</td>
                        <td>2</td>
                        <td>
                            <button type="button" class="approve-position">Approve</button>
                            <button type="button" class="reject-position">Reject</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
        <hr>

        <section id="employers">
            <h2>Employer Records</h2>
            <table>
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Industry</th>
                        <th>Contact Email</th>
                        <th>Contact Person</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sample Org</td>
                        <td>Software &amp; IT</td>
                        <td>contact@example.com</td>
                        <td>Alex Morgan</td>
                        <td>Active</td>
                    </tr>
                </tbody>
            </table>
        </section>
        <hr>

        <section id="students">
            <h2>Student Workterms</h2>
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Work Term</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sample Student</td>
                        <td>Software Engineering</td>
                        <td>Work Term 1</td>
                        <td>Placed</td>
                    </tr>
                </tbody>
            </table>
        </section>
        <hr>

        <section id="reports">
            <h2>Hiring and Application Reports</h2>
            <ul>
                <li>Total Active Postings: 12</li>
                <li>Pending Approvals: 3</li>
                <li>Placement Rate: 85%</li>
            </ul>
        </section>
    </main>
</body>
</html>