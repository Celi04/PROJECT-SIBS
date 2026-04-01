<?php
// Debug thesis a0e82f94-820a-4bae-8d74-544fb619ca3a (mahasiswa4)
/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');
mysqli_set_charset($conn, "utf8mb4");

$thesis_id = 'a0e82f94-820a-4bae-8d74-544fb619ca3a';

echo "=== THESIS MAHASISWA4 ===\n\n";

// Get thesis
/** @var mysqli_result|false $thesis */
$thesis = mysqli_query($conn, "SELECT id, student_id, title FROM theses WHERE id = '$thesis_id'");
/** @var array|null $thesis_row */
$thesis_row = $thesis ? mysqli_fetch_assoc($thesis) : null;

if (!$thesis_row) {
    echo "❌ Thesis TIDAK ditemukan!\n";
    exit;
}

echo "✓ Thesis ditemukan:\n";
echo "  ID: " . $thesis_row['id'] . "\n";
echo "  Student ID: " . $thesis_row['student_id'] . "\n";
echo "  Title: " . substr($thesis_row['title'], 0, 50) . "...\n";

$student_id = $thesis_row['student_id'];

// Get student
/** @var mysqli_result|false $student */
$student = mysqli_query($conn, "SELECT id, user_id, nim FROM students WHERE id = '$student_id'");
/** @var array|null $student_row */
$student_row = $student ? mysqli_fetch_assoc($student) : null;

echo "\n✓ Student record:\n";
if ($student_row) {
    echo "  ID: " . $student_row['id'] . "\n";
    echo "  User ID: " . $student_row['user_id'] . "\n";
    echo "  NIM: " . $student_row['nim'] . "\n";
} else {
    echo "  ❌ TIDAK ADA!\n";
    exit;
}

// Get user
$user_id = $student_row['user_id'];
/** @var mysqli_result|false $user */
$user = mysqli_query($conn, "SELECT id, email, name, role FROM users WHERE id = '$user_id'");
/** @var array|null $user_row */
$user_row = $user ? mysqli_fetch_assoc($user) : null;

echo "\n✓ User record:\n";
if ($user_row) {
    echo "  ID: " . $user_row['id'] . "\n";
    echo "  Email: " . $user_row['email'] . "\n";
    echo "  Name: " . $user_row['name'] . "\n";
    echo "  Role: " . $user_row['role'] . "\n";
} else {
    echo "  ❌ TIDAK ADA!\n";
    exit;
}

echo "\n=== COMPARISON ===\n";
echo "Thesis Student ID: " . $thesis_row['student_id'] . "\n";
echo "Student Record ID: " . $student_row['id'] . "\n";
echo "Match: " . ($thesis_row['student_id'] === $student_row['id'] ? '✓ YES' : '❌ NO') . "\n";

mysqli_close($conn);
?>
