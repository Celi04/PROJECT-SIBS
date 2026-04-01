<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Thesis;
use App\Models\User;
use Illuminate\Database\Capsule\Manager as DB;

$app->make(\Illuminate\Contracts\Http\Kernel::class);

// Test load thesis dan student relationship
$thesis_id = 'a0e82f94-820a-4bae-8d74-544fb619ca3a';
$thesis = Thesis::find($thesis_id);

echo "=== TESTING THESIS->STUDENT RELATIONSHIP ===\n\n";

if (!$thesis) {
    echo "❌ Thesis tidak ditemukan!\n";
    exit;
}

echo "✓ Thesis ditemukan:\n";
echo "  ID: " . $thesis->id . "\n";
echo "  Student ID (dari field): " . $thesis->student_id . "\n";

// Try to load student relationship
$student = $thesis->student;

echo "\n✓ Student relasi:\n";
if ($student) {
    echo "  ID: " . $student->id . "\n";
    echo "  User ID: " . $student->user_id . "\n";
    echo "  NIM: " . $student->nim . "\n";
} else {
    echo "  ❌ TIDAK BISA LOAD (null)!\n";
    echo "  Ini berarti relasi tidak berfungsi!\n";
    exit;
}

// Test auth user
echo "\n=== TESTING LOGIN USER ===\n";
// Simulate mahasiswa4 user
$mahasiswa4 = User::where('email', 'mahasiswa4umri@gmail.com')->first();

if (!$mahasiswa4) {
    echo "❌ User mahasiswa4 tidak ditemukan!\n";
    exit;
}

echo "✓ User mahasiswa4:\n";
echo "  ID: " . $mahasiswa4->id . "\n";
echo "  Email: " . $mahasiswa4->email . "\n";

// Test the actual check from controller
echo "\n=== TESTING AUTHORIZATION CHECK ===\n";
echo "student->user_id: " . $student->user_id . "\n";
echo "auth user id: " . $mahasiswa4->id . "\n";
echo "Match: " . ((string)$student->user_id === (string)$mahasiswa4->id ? '✓ YES' : '❌ NO') . "\n";

if ((string)$student->user_id === (string)$mahasiswa4->id) {
    echo "\n✓ AUTHORIZATION SHOULD PASS!\n";
} else {
    echo "\n❌ AUTHORIZATION SHOULD FAIL!\n";
}
?>
