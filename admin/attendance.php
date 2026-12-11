<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/attendance_helpers.php';

require_role('admin');

$pdo = db();
$user = current_user();

/* Save daily attendance with a standard form submission. */
if (is_post() && post_param('save_attendance') === '1') {
    require_csrf('admin/attendance.php');

    $classId = post_int('class_id');
    $postDate = post_param('attendance_date');
    $entries = $_POST['entries'] ?? [];

    $class = attendance_class_access($pdo, $classId, 'admin', (int) $user['id']);

    if (!$class || !is_valid_date($postDate) || !is_array($entries) || $postDate > date('Y-m-d')) {
        flash('Could not save attendance. Please check the class and date.', 'error');
        redirect('admin/attendance.php');
    }

    if (is_weekend($postDate)) {
        flash('No Class: attendance cannot be recorded on Saturdays or Sundays.', 'error');
        redirect('admin/attendance.php?' . http_build_query(['class' => $classId, 'date' => $postDate]));
    }

    try {
        $saved = save_attendance($pdo, $classId, $postDate, $entries, (int) $user['id']);
        flash('Attendance saved for ' . $saved . ' student' . ($saved === 1 ? '' : 's') . '.', 'success');
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'error');
    } catch (Throwable $e) {
        flash('Could not save attendance. Please try again.', 'error');
    }

    redirect('admin/attendance.php?' . http_build_query(['class' => $classId, 'date' => $postDate]));
}

$classes = attendance_classes($pdo);
$selectedId = get_int('class');
$attendanceDate = get_param('date', date('Y-m-d'));

if (!is_valid_date($attendanceDate) || $attendanceDate > date('Y-m-d')) {
    $attendanceDate = date('Y-m-d');
}

$attendanceClass = null;
$roster = [];
$hasExisting = 0;

if ($selectedId > 0) {
    $attendanceClass = attendance_class_access($pdo, $selectedId, 'admin', (int) $user['id']);
    if (!$attendanceClass) {
        flash('That class could not be found.', 'error');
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
$attendanceFilterPath = 'admin/attendance.php';
$attendancePageTitle = 'Mark Attendance';

$pageTitle = 'Mark Attendance';
$pageSubtitle = 'Record or update daily attendance for any class.';
$activeNav = 'attendance';

$extraScripts = '<script src="' . e(asset('js/attendance.js')) . '"></script>';

require __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <div class="page-head-text">
        <h1>Mark Attendance</h1>
        <p>Select a class and date to review the roster, then save attendance updates.</p>
    </div>
    <div class="page-head-actions">
        <span class="chip chip-role">
            <span class="material-icons-round">admin_panel_settings</span>
            Administrator override
        </span>
        <a class="btn btn-outlined" href="<?= e(url('admin/reports.php')) ?>">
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
            <span>Use &ldquo;Mark all present&rdquo;, adjust exceptions, then click Save attendance.</span>
        </div>
        <?php if (!$attendanceClass): ?>
            <a class="btn btn-sm" href="<?= e(query_url('admin/attendance.php', ['class' => (int) $classes[0]['id'], 'date' => $attendanceDate])) ?>">
                Start first class
            </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../includes/attendance_form.php'; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
