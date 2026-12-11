<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/attendance_helpers.php';

require_role('teacher');

$pdo = db();
$user = current_user();
$teacherId = (int) $user['id'];

$classes = attendance_classes($pdo, $teacherId);
$classMap = [];
foreach ($classes as $class) {
    $classMap[(int) $class['id']] = $class;
}

$classFilter = get_int('class');
if ($classFilter > 0 && !isset($classMap[$classFilter])) {
    $classFilter = 0;
}

$from = get_param('from', date('Y-m-01'));
$to = get_param('to', date('Y-m-d'));

if (!is_valid_date($from)) {
    $from = date('Y-m-01');
}
if (!is_valid_date($to) || $to > date('Y-m-d')) {
    $to = date('Y-m-d');
}
if ($from > $to) {
    [$from, $to] = [$to, $from];
}

$statusFilter = get_param('status');
$validStatuses = ['present', 'late', 'absent', 'excused'];
if (!in_array($statusFilter, $validStatuses, true)) {
    $statusFilter = '';
}

$q = trim(get_param('q'));

$baseWhere = [
    attendance_school_day_sql('a.attendance_date'),
    'a.attendance_date BETWEEN ? AND ?',
    attendance_teacher_scope_sql('a.class_id'),
];
$baseParams = [$from, $to, $teacherId, $teacherId];

if ($classFilter > 0) {
    $baseWhere[] = 'a.class_id = ?';
    $baseParams[] = $classFilter;
}

if ($q !== '') {
    $baseWhere[] = '(u.full_name LIKE ? OR s.student_no LIKE ?)';
    $like = '%' . $q . '%';
    $baseParams[] = $like;
    $baseParams[] = $like;
}

$baseWhereSql = implode(' AND ', $baseWhere);
$baseJoin = 'FROM attendance a
             JOIN students s ON s.id = a.student_id
             JOIN users u ON u.id = s.user_id
             JOIN classes c ON c.id = a.class_id';

$statusWhereSql = $baseWhereSql;
$statusParams = $baseParams;
if ($statusFilter !== '') {
    $statusWhereSql .= ' AND a.status = ?';
    $statusParams[] = $statusFilter;
}

/* Status totals for the filtered scope (ignores the status filter). */
$stmt = $pdo->prepare(
    "SELECT a.status, COUNT(*) AS total
     {$baseJoin}
     WHERE {$baseWhereSql}
     GROUP BY a.status"
);
$stmt->execute($baseParams);

$counts = ['present' => 0, 'late' => 0, 'absent' => 0, 'excused' => 0];
foreach ($stmt->fetchAll() as $row) {
    if (isset($counts[$row['status']])) {
        $counts[$row['status']] = (int) $row['total'];
    }
}
$totalRecords = array_sum($counts);
$rate = attendance_rate($counts['present'], $counts['late'], $counts['absent'], $counts['excused']);

/* Enrolled students in the selected scope. */
$enrolledWhere = "s.status = 'enrolled'";
$enrolledParams = [];
if ($classFilter > 0) {
    $enrolledWhere .= ' AND s.class_id = ?';
    $enrolledParams[] = $classFilter;
} else {
    $enrolledWhere .= ' AND s.class_id IN (
        SELECT cs.class_id FROM class_subjects cs
        JOIN classes ec ON ec.id = cs.class_id
        WHERE cs.teacher_id = ? AND ec.status = \'active\'
        UNION
        SELECT ea.id FROM classes ea WHERE ea.adviser_id = ? AND ea.status = \'active\'
    )';
    $enrolledParams[] = $teacherId;
    $enrolledParams[] = $teacherId;
}
$stmt = $pdo->prepare("SELECT COUNT(*) FROM students s WHERE {$enrolledWhere}");
$stmt->execute($enrolledParams);
$enrolledTotal = (int) $stmt->fetchColumn();

