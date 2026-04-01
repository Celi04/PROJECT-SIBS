<?php
$dsn = 'mysql:host=localhost;dbname=sibs_ptik;charset=utf8mb4';
$conn = new PDO($dsn, 'root', '');

echo "═══════════════════════════════════════════════════════════════════\n";
echo "VERIFIKASI STRUKTUR DATABASE DAN RELASI TABEL\n";
echo "═══════════════════════════════════════════════════════════════════\n\n";

// 1. Check tables exist
echo "1. CEK KEBERADAAN TABEL:\n";
$tables = ['users', 'students', 'lecturers', 'theses', 'guidances', 'exam_results'];
foreach ($tables as $table) {
    $stmt = $conn->query("SELECT 1 FROM information_schema.tables WHERE table_schema='sibs_ptik' AND table_name='$table'");
    $exists = $stmt->fetch() ? '✓' : '✗';
    echo "   $exists $table\n";
}

// 2. Check key foreign keys
echo "\n2. CEK FOREIGN KEY RELATIONSHIPS:\n";

// Users to Students
$stmt = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='students' AND COLUMN_NAME='user_id'");
$fk = $stmt->fetch();
echo "   " . ($fk ? "✓" : "✗") . " students.user_id → users.id\n";

// Students to Lecturers (lecturer_id_1)
$stmt = $conn->query("SHOW COLUMNS FROM students WHERE Field='lecturer_id_1'");
$col = $stmt->fetch();
echo "   " . ($col ? "✓" : "✗") . " students.lecturer_id_1 (FK to lecturers)\n";

// Theses to Students
$stmt = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='theses' AND COLUMN_NAME='student_id'");
$fk = $stmt->fetch();
echo "   " . ($fk ? "✓" : "✗") . " theses.student_id → students.id\n";

// Theses to Users
$stmt = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='theses' AND COLUMN_NAME='user_id'");
$fk = $stmt->fetch();
echo "   " . ($fk ? "✓" : "✗") . " theses.user_id → users.id\n";

// 3. Check approval columns exist
echo "\n3. CEK KOLOM APPROVAL DI TABEL THESES:\n";
$approvalCols = ['lecturer_id_1', 'lecturer_id_2', 'approval_lecturer_1', 'approval_lecturer_2', 'approved_at_lecturer_1', 'approved_at_lecturer_2', 'rejected_at_lecturer_1', 'rejected_at_lecturer_2'];
$stmt = $conn->query("DESC theses");
$thesisColumns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
foreach ($approvalCols as $col) {
    $exists = in_array($col, $thesisColumns) ? '✓' : '✗';
    echo "   $exists $col\n";
}

// 4. Data relationship validation
echo "\n4. VALIDASI INTEGRITAS DATA:\n";

// Check for orphaned theses
$stmt = $conn->query("
    SELECT COUNT(*) as count FROM theses t 
    WHERE NOT EXISTS (SELECT 1 FROM students s WHERE s.id = t.student_id)
");
$orphaned = $stmt->fetch();
echo "   " . ($orphaned['count'] == 0 ? "✓" : "✗") . " Tidak ada thesis orphan: " . $orphaned['count'] . " orphan theses\n";

// Check for orphaned guidance
$stmt = $conn->query("
    SELECT COUNT(*) as count FROM guidances g 
    WHERE NOT EXISTS (SELECT 1 FROM students s WHERE s.id = g.student_id)
");
$orphaned = $stmt->fetch();
echo "   " . ($orphaned['count'] == 0 ? "✓" : "✗") . " Tidak ada guidance orphan: " . $orphaned['count'] . " orphan guidances\n";

// 5. Relationships summary
echo "\n5. RINGKASAN RELASI TABEL:\n\n";

echo "   USERS (users)\n";
echo "   ├─ 1:Many → Students (students.user_id)\n";
echo "   ├─ 1:Many → Theses (theses.user_id)\n";
echo "   ├─ 1:Many → Guidance (guidances.user_id)\n";
echo "   └─ 1:Many → Lecturer (lecturers.user_id)\n\n";

echo "   STUDENTS (students)\n";
echo "   ├─ Many:1 ← Users (student.user)\n";
echo "   ├─ 1:Many → Theses (theses.student_id)\n";
echo "   ├─ 1:Many → Guidance (guidances.student_id)\n";
echo "   ├─ Foreign: lecturer_id_1 → Lecturers\n";
echo "   └─ Foreign: lecturer_id_2 → Lecturers\n\n";

echo "   THESES (theses)\n";
echo "   ├─ Many:1 ← Students (thesis.student)\n";
echo "   ├─ Many:1 ← Users (thesis.user)\n";
echo "   ├─ Foreign: lecturer_id_1 → Users (supervisor)\n";
echo "   ├─ Foreign: lecturer_id_2 → Users (supervisor)\n";
echo "   ├─ 1:Many → Guidances (guidances.thesis_id)\n";
echo "   └─ 1:One → ExamResult (exam_results.thesis_id)\n\n";

echo "   LECTURERS (lecturers)\n";
echo "   ├─ Many:1 ← Users (lecturer.user)\n";
echo "   ├─ 1:Many → Guidance (guidances.lecturer_id)\n";
echo "   └─ 1:Many → ExamResult (exam_results.lecturer_id)\n\n";

echo "   GUIDANCES (guidances)\n";
echo "   ├─ Many:1 ← Students (guidance.student)\n";
echo "   ├─ Many:1 ← Theses (guidance.thesis)\n";
echo "   ├─ Many:1 ← Users (guidance.user)\n";
echo "   └─ Many:1 ← Lecturers (guidance.lecturer)\n\n";

// 6. Statistics
echo "6. STATISTIK DATA:\n";
$stats = [
    'users' => 'SELECT COUNT(*) as count FROM users',
    'students' => 'SELECT COUNT(*) as count FROM students',
    'lecturers' => 'SELECT COUNT(*) as count FROM lecturers',
    'theses' => 'SELECT COUNT(*) as count FROM theses',
    'guidances' => 'SELECT COUNT(*) as count FROM guidances',
    'exam_results' => 'SELECT COUNT(*) as count FROM exam_results'
];

foreach ($stats as $table => $query) {
    $stmt = $conn->query($query);
    $result = $stmt->fetch();
    echo "   • $table: " . $result['count'] . " records\n";
}

// 7. Foreign key constraints check
echo "\n7. CONSTRAINT INTEGRITY:\n";
$stmt = $conn->query("
    SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME 
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA='sibs_ptik' AND REFERENCED_TABLE_NAME IS NOT NULL
    ORDER BY TABLE_NAME
");
$fks = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "   Total Foreign Keys: " . count($fks) . "\n";
foreach ($fks as $fk) {
    echo "   • {$fk['TABLE_NAME']}.{$fk['COLUMN_NAME']} → {$fk['REFERENCED_TABLE_NAME']}.{$fk['REFERENCED_COLUMN_NAME']}\n";
}

echo "\n═══════════════════════════════════════════════════════════════════\n";
echo "✅ DATABASE STRUCTURE VERIFICATION COMPLETE\n";
echo "═══════════════════════════════════════════════════════════════════\n";
?>
