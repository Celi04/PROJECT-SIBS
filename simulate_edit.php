<?php
// Test apakah mahasiswa4 bisa edit thesis mahasiswa4
// Simulasikan login sebagai mahasiswa4

session_start();

/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');
mysqli_set_charset($conn, "utf8mb4");

// Simulasi auth()->user() sebagai mahasiswa4
$_SESSION['auth_email'] = 'mahasiswa4umri@gmail.com';

// Get mahasiswa4 data
/** @var mysqli_result|false $user_result */
$user_result = mysqli_query($conn, "SELECT id, email, role FROM users WHERE email = 'mahasiswa4umri@gmail.com'");
/** @var array|null $user */
$user = $user_result ? mysqli_fetch_assoc($user_result) : null;

// Get student data
/** @var mysqli_result|false $student_result */
$student_result = mysqli_query($conn, "SELECT id, user_id FROM students WHERE user_id = '" . ($user['id'] ?? '') . "'");
/** @var array|null $student */
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;

// Get thesis data
/** @var mysqli_result|false $thesis_result */
$thesis_result = mysqli_query($conn, "SELECT id, student_id FROM theses WHERE student_id = '" . ($student['id'] ?? '') . "'");
/** @var array|null $thesis */
$thesis = $thesis_result ? mysqli_fetch_assoc($thesis_result) : null;

// Simulate the check from controller
echo "=== SIMULATING EDIT REQUEST ===\n\n";
if ($user) {
    echo "Logged in user: " . $user['email'] . "\n";
    echo "User ID: " . $user['id'] . "\n";
    echo "User role: " . $user['role'] . "\n\n";
}

if ($thesis) {
    echo "Thesis ID: " . $thesis['id'] . "\n";
    echo "Thesis student_id: " . $thesis['student_id'] . "\n\n";
}

if ($student) {
    echo "Student ID: " . $student['id'] . "\n";
    echo "Student user_id: " . $student['user_id'] . "\n\n";
}

// The actual check
if ($user && $user['role'] === 'student') {
    echo "✓ User is student\n";
    
    // Find student by thesis->student_id
    if ($thesis) {
        /** @var mysqli_result|false $found_student_result */
        $found_student_result = mysqli_query($conn, "SELECT id, user_id FROM students WHERE id = '" . $thesis['student_id'] . "'");
        /** @var array|null $found_student */
        $found_student = $found_student_result ? mysqli_fetch_assoc($found_student_result) : null;
        
        echo "Found student: " . ($found_student ? 'YES' : 'NO') . "\n";
        
        if (!$found_student) {
            echo "❌ Would abort: Data mahasiswa tidak ditemukan\n";
        } else {
            echo "Student user_id: " . $found_student['user_id'] . "\n";
            echo "Auth user_id: " . $user['id'] . "\n";
            
            if ((string)$found_student['user_id'] === (string)$user['id']) {
                echo "\n✓✓✓ AUTHORIZATION SHOULD PASS! ✓✓✓\n";
            } else {
                echo "\n❌ Would abort: Akses ditolak\n";
            }
        }
    }
}

mysqli_close($conn);
?>