/* Paginated attendance records. */
$page = max(1, get_int('page', 1));
$perPage = 25;

$stmt = $pdo->prepare("SELECT COUNT(*) {$baseJoin} WHERE {$statusWhereSql}");
$stmt->execute($statusParams);
$total = (int) $stmt->fetchColumn();
$pagination = pagination_data($total, $perPage, $page);

$stmt = $pdo->prepare(
    "SELECT a.id, a.status, a.attendance_date, a.remarks, a.updated_at,
            u.full_name, u.avatar_color, s.student_no,
            c.name AS class_name, c.grade_level, c.section
     {$baseJoin}
     WHERE {$statusWhereSql}
     ORDER BY a.attendance_date DESC, u.full_name
     LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}"
);
$stmt->execute($statusParams);
$records = $stmt->fetchAll();

/* Daily summary. */
$stmt = $pdo->prepare(
    "SELECT a.attendance_date,
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END), 0) AS present,
            COALESCE(SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END), 0) AS late,
            COALESCE(SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END), 0) AS absent,
            COALESCE(SUM(CASE WHEN a.status = 'excused' THEN 1 ELSE 0 END), 0) AS excused
     {$baseJoin}
     WHERE {$baseWhereSql}
     GROUP BY a.attendance_date
     ORDER BY a.attendance_date DESC"
);
$stmt->execute($baseParams);
$dailyRows = $stmt->fetchAll();

/* Monthly summary. */
$stmt = $pdo->prepare(
    "SELECT DATE_FORMAT(a.attendance_date, '%Y-%m') AS month_key,
            COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END), 0) AS present,
            COALESCE(SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END), 0) AS late,
            COALESCE(SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END), 0) AS absent,
            COALESCE(SUM(CASE WHEN a.status = 'excused' THEN 1 ELSE 0 END), 0) AS excused
     {$baseJoin}
     WHERE {$baseWhereSql}
     GROUP BY month_key
     ORDER BY month_key DESC"
);
$stmt->execute($baseParams);
$monthlyRows = $stmt->fetchAll();

$selectedClass = $classFilter > 0 ? $classMap[$classFilter] : null;
$scopeLabel = $selectedClass ? $selectedClass['name'] : 'All my classes';

$filterParams = [
    'class' => $classFilter > 0 ? $classFilter : '',
    'from' => $from,
    'to' => $to,
    'q' => $q,
    'status' => $statusFilter,
];

$pageTitle = 'Attendance History';
$pageSubtitle = 'Search and review daily attendance records.';
$activeNav = 'history';

require __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
    <div class="page-head-text">
        <h1>Attendance History</h1>
        <p>Review daily attendance for <?= e($scopeLabel) ?> with daily and monthly summaries.</p>
    </div>
    <div class="page-head-actions">
        <a class="btn btn-outlined" href="<?= e(url('teacher/attendance.php')) ?>">
            <span class="material-icons-round">fact_check</span>
            Mark attendance
        </a>
        <a class="btn btn-filled" href="<?= e(url('teacher/reports.php')) ?>">
            <span class="material-icons-round">assessment</span>
            Reports
        </a>
    </div>
</div>

