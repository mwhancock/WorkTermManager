<?php

     if (!defined('ALLOWED')) {
        die('Direct access is not permitted');
        }

    //Pending Applicants form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && ($_GET['action'] ?? '') === 'view_applicants'
        && isset($_POST['application_id'])) {

        //Ensures that the applicationID is an int
        $applicationID = filter_var(
            $_POST['application_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $applicationStatus = $_POST['application_status'] ?? '';
        $interviewStatus = $_POST['interview_status'] ?? '';

        //Checks for valid status
        if ($applicationID === false
            || !in_array($applicationStatus, ['Pending', 'Accepted', 'Rejected'], true)
            || !in_array($interviewStatus, ['Pending', 'Scheduled', 'Completed'], true)) {
            $_SESSION['application_update_message'] = 'Invalid application or status.';
        } else {
            //Prepares updating statuses in Applications
            $updateAppStmt = $mysqli->prepare("
                UPDATE Applications a
                JOIN Positions p ON a.positionID = p.positionID
                SET a.applicationStatus = ?, a.interviewStatus = ?
                WHERE a.applicationID = ? AND p.employerID = ?
            ");

            $mysqli->begin_transaction();

            try {
                //Lock the position while checking and assigning its openings.
                $positionStmt = $mysqli->prepare("
                    SELECT a.studentID, a.positionID, p.numOfOpenings, p.positionStatus
                    FROM Applications a
                    JOIN Positions p ON a.positionID = p.positionID
                    WHERE a.applicationID = ? AND p.employerID = ?
                    FOR UPDATE
                ");
                $positionStmt->execute([$applicationID, $_SESSION['uid']]);
                $position = $positionStmt->get_result()->fetch_assoc();

                if (!$position) {
                    throw new DomainException('Application could not be found.');
                }

                $createWorkTerm = false;
                //Checks for valid position opening if the applicationStatus has been changed to accepted
                if ($applicationStatus === 'Accepted') {
                    $countStmt = $mysqli->prepare("
                        SELECT COUNT(*) AS workTermCount,
                               COUNT(CASE WHEN studentID = ? THEN 1 END) AS studentWorkTermCount
                        FROM WorkTerms
                        WHERE positionID = ?
                    ");
                    $countStmt->execute([$position['studentID'], $position['positionID']]);
                    $counts = $countStmt->get_result()->fetch_assoc();

                    $workTermCount = (int) $counts['workTermCount'];
                    $openings = (int) $position['numOfOpenings'];
                    $createWorkTerm = (int) $counts['studentWorkTermCount'] === 0;

                    if ($createWorkTerm
                        && ($position['positionStatus'] !== 'Open' || $workTermCount >= $openings)) {
                        throw new DomainException('This position has no available openings.');
                    }
                }

                $updateAppStmt->execute([
                    $applicationStatus,
                    $interviewStatus,
                    $applicationID,
                    $_SESSION['uid']
                ]);

                $applicationChanged = $updateAppStmt->affected_rows > 0;

                if ($createWorkTerm) {
                    $createStmt = $mysqli->prepare("
                        INSERT INTO WorkTerms (
                            studentID, positionID, completionStatus, evaluationStatus
                        )
                        VALUES (?, ?, 'Active', 'Pending')
                    ");
                    $createStmt->execute([$position['studentID'], $position['positionID']]);

                    if ($workTermCount + 1 === $openings) {
                        $fillStmt = $mysqli->prepare("
                            UPDATE Positions
                            SET positionStatus = 'Filled'
                            WHERE positionID = ? AND employerID = ?
                        ");
                        $fillStmt->execute([$position['positionID'], $_SESSION['uid']]);
                    }
                }

                $mysqli->commit();

                $_SESSION['application_update_message'] = $createWorkTerm
                    ? 'Application accepted and work term created.'
                    : ($applicationChanged ? 'Application statuses updated successfully.' : 'No changes were made.');
            } catch (DomainException $e) {
                $mysqli->rollback();
                $_SESSION['application_update_message'] = $e->getMessage();
            } catch (mysqli_sql_exception $e) {
                $mysqli->rollback();
                error_log($e->getMessage());
                $_SESSION['application_update_message'] = 'The application could not be updated.';
            }
        }

        header('Location: dashboard.php?action=view_applicants', true, 303);
        exit;
    }
    else if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && ($_GET['action'] ?? '') === 'view_applicants'
        && isset($_POST['workterm_ID'])) {

        $workTermID = filter_var(
            $_POST['workterm_ID'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';

        $isValidDate = static function ($value): bool {
            if (!is_string($value)
                || !preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $value, $parts)) {
                return false;
            }

            return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
        };

        if ($workTermID === false || !$isValidDate($startDate) || !$isValidDate($endDate)) {
            $_SESSION['workterm_update_message'] = 'Enter a valid start and end date.';
        } elseif ($endDate < $startDate) {
            $_SESSION['workterm_update_message'] = 'The end date must be on or after the start date.';
        } else {
            $updateWorkTermStmt = $mysqli->prepare("
                UPDATE WorkTerms w
                JOIN Positions p ON w.positionID = p.positionID
                SET w.startDate = ?, w.endDate = ?
                WHERE w.workTermID = ?
                  AND p.employerID = ?
                  AND w.completionStatus = 'Active'
            ");

            $updateWorkTermStmt->execute([
                $startDate,
                $endDate,
                $workTermID,
                $_SESSION['uid']
            ]);

            $_SESSION['workterm_update_message'] = $updateWorkTermStmt->affected_rows > 0
                ? 'Work-term dates updated successfully.'
                : 'No changes were made.';
        }

        header('Location: dashboard.php?action=view_applicants', true, 303);
        exit;
    }

    $pendingAppStmt = $mysqli->prepare("SELECT a.applicationID, s.name AS studentName, s.contactInfo, p.jobTitle,
        a.applicationDate, a.applicationStatus, a.interviewStatus
        FROM Applications a
        JOIN Students s ON a.studentID = s.studentID
        JOIN Positions p ON a.positionID = p.positionID
        WHERE p.employerID = ? AND a.applicationStatus = 'Pending'
        ORDER BY a.applicationDate DESC");
    $pendingAppStmt->execute([$_SESSION['uid']]);
    $applicants = $pendingAppStmt->get_result();

    $activeWorkStmt = $mysqli->prepare("SELECT w.workTermID, s.name AS studentName, s.contactInfo,
        p.jobTitle, w.startDate, w.endDate, w.completionStatus
        FROM WorkTerms w
        JOIN Students s ON w.studentID = s.studentID
        JOIN Positions p on w.positionID = p.positionID
        WHERE p.employerID = ? AND w.completionStatus = 'Active'
        ");
    $activeWorkStmt->execute([$_SESSION['uid']]);
    $activeHires = $activeWorkStmt->get_result();

?>


<h3>Pending Applicants</h3>
<?php if (isset($_SESSION['application_update_message'])): ?>
    <p role="status">
        <?= htmlspecialchars($_SESSION['application_update_message']) ?>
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
                <td><?= htmlspecialchars($application['studentName'] ?? '') ?></td>
                <td><?= htmlspecialchars($application['contactInfo'] ?? '') ?></td>
                <td><?= htmlspecialchars($application['jobTitle'] ?? '') ?></td>
                <td><?= htmlspecialchars($application['applicationDate'] ?? '') ?></td>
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
<hr>
<h3>Current Hires</h3>
<?php if (isset($_SESSION['workterm_update_message'])): ?>
    <p role="status">
        <?= htmlspecialchars($_SESSION['workterm_update_message']) ?>
    </p>
    <?php unset($_SESSION['workterm_update_message']); ?>
<?php endif; ?>
<?php if ($activeHires->num_rows === 0): ?>
    <p>There are no hires for your organization.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Student</th>
                <th scope="col">Job Title</th>
                <th scope="col">Start Date</th>
                <th scope="col">End Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($activeHire = $activeHires->fetch_assoc()): ?>
            <?php
            $hireID = (int) $activeHire['workTermID'];
            $formID2 = 'update-workterms-' . $hireID;
            ?>
                <tr>
                    <td><?= htmlspecialchars($activeHire['studentName'] ?? '') ?></td>
                    <td><?= htmlspecialchars($activeHire['jobTitle'] ?? '') ?></td>
                    <td>
                        <input type="date" name="start_date" form="<?= $formID2 ?>"
                               value="<?= htmlspecialchars($activeHire['startDate'] ?? '') ?>"
                               aria-label="Start date" required>
                    </td>
                    <td>
                        <input type="date" name="end_date" form="<?= $formID2 ?>"
                               value="<?= htmlspecialchars($activeHire['endDate'] ?? '') ?>"
                               aria-label="End date" required>
                    </td>
                    <td>
                        <form id="<?= $formID2 ?>" method="post" action="dashboard.php?action=view_applicants">
                            <input type="hidden" name="workterm_ID" value="<?= $hireID ?>">
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>
