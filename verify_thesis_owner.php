<?php
// Simple database check without Laravel
/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

$thesis_id = 'a0e813a2-51a8-4363-b43d-2c86f29b06f2';

echo "=== CHECKING THESIS AND STUDENT RELATIONSHIP ===\n\n";

// Get thesis
/** @var mysqli_result|false $thesis */
$thesis = mysqli_query($conn, "SELECT id, student_id, title, status FROM theses WHERE id = '$thesis_id'");
/** @var array|null $thesis_row */
$thesis_row = $thesis ? mysqli_fetch_assoc($thesis) : null;

if ($thesis_row) {
    echo "✓ Thesis ditemukan:\n";
    echo "  ID: " . $thesis_row['id'] . "\n";
    echo "  Student ID: " . $thesis_row['student_id'] . "\n";
    echo "  Title: " . substr($thesis_row['title'], 0, 60) . "...\n";
    echo "  Status: " . $thesis_row['status'] . "\n";
    
    $student_id = $thesis_row['student_id'];
    
    // Get student
    /** @var mysqli_result|false $student */
    $student = mysqli_query($conn, "SELECT id, user_id, nim, lecturer_id_1, lecturer_id_2 FROM students WHERE id = '$student_id'");
    /** @var array|null $student_row */
    $student_row = $student ? mysqli_fetch_assoc($student) : null;
    
    if ($student_row) {
        echo "\n✓ Student ditemukan:\n";
        echo "  ID: " . $student_row['id'] . "\n";
        echo "  User ID: " . $student_row['user_id'] . "\n";
        echo "  NIM: " . $student_row['nim'] . "\n";
        echo "  Lecturer ID 1: " . ($student_row['lecturer_id_1'] ?? 'null') . "\n";
        echo "  Lecturer ID 2: " . ($student_row['lecturer_id_2'] ?? 'null') . "\n";
        
        $user_id = $student_row['user_id'];
        
        // Get user
        /** @var mysqli_result|false $user */
        $user = mysqli_query($conn, "SELECT id, email, name, role FROM users WHERE id = '$user_id'");
        /** @var array|null $user_row */
        $user_row = $user ? mysqli_fetch_assoc($user) : null;
        
        if ($user_row) {
            echo "\n✓ User ditemukan:\n";
            echo "  ID: " . $user_row['id'] . "\n";
            echo "  Email: " . $user_row['email'] . "\n";
            echo "  Name: " . $user_row['name'] . "\n";
            echo "  Role: " . $user_row['role'] . "\n";
            
            echo "\n=== SOLUTION ===\n";
            echo "📌 Untuk bisa edit thesis ini, LOG IN dengan:\n";
            echo "   Email: " . $user_row['email'] . "\n";
            echo "   Password: (sesuai yang Anda gunakan)\n";
            
        } else {
            echo "\n❌ User TIDAK ditemukan!\n";
        }
    } else {
        echo "\n❌ Student TIDAK ditemukan!\n";
    }
} else {
    echo "❌ Thesis TIDAK ditemukan!\n";
}

mysqli_close($conn);
?>
