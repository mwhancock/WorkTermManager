<!DOCTYPE html>
<html>
    <head>
        <title>Coordiator Dashbaord</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <aside>
            <nav>
                <ul>
                    <li><a href="#overview">Overview</a></li>
                    <li><a href="#postings">Position Postings</a></li>
                    <li><a href="#employers">Employers</a></li>
                    <li><a href="#students">Students</a></li>
                    <li><a href="#reports">Reports</a></li>
                </ul>
            </nav>
        </aside>
    <div>
        <header>
            <h1>Co-op Coordinator Dashboard</h1>
            <div>
                <span>Coordinator Name</span>
                <button type="button">Log Out</button>
            </div>
        </header>
    <main>
        <section id="overview">
            <!-- Show active work terms-->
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
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                  </tr>
                </tbody>
            </table>
        </section>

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
                    </tr>
                </thead>
                <tbody>
                  <tr>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td>Sample</td>
                      <td><button type="submit" id="approvePosition">Approve</button></td>
                      <td><button type="submit" id="rejectPosition">Reject</button></td>
                  </tr>
                </tbody>
            </table>
        </section>

        <section id="employers">
            <h2>Employer Records</h2>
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
        </section>

        <section id="students">
            <h2>Student Workterms</h2>
        </section>

        <section id="reports">
            <h2>Hiring and Application Reports</h2>
        </section>
    </main>
    </div>

</body>
</html>
