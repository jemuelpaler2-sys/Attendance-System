<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/attendance_helpers.php';

require_role('teacher');

$pdo = db();
$user = current_user();
$teacherId = (int) $user['id'];

/* Save daily attendance with a standard form submission. */
if (is_post() && post_param('save_attendance') === '1') {
    require_csrf('teacher/attendance.php');

    $classId = post_int('class_id');
    $postDate = post_param('attendance_date');
    $entries = $_POST['entries'] ?? [];

    $class = attendance_class_access($pdo, $classId, 'teacher', $teacherId);

    if (!$class || !is_valid_date($postDate) || !is_array($entries) || $postDate > date('Y-m-d')) {
        flash('Could not save attendance. Please check the class and date.', 'error');
        redirect('teacher/attendance.php');
    }

    if (is_weekend($postDate)) {
        flash('No Class: attendance cannot be recorded on Saturdays or Sundays.', 'error');
        redirect('teacher/attendance.php?' . http_build_query(['class' => $classId, 'date' => $postDate]));
    }

    try {
        $saved = save_attendance($pdo, $classId, $postDate, $entries, $teacherId);
        flash('Attendance saved for ' . $saved . ' student' . ($saved === 1 ? '' : 's') . '.', 'success');
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'error');
    } catch (Throwable $e) {
        flash('Could not save attendance. Please try again.', 'error');
    }

    redirect('teacher/attendance.php?' . http_build_query(['class' => $classId, 'date' => $postDate]));
}

$classes = attendance_classes($pdo, $teacherId);
$selectedId = get_int('class');
$attendanceDate = get_param('date', date('Y-m-d'));

if (!is_valid_date($attendanceDate) || $attendanceDate > date('Y-m-d')) {
    $attendanceDate = date('Y-m-d');
}

$attendanceClass = null;
$roster = [];
$hasExisting = 0;

if ($selectedId > 0) {
    $attendanceClass = attendance_class_access($pdo, $selectedId, 'teacher', $teacherId);
    if (!$attendanceClass) {
        flash('That class could not be found or is not assigned to you.', 'error');
        $selectedId = 0;
    } elseif (!is_weekend($attendanceDate)) {
        $roster = attendance_roster($pdo, $selectedId, $attendanceDate);
        $hasExisting = attendance_recorded_count($roster);
    }
}

$attendanceClasses = $classes;
$attendanceSelectedId = $selectedId;
$attendanceRoster = $roster;
$attendanceHasExisting = $hasExisting;
$attendanceFilterPath = 'teacher/attendance.php';
$attendancePageTitle = 'Mark Attendance';

$pageTitle = 'Mark Attendance';
$pageSubtitle = 'Record daily attendance for your assigned classes.';
$activeNav = 'attendance';

$extraScripts = '<script src="' . e(asset('js/attendance.js')) . '"></script>';

require __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <div class="page-head-text">
        <h1>Mark Attendance</h1>
        <p>Select one of your assigned classes and a date, then mark each enrolled student.</p>
    </div>
    <div class="page-head-actions">
        <span class="chip chip-role">
            <span class="material-icons-round">class</span>
            <?= count($classes) ?> class<?= count($classes) === 1 ? '' : 'es' ?>
        </span>
        <a class="btn btn-outlined" href="<?= e(url('teacher/history.php')) ?>">
            <span class="material-icons-round">history</span>
            History
        </a>
        <a class="btn btn-filled" href="<?= e(url('teacher/reports.php')) ?>">
            <span class="material-icons-round">assessment</span>
            Reports
        </a>
    </div>
</div>

<?php if ($classes): ?>
    <div class="info-banner mb-24">
        <span class="material-icons-round">bolt</span>
        <div>
            <strong>Simple attendance entry</strong>
            <span>Choose a class, load the roster, adjust exceptions, then click Save attendance. A confirmation is shown before saving.</span>
        </div>
        <?php if (!$attendanceClass): ?>
            <a class="btn btn-sm" href="<?= e(query_url('teacher/attendance.php', ['class' => (int) $classes[0]['id'], 'date' => $attendanceDate])) ?>">
                Start first class
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/attendance_form.php'; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
