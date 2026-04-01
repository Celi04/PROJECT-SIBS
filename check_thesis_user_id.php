<?php
// Check what thesis->user_id actually contains
/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');
mysqli_set_charset($conn, "utf8mb4");

echo "=== CHECKING THESIS DETAIL ===\n\n";

// Mahasiswa4 thesis
$thesis_id = 'a0e82f94-820a-4bae-8d74-544fb619ca3a';

/** @var mysqli_result|false $thesis */
$thesis = mysqli_query($conn, 
    "SELECT id, student_id, user_id, academic_supervisor_name FROM theses WHERE id = '$thesis_id'"
);
/** @var array|null $thesis_row */
$thesis_row = $thesis ? mysqli_fetch_assoc($thesis) : null;

if ($thesis_row) {
    echo "Thesis ID: " . $thesis_row['id'] . "\n";
    echo "Student ID: " . $thesis_row['student_id'] . "\n";
    echo "User ID (dalam thesis): " . $thesis_row['user_id'] . "\n";
    echo "Academic Supervisor: " . $thesis_row['academic_supervisor_name'] . "\n";

    // Check siapa user dengan ID itu
    /** @var mysqli_result|false $user_in_thesis */
    $user_in_thesis = mysqli_query($conn, "SELECT id, email, role FROM users WHERE id = '" . $thesis_row['user_id'] . "'");
    /** @var array|null $user_row */
    $user_row = $user_in_thesis ? mysqli_fetch_assoc($user_in_thesis) : null;

    if ($user_row) {
        echo "\nUser dengan ID itu:\n";
        echo "  Email: " . $user_row['email'] . "\n";
        echo "  Role: " . $user_row['role'] . "\n";
    }

    // Check mahasiswa4 user
    echo "\n=== MAHASISWA4 USER ===\n";
    /** @var mysqli_result|false $mahasiswa4 */
    $mahasiswa4 = mysqli_query($conn, "SELECT u.id, u.email, s.id as student_id FROM users u LEFT JOIN students s ON u.id = s.user_id WHERE u.email = 'mahasiswa4umri@gmail.com'");
    /** @var array|null $mah4_row */
    $mah4_row = $mahasiswa4 ? mysqli_fetch_assoc($mahasiswa4) : null;

    if ($mah4_row) {
        echo "User ID: " . $mah4_row['id'] . "\n";
        echo "Email: " . $mah4_row['email'] . "\n";
        echo "Student ID: " . ($mah4_row['student_id'] ?? 'null') . "\n";

        echo "\n=== HASIL ===\n";
        if ($thesis_row['user_id'] === $mah4_row['id']) {
            echo "✓ thesis->user_id SAMA dengan mahasiswa4 user_id\n";
        } else {
            echo "❌ thesis->user_id BERBEDA dari mahasiswa4 user_id\n";
            echo "   thesis->user_id = " . $thesis_row['user_id'] . " (ini adalah DOSEN PEMBIMBING AKADEMIK)\n";
            echo "   mahasiswa4 user = " . $mah4_row['id'] . "\n";
        }
    }
}

mysqli_close($conn);
?>