<div class="card mb-24">
    <form method="get" action="<?= e(url('teacher/history.php')) ?>" class="filter-bar">
        <div class="search-box">
            <span class="material-icons-round">search</span>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search student name or number" aria-label="Search students">
        </div>

        <div class="field is-static">
            <select name="class" aria-label="Class">
                <option value="">All my classes</option>
                <?php foreach ($classMap as $class): ?>
                    <option value="<?= (int) $class['id'] ?>" <?= $classFilter === (int) $class['id'] ? 'selected' : '' ?>>
                        <?= e($class['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="select-arrow material-icons-round">expand_more</span>
            <label>Class</label>
        </div>

        <div class="field is-static">
            <input type="date" name="from" value="<?= e($from) ?>" max="<?= e(date('Y-m-d')) ?>" aria-label="From date">
            <label>From</label>
        </div>

        <div class="field is-static">
            <input type="date" name="to" value="<?= e($to) ?>" max="<?= e(date('Y-m-d')) ?>" aria-label="To date">
            <label>To</label>
        </div>

        <div class="field is-static">
            <select name="status" aria-label="Status">
                <option value="">All statuses</option>
                <?php foreach ($validStatuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $statusFilter === $status ? 'selected' : '' ?>>
                        <?= e(status_meta($status)['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="select-arrow material-icons-round">expand_more</span>
            <label>Status</label>
        </div>

        <button class="btn btn-filled btn-sm" type="submit">
            <span class="material-icons-round">search</span>
            Filter
        </button>

        <a class="btn btn-text btn-sm" href="<?= e(url('teacher/history.php')) ?>">Reset</a>

        <span class="spacer"></span>
        <span class="badge-soft">
            <span class="material-icons-round" style="font-size:15px">date_range</span>
            <?= e(date_range_label($from, $to)) ?>
        </span>
    </form>
</div>

<div class="grid grid-4 mb-24">
    <div class="card stat-card tone-blue">
        <div class="stat-top">
            <span class="stat-icon"><span class="material-icons-round">groups</span></span>
        </div>
        <div>
            <div class="stat-value"><?= $enrolledTotal ?></div>
            <div class="stat-label">Enrolled students</div>
        </div>
    </div>

    <div class="card stat-card tone-green">
        <div class="stat-top">
            <span class="stat-icon"><span class="material-icons-round">check_circle</span></span>
        </div>
        <div>
            <div class="stat-value"><?= $counts['present'] ?></div>
            <div class="stat-label">Present records</div>
        </div>
    </div>

    <div class="card stat-card tone-red">
        <div class="stat-top">
            <span class="stat-icon"><span class="material-icons-round">cancel</span></span>
        </div>
        <div>
            <div class="stat-value"><?= $counts['absent'] ?></div>
            <div class="stat-label">Absent records</div>
        </div>
    </div>

    <div class="card stat-card tone-amber">
        <div class="stat-top">
            <span class="stat-icon"><span class="material-icons-round">schedule</span></span>
            <span class="stat-trend <?= $rate >= 90 ? 'up' : ($rate < 75 ? 'down' : '') ?>">
                <span class="material-icons-round">percent</span>
                <?= $totalRecords ?> records
            </span>
        </div>
        <div>
            <div class="stat-value"><?= number_format($rate, 1) ?>%</div>
            <div class="stat-label">Attendance rate</div>
        </div>
    </div>
</div>

<div class="table-card mb-24">
    <div class="table-toolbar">
        <div class="table-toolbar-title">
            <span class="material-icons-round">fact_check</span>
            Attendance records
            <span class="count"><?= $total ?> record<?= $total === 1 ? '' : 's' ?></span>
        </div>
        <div class="row">
            <span class="chip chip-excused">
                <span class="material-icons-round">info</span>
                Excused <?= $counts['excused'] ?>
            </span>
            <span class="chip <?= $rate >= 90 ? 'chip-present' : ($rate >= 75 ? 'chip-late' : 'chip-absent') ?>">
                <?= number_format($rate, 1) ?>%
            </span>
        </div>
    </div>

    <div class="table-scroll">
        <table class="data-table" style="min-width: 900px">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Updated</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td>
                            <div class="cell-meta">
                                <strong><?= e(format_date($record['attendance_date'], 'M j, Y')) ?></strong>
                                <span><?= e(format_date($record['attendance_date'], 'l')) ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="cell-main">
                                <span class="avatar sm" style="background: <?= e(avatar_color($record['avatar_color'])) ?>">
                                    <?= e(initials($record['full_name'])) ?>
                                </span>
                                <div class="cell-meta">
                                    <strong><?= e($record['full_name']) ?></strong>
                                    <span><?= e($record['student_no']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?= e($record['class_name']) ?></td>
                        <td><?= status_chip($record['status']) ?></td>
                        <td>
                            <?php if ($record['remarks']): ?>
                                <span class="text-sm"><?= e($record['remarks']) ?></span>
                            <?php else: ?>
                                <span class="text-sm text-tertiary">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-sm text-tertiary"><?= e(time_ago($record['updated_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$records): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <span class="material-icons-round">event_busy</span>
                                <strong>No attendance records found</strong>
                                <p>Try a different class, date range, student, or status filter.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="text-sm">
            Showing <?= $total > 0 ? $pagination['offset'] + 1 : 0 ?>&ndash;<?= min($pagination['offset'] + $perPage, $total) ?> of <?= $total ?> records
        </span>
        <?= render_pagination($pagination, $filterParams, 'teacher/history.php') ?>
    </div>
</div>

<div class="grid grid-2">
    <div class="table-card">
        <div class="table-toolbar">
            <div class="table-toolbar-title">
                <span class="material-icons-round">today</span>
                Daily summary
                <span class="count"><?= count($dailyRows) ?> day<?= count($dailyRows) === 1 ? '' : 's' ?></span>
            </div>
        </div>
        <div class="table-scroll">
            <table class="data-table" style="min-width: 520px">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Present</th>
                        <th>Late</th>
                        <th>Absent</th>
                        <th>Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dailyRows as $day):
                        $dayRate = attendance_rate((int) $day['present'], (int) $day['late'], (int) $day['absent'], (int) $day['excused']);
                        $dayTotal = (int) $day['total'];
                    ?>
                        <tr>
                            <td>
                                <div class="cell-meta">
                                    <strong><?= e(format_date($day['attendance_date'], 'M j, Y')) ?></strong>
                                    <span><?= e(format_date($day['attendance_date'], 'D')) ?></span>
                                </div>
                            </td>
                            <td><?= (int) $day['present'] ?></td>
                            <td><?= (int) $day['late'] ?></td>
                            <td><?= (int) $day['absent'] ?></td>
                            <td>
                                <span class="chip <?= $dayRate >= 90 ? 'chip-present' : ($dayRate >= 75 ? 'chip-late' : 'chip-absent') ?>">
                                    <?= number_format($dayRate, 1) ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$dailyRows): ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <span class="material-icons-round">event_busy</span>
                                    <strong>No daily records</strong>
                                    <p>No attendance was recorded in this period.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-card">
        <div class="table-toolbar">
            <div class="table-toolbar-title">
                <span class="material-icons-round">calendar_month</span>
                Monthly summary
                <span class="count"><?= count($monthlyRows) ?> month<?= count($monthlyRows) === 1 ? '' : 's' ?></span>
            </div>
        </div>
        <div class="table-scroll">
            <table class="data-table" style="min-width: 520px">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Present</th>
                        <th>Late</th>
                        <th>Absent</th>
                        <th>Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthlyRows as $month):
                        $monthRate = attendance_rate((int) $month['present'], (int) $month['late'], (int) $month['absent'], (int) $month['excused']);
                    ?>
                        <tr>
                            <td>
                                <strong><?= e(format_date($month['month_key'] . '-01', 'F Y')) ?></strong>
                            </td>
                            <td><?= (int) $month['present'] ?></td>
                            <td><?= (int) $month['late'] ?></td>
                            <td><?= (int) $month['absent'] ?></td>
                            <td>
                                <span class="chip <?= $monthRate >= 90 ? 'chip-present' : ($monthRate >= 75 ? 'chip-late' : 'chip-absent') ?>">
                                    <?= number_format($monthRate, 1) ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$monthlyRows): ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <span class="material-icons-round">calendar_month</span>
                                    <strong>No monthly records</strong>
                                    <p>No attendance was recorded in this period.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
