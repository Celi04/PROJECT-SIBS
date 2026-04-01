<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DAFTAR SEMUA USER STUDENT ===\n\n";

$users = \App\Models\User::where('role', 'student')->get();

foreach ($users as $user) {
    echo "Email: {$user->email}\n";
    echo "  User ID: {$user->id}\n";
    
    $student = $user->student;
    if ($student) {
        echo "  Student ID: {$student->id}\n";
        echo "  NIM: {$student->nim}\n";
        
        $thesis = \App\Models\Thesis::where('student_id', $student->id)->first();
        if ($thesis) {
            echo "  Thesis: {$thesis->title}\n";
            echo "    ID: {$thesis->id}\n";
        } else {
            echo "  Thesis: TIDAK ADA\n";
        }
    } else {
        echo "  Student: TIDAK ADA\n";
    }
    echo "\n";
}

?>
