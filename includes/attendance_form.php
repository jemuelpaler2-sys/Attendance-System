<?php

declare(strict_types=1);

/**
 * Reusable daily attendance marking UI (class scoped).
 *
 * Expected variables:
 *  $attendanceClasses      array
 *  $attendanceSelectedId   int
 *  $attendanceDate         string (Y-m-d)
 *  $attendanceRoster       array
 *  $attendanceClass        array|null
 *  $attendanceFilterPath   string (e.g. 'teacher/attendance.php')
 *  $attendanceHasExisting  int  (students already recorded for this date)
 */

$attendanceSelectedId = (int) ($attendanceSelectedId ?? 0);
$attendanceDate = $attendanceDate ?? date('Y-m-d');
$attendanceRoster = $attendanceRoster ?? [];
$attendanceClass = $attendanceClass ?? null;
$attendanceFilterPath = $attendanceFilterPath ?? 'admin/attendance.php';
$attendanceHasExisting = (int) ($attendanceHasExisting ?? 0);
$attendanceIsNoClass = is_weekend($attendanceDate);
$counts = attendance_counts($attendanceRoster);
$totalEnrolled = count($attendanceRoster);
$today = date('Y-m-d');

$statusOptions = ['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent'];
foreach ($attendanceRoster as $studentRow) {
    if (($studentRow['status'] ?? '') === 'excused') {
        $statusOptions['excused'] = 'Excused';
        break;
    }
}
?>

