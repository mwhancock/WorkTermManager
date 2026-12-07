<?php
if (!defined('ALLOWED')) {
    die('Direct access is not permitted');
}

$requiredCount = 2;
$allowedWorkTermStatuses = ['In Progress', 'Completed'];
$allowedEvalStatuses = ['Pending', 'Evaluated'];
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_row') {
    $studentID = (int) ($_POST['studentID'] ?? 0);
    $workTermID = (int) ($_POST['workTermID'] ?? 0);
    $workTermStatus = in_array($_POST['workTermStatus'] ?? '', $allowedWorkTermStatuses, true)
        ? $_POST['workTermStatus']
        : 'In Progress';
    $evaluationStatus = in_array($_POST['evaluationStatus'] ?? '', $allowedEvalStatuses, true)
        ? $_POST['evaluationStatus']
        : 'Pending';
    $completedCount = max(0, (int) ($_POST['completedCount'] ?? 0));
    $previousWorkStatus = $_POST['previousWorkTermStatus'] ?? '';

    if ($workTermStatus === 'Completed' && $previousWorkStatus !== 'Completed') {
        $completedCount++;
    } elseif ($workTermStatus === 'In Progress' && $previousWorkStatus === 'Completed') {
        $completedCount = max(0, $completedCount - 1);
    }

    if ($studentID > 0 && $workTermID > 0) {
        $mysqli->begin_transaction();
        try {
            $stmtStudent = $mysqli->prepare("UPDATE Students SET workTermStatus = ? WHERE studentID = ?");
            $stmtStudent->bind_param('si', $workTermStatus, $studentID);
            $stmtStudent->execute();

            $termCompletion = $workTermStatus === 'Completed' ? 'Complete' : 'Active';
            $stmtTerm = $mysqli->prepare("
                UPDATE WorkTerms
                SET evaluationStatus = ?, completionStatus = ?
                WHERE workTermID = ? AND studentID = ?
            ");
            $stmtTerm->bind_param('ssii', $evaluationStatus, $termCompletion, $workTermID, $studentID);
            $stmtTerm->execute();

            $stmtDone = $mysqli->prepare("
                SELECT COUNT(*) AS cnt FROM WorkTerms
                WHERE studentID = ? AND completionStatus = 'Complete'
            ");
            $stmtDone->bind_param('i', $studentID);
            $stmtDone->execute();
            $currentDone = (int) ($stmtDone->get_result()->fetch_assoc()['cnt'] ?? 0);

            if ($completedCount > $currentDone) {
                $diff = $completedCount - $currentDone;
                $stmtPromote = $mysqli->prepare("
                    UPDATE WorkTerms SET completionStatus = 'Complete'
                    WHERE studentID = ? AND completionStatus <> 'Complete'
                    ORDER BY workTermID ASC LIMIT ?
                ");
                $stmtPromote->bind_param('ii', $studentID, $diff);
                $stmtPromote->execute();
            } elseif ($completedCount < $currentDone) {
                $diff = $currentDone - $completedCount;
                $stmtDemote = $mysqli->prepare("
                    UPDATE WorkTerms SET completionStatus = 'Active'
                    WHERE studentID = ? AND completionStatus = 'Complete'
                    ORDER BY workTermID DESC LIMIT ?
                ");
                $stmtDemote->bind_param('ii', $studentID, $diff);
                $stmtDemote->execute();
            }

            $mysqli->commit();
            $feedback = 'Saved changes.';
        } catch (Throwable $e) {
            $mysqli->rollback();
            $feedback = 'Could not save changes.';
        }
    }
}

$sql = "
    SELECT s.studentID, s.name, s.workTermStatus, w.workTermID, p.jobTitle,
        COALESCE(wt_done.completed_count, 0) AS completed_count,
        w.evaluationStatus
    FROM Students s
    INNER JOIN WorkTerms w ON w.workTermID = (
        SELECT w2.workTermID
        FROM WorkTerms w2
        WHERE w2.studentID = s.studentID
        ORDER BY w2.startDate DESC, w2.workTermID DESC
        LIMIT 1
    )
    LEFT JOIN Positions p ON w.positionID = p.positionID
    LEFT JOIN (
        SELECT studentID, COUNT(*) AS completed_count
        FROM WorkTerms
        WHERE completionStatus = 'Complete'
        GROUP BY studentID
    ) wt_done ON s.studentID = wt_done.studentID
    WHERE s.workTermStatus = 'In Progress'
       OR w.completionStatus = 'Active'
       OR w.evaluationStatus = 'Pending'
    ORDER BY s.name ASC
";

$stmt = $mysqli->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<h3>Work-Term Evaluations</h3>
<?php if ($feedback !== ''): ?>
<p><?= htmlspecialchars($feedback) ?></p>
<?php endif; ?>

<table id="wt_evaluations">
    <thead>
        <tr>
            <th>Student</th>
            <th>Job Title</th>
            <th>Work-Term Status</th>
            <th>Completed / Required</th>
            <th>Evaluation</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <?php
            $sId = (int) $row['studentID'];
            $wId = (int) $row['workTermID'];
            $workStatus = in_array($row['workTermStatus'] ?? '', $allowedWorkTermStatuses, true)
                ? $row['workTermStatus']
                : 'In Progress';
            $completed = (int) ($row['completed_count'] ?? 0);
            $evalStatus = in_array($row['evaluationStatus'] ?? '', $allowedEvalStatuses, true)
                ? $row['evaluationStatus']
                : 'Pending';
        ?>
        <tr>
            <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['jobTitle'] ?? '') ?></td>
            <td>
                <select name="workTermStatus" form="form-<?= $sId ?>">
                    <?php foreach ($allowedWorkTermStatuses as $opt): ?>
                    <option value="<?= $opt ?>" <?= $workStatus === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" name="completedCount" form="form-<?= $sId ?>" min="0" max="20" value="<?= $completed ?>"> / <?= $requiredCount ?>
            </td>
            <td>
                <select name="evaluationStatus" form="form-<?= $sId ?>">
                    <?php foreach ($allowedEvalStatuses as $opt): ?>
                    <option value="<?= $opt ?>" <?= $evalStatus === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <form id="form-<?= $sId ?>" method="POST">
                    <input type="hidden" name="action" value="save_row">
                    <input type="hidden" name="studentID" value="<?= $sId ?>">
                    <input type="hidden" name="workTermID" value="<?= $wId ?>">
                    <input type="hidden" name="previousWorkTermStatus" value="<?= htmlspecialchars($workStatus) ?>">
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
