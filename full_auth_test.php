<?php
// Simple direct check without framework complexity
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');
mysqli_set_charset($conn, "utf8mb4");

echo "=== FULL AUTHORIZATION TEST ===\n\n";

// Step 1: Get thesis
$thesis_id = 'a0e82f94-820a-4bae-8d74-544fb619ca3a';
$result = mysqli_query($conn, "SELECT student_id FROM theses WHERE id = '$thesis_id'");
$thesis = mysqli_fetch_assoc($result);

if (!$thesis) {
    echo "❌ Thesis not found\n";
    exit;
}

echo "✓ Thesis found\n";
echo "  student_id: " . $thesis['student_id'] . "\n";

// Step 2: Get student
$student_id = $thesis['student_id'];
$result = mysqli_query($conn, "SELECT user_id FROM students WHERE id = '$student_id'");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "❌ Student not found\n";
    exit;
}

echo "✓ Student found\n";
echo "  user_id: " . $student['user_id'] . "\n";

// Step 3: Get logged in user (mahasiswa4)
$result = mysqli_query($conn, "SELECT id FROM users WHERE email = 'mahasiswa4umri@gmail.com'");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "❌ User not found\n";
    exit;
}

echo "✓ User (mahasiswa4) found\n";
echo "  id: " . $user['id'] . "\n";

// Step 4: Check authorization
echo "\n=== AUTHORIZATION CHECK ===\n";
echo "student->user_id: " . $student['user_id'] . "\n";
echo "auth()->user()->id: " . $user['id'] . "\n";

if ($student['user_id'] === $user['id']) {
    echo "✓✓✓ MATCH! Should be able to edit! ✓✓✓\n";
} else {
    echo "❌ NOT MATCH! Will get 403 error\n";
}

// Also check: maybe the Student record doesn't exist?
$check_student = mysqli_query($conn, "SELECT id FROM students WHERE id = '$student_id'");
$check_result = mysqli_fetch_assoc($check_student);
echo "\nStudent record exists in DB: " . ($check_result ? "YES" : "NO") . "\n";

mysqli_close($conn);
?>
