<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Http\Kernel::class);

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\HeadOfDepartement;

echo "=== POPULATE USERNAME ===\n\n";

/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');

// 1. Populate mahasiswa username dari NIM
echo "1. Setting username untuk MAHASISWA (dari NIM)...\n";
/** @var mysqli_result|false $students */
$students = mysqli_query($conn, "SELECT users.id, students.nim FROM users 
    LEFT JOIN students ON users.id = students.user_id 
    WHERE users.role = 'student' AND students.nim IS NOT NULL");

$count = 0;
if ($students) {
    while(($row = mysqli_fetch_assoc($students)) !== null) {
        mysqli_query($conn, "UPDATE users SET username = '{$row['nim']}' WHERE id = '{$row['id']}'");
        echo "  ✓ User {$row['id']} → username: {$row['nim']}\n";
        $count++;
    }
}
echo "✓ Selesai: $count mahasiswa\n\n";

// 2. Populate dosen username dari nama + NIDN
echo "2. Setting username untuk DOSEN (dari nama + NIDN)...\n";
/** @var mysqli_result|false $lecturers */
$lecturers = mysqli_query($conn, "SELECT users.id, users.name, lecturers.nidn FROM users 
    LEFT JOIN lecturers ON users.id = lecturers.user_id 
    WHERE users.role = 'lecturer' AND lecturers.nidn IS NOT NULL");

$count = 0;
if ($lecturers) {
    while(($row = mysqli_fetch_assoc($lecturers)) !== null) {
        // Format: nama lowercase tanpa spasi + NIDN
        $username = strtolower(str_replace(' ', '', $row['name'])) . $row['nidn'];
        mysqli_query($conn, "UPDATE users SET username = '$username' WHERE id = '{$row['id']}'");
        echo "  ✓ User {$row['id']} ({$row['name']}) → username: $username\n";
        $count++;
    }
}
echo "✓ Selesai: $count dosen\n\n";

// 3. Populate kajur/HoD username dari nama + NIP
echo "3. Setting username untuk KAJUR (dari nama + NIP)...\n";
/** @var mysqli_result|false $hods */
$hods = mysqli_query($conn, "SELECT users.id, users.name FROM users 
    LEFT JOIN head_of_departements ON users.id = head_of_departements.user_id 
    WHERE users.role = 'HoD'");

$count = 0;
if ($hods) {
    while(($row = mysqli_fetch_assoc($hods)) !== null) {
        // Format: kajur + nama lowercase tanpa spasi
        $username = 'kajur' . strtolower(str_replace(' ', '', $row['name']));
        mysqli_query($conn, "UPDATE users SET username = '$username' WHERE id = '{$row['id']}'");
        echo "  ✓ User {$row['id']} ({$row['name']}) → username: $username\n";
        $count++;
    }
}
echo "✓ Selesai: $count kajur\n\n";

// 4. Populate admin username
echo "4. Setting username untuk ADMIN...\n";
/** @var mysqli_result|false $admins */
$admins = mysqli_query($conn, "SELECT id, name FROM users WHERE role = 'admin'");
$count = 0;
if ($admins) {
    while(($row = mysqli_fetch_assoc($admins)) !== null) {
        $username = 'admin' . strtolower(str_replace(' ', '', $row['name']));
        mysqli_query($conn, "UPDATE users SET username = '$username' WHERE id = '{$row['id']}'");
        echo "  ✓ User {$row['id']} ({$row['name']}) → username: $username\n";
        $count++;
    }
}
echo "✓ Selesai: $count admin\n\n";

// 5. Show semua user dengan username baru
echo "=== HASIL AKHIR SEMUA USER ===\n";
/** @var mysqli_result|false $all */
$all = mysqli_query($conn, "SELECT id, email, name, username, role FROM users ORDER BY role, name");
echo str_pad("EMAIL", 30) . " | " . str_pad("USERNAME", 30) . " | " . str_pad("ROLE", 10) . " | " . str_pad("NAME", 30) . "\n";
echo str_repeat("-", 130) . "\n";
if ($all) {
    while(($row = mysqli_fetch_assoc($all)) !== null) {
        echo str_pad($row['email'] ?? '-', 30) . " | " . 
             str_pad($row['username'] ?? '-', 30) . " | " . 
             str_pad($row['role'], 10) . " | " . 
             str_pad($row['name'], 30) . "\n";
    }
}

mysqli_close($conn);
echo "\n✓ SELESAI! Semua username sudah di-set.\n";
?>
