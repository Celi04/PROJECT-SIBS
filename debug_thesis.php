<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// The thesis ID dari URL error
$thesisId = 'a0e813a2-51a8-4363-b43d-2c86f29b06f2';

echo "=== DEBUG THESIS ===\n\n";

$thesis = \App\Models\Thesis::find($thesisId);

if (!$thesis) {
    echo "❌ Thesis dengan ID $thesisId TIDAK DITEMUKAN\n";
    
    echo "\nDaftar semua thesis:\n";
    $allTheses = \App\Models\Thesis::all();
    foreach ($allTheses as $t) {
        echo "  - {$t->id} (student_id: {$t->student_id})\n";
    }
} else {
    echo "✓ Thesis DITEMUKAN\n";
    echo "  ID: {$thesis->id}\n";
    echo "  Title: {$thesis->title}\n";
    echo "  Student ID: {$thesis->student_id}\n";
    
    $student = $thesis->student;
    if ($student) {
        echo "\n✓ Student DITEMUKAN\n";
        echo "  ID: {$student->id}\n";
        echo "  NIM: {$student->nim}\n";
        echo "  User ID: {$student->user_id}\n";
        
        $user = $student->user;
        if ($user) {
            echo "\n✓ User DITEMUKAN\n";
            echo "  ID: {$user->id}\n";
            echo "  Email: {$user->email}\n";
            echo "  Role: {$user->role}\n";
        } else {
            echo "\n❌ User TIDAK DITEMUKAN untuk student ini\n";
        }
    } else {
        echo "\n❌ Student TIDAK DITEMUKAN untuk thesis ini\n";
    }
}

echo "\n\n=== DEBUG LOGGED IN USER ===\n\n";

// Check current user
$user = auth()->user();
if ($user) {
    echo "✓ User sedang login\n";
    echo "  Email: {$user->email}\n";
    echo "  Role: {$user->role}\n";
    
    $student = $user->student;
    if ($student) {
        echo "\n✓ Student DITEMUKAN untuk user ini\n";
        echo "  ID: {$student->id}\n";
        echo "  NIM: {$student->nim}\n";
    } else {
        echo "\n❌ Student TIDAK DITEMUKAN untuk user ini\n";
    }
} else {
    echo "❌ User TIDAK login\n";
}

echo "\n";

?>
