<?php

 if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && ($_GET['action'] ?? '') === 'view_applicants') {
        $applicationID = filter_var(
            $_POST['application_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $applicationStatus = $_POST['application_status'] ?? '';
        $interviewStatus = $_POST['interview_status'] ?? '';

        if ($applicationID === false
            || !in_array($applicationStatus, ['Pending', 'Accepted', 'Rejected'], true)
            || !in_array($interviewStatus, ['Pending', 'Scheduled', 'Completed'], true)) {
            $_SESSION['application_update_message'] = 'Invalid application or status.';
        } else {
            $stmt2 = $mysqli->prepare("
                UPDATE Applications a
                JOIN Positions p ON a.positionID = p.positionID
                SET a.applicationStatus = ?, a.interviewStatus = ?
                WHERE a.applicationID = ? AND p.employerID = ?
            ");

            $stmt2->execute([
                $applicationStatus,
                $interviewStatus,
                $applicationID,
                $_SESSION['uid']
            ]);

            $_SESSION['application_update_message'] = $stmt2->affected_rows > 0
                ? 'Application statuses updated successfully.'
                : 'No changes were made.';
        }

        header('Location: dashboard.php?action=view_applicants', true, 303);
        exit;
    }

    $stmt1 = $mysqli->prepare("SELECT a.applicationID, s.name AS studentName, s.contactInfo, p.jobTitle,
        a.applicationDate, a.applicationStatus, a.interviewStatus
        FROM Applications a
        JOIN Students s ON a.studentID = s.studentID
        JOIN Positions p ON a.positionID = p.positionID
        WHERE p.employerID = ?
        ORDER BY a.applicationDate DESC");
    $stmt1->execute([$_SESSION['uid']]);
    $applicants = $stmt1->get_result();

?>

<html>
     <h3>Applicants</h3>
     <?php if (isset($_SESSION['application_update_message'])): ?>
         <p role="status">
             <?= htmlspecialchars($_SESSION['application_update_message'], ENT_QUOTES, 'UTF-8') ?>
         </p>
         <?php unset($_SESSION['application_update_message']); ?>
     <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>Student Conact</th>
                    <th>Job Title</th>
                    <th>Application date</th>
                    <th>Application Status</th>
                    <th>Interview Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($application = $applicants->fetch_assoc()): ?>
                    <?php
                    $applicationID = (int) $application['applicationID'];
                    $formID = 'update-application-' . $applicationID;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($application['studentName'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['contactInfo'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['jobTitle'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($application['applicationDate'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <select name="application_status" form="<?= $formID ?>" aria-label="Application status">
                                <?php foreach (['Pending', 'Accepted', 'Rejected'] as $status): ?>
                                    <option value="<?= $status ?>"
                                        <?= $application['applicationStatus'] === $status ? 'selected' : '' ?>>
                                        <?= $status ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="interview_status" form="<?= $formID ?>" aria-label="Interview status">
                                <?php foreach (['Pending', 'Scheduled', 'Completed'] as $status): ?>
                                    <option value="<?= $status ?>"
                                        <?= $application['interviewStatus'] === $status ? 'selected' : '' ?>>
                                        <?= $status ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <form id="<?= $formID ?>" method="post" action="dashboard.php?action=view_applicants">
                                <input type="hidden" name="application_id" value="<?= $applicationID ?>">
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
</html>
