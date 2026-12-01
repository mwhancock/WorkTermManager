<?php

 if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}
?>

<html>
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
</html>
