<?php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as DB;

$app = require 'bootstrap/app.php';

DB::addConnection(require 'config/database.php');
DB::setAsGlobal();
DB::bootEloquent();

// Check the student that owns the thesis
$student = DB::table('students')
    ->where('id', 'ee681abc-a8a4-4409-a7ed-8128674e4001')
    ->first();

echo "=== STUDENT RECORD ===\n";
if ($student) {
    echo "✓ Student ditemukan:\n";
    echo "  ID: " . $student->id . "\n";
    echo "  User ID: " . $student->user_id . "\n";
    echo "  NIM: " . $student->nim . "\n";
    echo "  Lecturer ID 1: " . ($student->lecturer_id_1 ?? 'null') . "\n";
    echo "  Lecturer ID 2: " . ($student->lecturer_id_2 ?? 'null') . "\n";
} else {
    echo "❌ Student TIDAK ditemukan!\n";
}

// Check the user
$user = DB::table('users')
    ->where('id', '7e6a3f72-cea9-4ab9-8c44-bdeb1b6a7434')
    ->first();

echo "\n=== USER RECORD ===\n";
if ($user) {
    echo "✓ User ditemukan:\n";
    echo "  ID: " . $user->id . "\n";
    echo "  Email: " . $user->email . "\n";
    echo "  Role: " . $user->role . "\n";
} else {
    echo "❌ User TIDAK ditemukan!\n";
}

// Check the thesis
$thesis = DB::table('theses')
    ->where('id', 'a0e813a2-51a8-4363-b43d-2c86f29b06f2')
    ->first();

echo "\n=== THESIS RECORD ===\n";
if ($thesis) {
    echo "✓ Thesis ditemukan:\n";
    echo "  ID: " . $thesis->id . "\n";
    echo "  Student ID: " . $thesis->student_id . "\n";
    echo "  Title: " . substr($thesis->title, 0, 60) . "...\n";
    echo "  Status: " . $thesis->status . "\n";
    
    echo "\n=== RELATIONSHIP CHECK ===\n";
    echo "Student ID match: " . (
        (string)$thesis->student_id === (string)$student->id 
        ? "✓ YES" 
        : "❌ NO (Thesis: " . $thesis->student_id . " vs Student: " . $student->id . ")"
    ) . "\n";
} else {
    echo "❌ Thesis TIDAK ditemukan!\n";
}
?>
