<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

/**
 * Classes a teacher is responsible for: every class they have a subject load
 * in, plus any active class where they are the adviser.
 */
function teacher_class_ids(PDO $pdo, int $teacherId): array
{
    $stmt = $pdo->prepare(
        'SELECT cs.class_id FROM class_subjects cs
         JOIN classes c ON c.id = cs.class_id
         WHERE cs.teacher_id = ? AND c.status = \'active\'
         UNION
         SELECT id FROM classes WHERE adviser_id = ? AND status = \'active\''
    );
    $stmt->execute([$teacherId, $teacherId]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

/**
 * Classes a teacher is responsible for (subject loads + advised classes),
 * each with its current enrolled student count.
 */
function teacher_classes(PDO $pdo, int $teacherId): array
{
    $stmt = $pdo->prepare(
        "SELECT c.id, c.name, c.grade_level, c.section,
                (SELECT COUNT(*) FROM students s
                  WHERE s.class_id = c.id AND s.status = 'enrolled') AS student_count
         FROM classes c
         WHERE c.status = 'active'
           AND (c.adviser_id = ?
                OR c.id IN (SELECT class_id FROM class_subjects WHERE teacher_id = ?))
         ORDER BY c.grade_level, c.section"
    );
    $stmt->execute([$teacherId, $teacherId]);
    return $stmt->fetchAll();
}

/**
 * Classes available for daily attendance. When $teacherId is provided only
 * that teacher's classes (subject loads or advised) are returned; otherwise
 * every active class is returned for administrators.
 */
function attendance_classes(PDO $pdo, ?int $teacherId = null): array
{
    $sql = "SELECT c.id, c.name, c.grade_level, c.section, c.school_year, c.adviser_id,
                   t.full_name AS adviser_name, t.avatar_color AS adviser_color,
                   (SELECT COUNT(*) FROM students s
                     WHERE s.class_id = c.id AND s.status = 'enrolled') AS student_count
            FROM classes c
            LEFT JOIN users t ON t.id = c.adviser_id
            WHERE c.status = 'active'";

    $params = [];
    if ($teacherId !== null) {
        $sql .= ' AND (c.adviser_id = ?
                       OR c.id IN (SELECT cs.class_id FROM class_subjects cs
                                    WHERE cs.teacher_id = ?))';
        $params[] = $teacherId;
        $params[] = $teacherId;
    }

    $sql .= ' ORDER BY c.grade_level, c.section, c.name';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Fetch one class and optionally enforce access. Teachers may access classes
 * they advise or teach a subject in; administrators may access any class.
 */
function attendance_class_access(PDO $pdo, int $classId, string $role, int $userId): ?array
{
    $stmt = $pdo->prepare(
        "SELECT c.id, c.name, c.grade_level, c.section, c.school_year, c.adviser_id,
                t.full_name AS adviser_name
         FROM classes c
         LEFT JOIN users t ON t.id = c.adviser_id
         WHERE c.id = ? AND c.status = 'active'
         LIMIT 1"
    );
    $stmt->execute([$classId]);
    $row = $stmt->fetch();

    if (!$row) {
        return null;
    }

    if ($role === 'admin') {
        return $row;
    }

    if ($role !== 'teacher') {
        return null;
    }

    if ((int) $row['adviser_id'] === $userId) {
        return $row;
    }

    $check = $pdo->prepare(
        'SELECT 1 FROM class_subjects WHERE class_id = ? AND teacher_id = ? LIMIT 1'
    );
    $check->execute([$classId, $userId]);

    return $check->fetchColumn() ? $row : null;
}

/**
 * SQL fragment that limits a column to the classes a teacher may access.
 * Expects two bound parameters: teacher id, then teacher id again.
 */
function attendance_teacher_scope_sql(string $column = 'a.class_id'): string
{
    if (!preg_match('/^[A-Za-z0-9_.]+$/', $column)) {
        throw new InvalidArgumentException('Invalid attendance scope column.');
    }

    return $column . " IN (
        SELECT cs.class_id FROM class_subjects cs
        JOIN classes tc ON tc.id = cs.class_id
        WHERE cs.teacher_id = ? AND tc.status = 'active'
        UNION
        SELECT tc2.id FROM classes tc2 WHERE tc2.adviser_id = ? AND tc2.status = 'active'
    )";
}

/**
 * Students enrolled in a class, with any existing attendance record for the
 * given date. Unrecorded students default to "present" for convenience; they
 * are never silently stored unless the form is saved.
 */
function attendance_roster(PDO $pdo, int $classId, string $date): array
{
    $stmt = $pdo->prepare(
        "SELECT s.id, s.student_no, s.gender,
                u.full_name, u.avatar_color,
                a.id AS attendance_id, a.status, a.remarks
         FROM students s
         JOIN users u ON u.id = s.user_id
         LEFT JOIN attendance a
                ON a.student_id = s.id
               AND a.class_id = ?
               AND a.attendance_date = ?
         WHERE s.class_id = ? AND s.status = 'enrolled'
         ORDER BY u.full_name"
    );
    $stmt->execute([$classId, $date, $classId]);
    $rows = $stmt->fetchAll();

    $schoolDay = is_school_day($date);
    foreach ($rows as &$row) {
        if ($schoolDay && empty($row['status'])) {
            $row['status'] = 'present';
        }
    }
    unset($row);

    return $rows;
}

/**
 * Number of roster students that already have a saved record for the date.
 */
function attendance_recorded_count(array $roster): int
{
    $count = 0;
    foreach ($roster as $student) {
        if (!empty($student['attendance_id'])) {
            $count++;
        }
    }
    return $count;
}

/**
 * Save a set of attendance entries for a class and date. Entries are keyed by
 * student id. Each entry: ['status' => string, 'remarks' => string].
 * A single record is stored per class, student and date.
 */
function save_attendance(PDO $pdo, int $classId, string $date, array $entries, int $markedBy): int
{
    if (!is_valid_date($date) || $date > date('Y-m-d')) {
        throw new InvalidArgumentException('Attendance date must be today or earlier.');
    }

    if (is_weekend($date)) {
        throw new InvalidArgumentException('No Class: attendance cannot be recorded on weekends.');
    }

    $allowed = ['present', 'late', 'absent', 'excused'];

    $stmt = $pdo->prepare(
        "SELECT s.id
         FROM students s
         WHERE s.class_id = ? AND s.status = 'enrolled'"
    );
    $stmt->execute([$classId]);
    $validStudents = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

    if (!$validStudents) {
        throw new InvalidArgumentException('This class has no enrolled students.');
    }

    $upsert = $pdo->prepare(
        'INSERT INTO attendance (class_id, student_id, attendance_date, status, remarks, marked_by)
         VALUES (?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            status = VALUES(status),
            remarks = VALUES(remarks),
            marked_by = VALUES(marked_by),
            updated_at = CURRENT_TIMESTAMP'
    );

    $saved = 0;
    $pdo->beginTransaction();

    try {
        foreach ($entries as $studentId => $entry) {
            $studentId = (int) $studentId;
            if (!in_array($studentId, $validStudents, true)) {
                continue;
            }

            $status = is_array($entry) ? ($entry['status'] ?? 'present') : (string) $entry;
            if (!in_array($status, $allowed, true)) {
                $status = 'present';
            }

            $remarks = is_array($entry) ? trim((string) ($entry['remarks'] ?? '')) : '';
            if (mb_strlen($remarks) > 255) {
                $remarks = mb_substr($remarks, 0, 255);
            }

            $upsert->execute([
                $classId,
                $studentId,
                $date,
                $status,
                $remarks !== '' ? $remarks : null,
                $markedBy,
            ]);
            $saved++;
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return $saved;
}

function attendance_counts(array $roster): array
{
    $counts = ['present' => 0, 'late' => 0, 'absent' => 0, 'excused' => 0];
    foreach ($roster as $student) {
        $status = $student['status'] ?? 'present';
        if (isset($counts[$status])) {
            $counts[$status]++;
        }
    }
    return $counts;
}