<div class="card mb-24" style="padding:18px 20px">
    <form method="get" action="<?= e(url($attendanceFilterPath)) ?>" class="attendance-toolbar" data-auto-submit>
        <div class="field is-static">
            <select name="class" required>
                <option value="" disabled <?= $attendanceSelectedId === 0 ? 'selected' : '' ?>>Choose class</option>
                <?php foreach ($attendanceClasses as $class): ?>
                    <option value="<?= (int) $class['id'] ?>" <?= $attendanceSelectedId === (int) $class['id'] ? 'selected' : '' ?>>
                        <?= e($class['name']) ?> (<?= (int) $class['student_count'] ?> student<?= (int) $class['student_count'] === 1 ? '' : 's' ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="select-arrow material-icons-round">expand_more</span>
            <label>Class</label>
        </div>

        <div class="field is-static">
            <input type="date" name="date" value="<?= e($attendanceDate) ?>" max="<?= e($today) ?>" required>
            <label>Attendance date</label>
        </div>

        <button class="btn btn-filled" type="submit">
            <span class="material-icons-round">fact_check</span>
            Load roster
        </button>
    </form>
</div>

<?php if (!$attendanceClasses): ?>
    <div class="card">
        <div class="empty-state">
            <span class="material-icons-round">event_busy</span>
            <strong>No classes available</strong>
            <p>There are no active classes assigned to you yet. Ask an administrator to assign you as an adviser or subject teacher.</p>
        </div>
    </div>
<?php elseif ($attendanceSelectedId === 0 || !$attendanceClass): ?>
    <div class="card">
        <div class="empty-state">
            <span class="material-icons-round">play_lesson</span>
            <strong>Select a class to begin</strong>
            <p>Choose a class above, then pick a date to load the enrolled students and mark their attendance.</p>
        </div>
    </div>
<?php elseif ($attendanceIsNoClass): ?>
    <div class="card">
        <div class="empty-state">
            <span class="material-icons-round">event_busy</span>
            <strong>No Class</strong>
            <p><?= e(format_date($attendanceDate, 'l, F j, Y')) ?> falls on a weekend. Attendance is not recorded on Saturdays or Sundays.</p>
        </div>
    </div>
<?php else: ?>
    <?php if ($attendanceHasExisting > 0): ?>
        <div class="info-banner mb-24">
            <span class="material-icons-round">history</span>
            <div>
                <strong>Attendance already recorded</strong>
                <span>This class already has <?= $attendanceHasExisting ?> saved record<?= $attendanceHasExisting === 1 ? '' : 's' ?> for <?= e(format_date($attendanceDate, 'M j, Y')) ?>. You can review and update the existing entries below.</span>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-toolbar">
            <div class="table-toolbar-title">
                <span class="material-icons-round">groups</span>
                <div>
                    <div><?= e($attendanceClass['name']) ?></div>
                    <div class="text-sm text-tertiary" style="font-weight:400;margin-top:2px">
                        <?= e(format_date($attendanceDate, 'l, F j, Y')) ?>
                        <?= $attendanceClass['adviser_name'] ? ' &middot; ' . e($attendanceClass['adviser_name']) : '' ?>
                    </div>
                </div>
                <span class="count"><?= $totalEnrolled ?> student<?= $totalEnrolled === 1 ? '' : 's' ?> enrolled</span>
            </div>
            <div class="row">
                <span class="chip <?= $attendanceDate === $today ? 'chip-present' : 'chip-muted' ?>">
                    <span class="material-icons-round"><?= $attendanceDate === $today ? 'today' : 'history' ?></span>
                    <?= $attendanceDate === $today ? 'Today' : 'Past date' ?>
                </span>
            </div>
        </div>

        <form id="attendanceForm"
              method="post"
              action="<?= e(url($attendanceFilterPath)) ?>"
              data-attendance-form
              data-attendance-date="<?= e($attendanceDate) ?>"
              data-has-existing="<?= $attendanceHasExisting > 0 ? '1' : '0' ?>"
              data-total="<?= $totalEnrolled ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="save_attendance" value="1">
            <input type="hidden" name="class_id" value="<?= (int) $attendanceSelectedId ?>">
            <input type="hidden" name="attendance_date" value="<?= e($attendanceDate) ?>">

            <div class="card-head" style="padding:18px 20px 0;margin-bottom:10px">
                <div class="attendance-summary" data-attendance-summary>
                    <span class="chip chip-present"><span class="material-icons-round">check_circle</span>Present <strong data-summary="present"><?= $counts['present'] ?></strong></span>
                    <span class="chip chip-late"><span class="material-icons-round">schedule</span>Late <strong data-summary="late"><?= $counts['late'] ?></strong></span>
                    <span class="chip chip-absent"><span class="material-icons-round">cancel</span>Absent <strong data-summary="absent"><?= $counts['absent'] ?></strong></span>
                    <span class="chip chip-excused"><span class="material-icons-round">info</span>Excused <strong data-summary="excused"><?= $counts['excused'] ?></strong></span>
                </div>
                <button class="btn btn-outlined btn-sm" type="button" data-mark-all-present>
                    <span class="material-icons-round">done_all</span>
                    Mark all present
                </button>
            </div>

            <div class="attendance-list" style="padding:0 20px">
                <?php if (!$attendanceRoster): ?>
                    <div class="empty-state">
                        <span class="material-icons-round">person_off</span>
                        <strong>No enrolled students</strong>
                        <p>This class does not have any enrolled students yet. Enroll students from the administrator account before marking attendance.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($attendanceRoster as $student):
                        $sid = (int) $student['id'];
                        $status = $student['status'];
                    ?>
                        <div class="attendance-row" data-student-id="<?= $sid ?>">
                            <div class="cell-main">
                                <span class="avatar sm" style="background: <?= e(avatar_color($student['avatar_color'])) ?>">
                                    <?= e(initials($student['full_name'])) ?>
                                </span>
                                <div class="cell-meta">
                                    <strong><?= e($student['full_name']) ?></strong>
                                    <span><?= e($student['student_no']) ?></span>
                                </div>
                            </div>

                            <div class="status-picker" role="radiogroup" aria-label="Attendance status for <?= e($student['full_name']) ?>">
                                <?php foreach ($statusOptions as $value => $label):
                                    $meta = status_meta($value);
                                ?>
                                    <input type="radio" id="status-<?= $sid ?>-<?= $value ?>" name="entries[<?= $sid ?>][status]"
                                           value="<?= $value ?>" <?= $status === $value ? 'checked' : '' ?>>
                                    <label for="status-<?= $sid ?>-<?= $value ?>">
                                        <span class="material-icons-round"><?= $meta['icon'] ?></span>
                                        <?= $label ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <div class="remark-cell">
                                <input class="remark-input" type="text" name="entries[<?= $sid ?>][remarks]"
                                       value="<?= e($student['remarks'] ?? '') ?>" maxlength="255"
                                       placeholder="Add remark (optional)"
                                       aria-label="Remarks for <?= e($student['full_name']) ?>">
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($attendanceRoster): ?>
                <div class="attendance-actions">
                    <div class="save-state" id="saveState">
                        <span class="material-icons-round">edit_note</span>
                        <span id="saveStateText">Click Save attendance to store changes</span>
                    </div>
                    <div class="row">
                        <button class="btn btn-text" type="button" onclick="window.location.reload()">
                            <span class="material-icons-round">refresh</span>
                            Reset
                        </button>
                        <button class="btn btn-filled" type="submit" id="saveAttendanceBtn">
                            <span class="material-icons-round">save</span>
                            Save attendance
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </form>
    </div>
<?php endif; ?>
