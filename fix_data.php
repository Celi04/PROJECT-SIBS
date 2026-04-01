<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Update null lecturer_id_1 dengan lecturer pertama
$lecturer = \App\Models\Lecturer::first();

if ($lecturer) {
    \App\Models\Student::whereNull('lecturer_id_1')->update(['lecturer_id_1' => $lecturer->id]);
    echo "Updated students with lecturer_id_1\n";
} else {
    echo "No lecturer found\n";
}

// Delete users yang tidak punya student record
\App\Models\User::where('role', 'student')
    ->whereDoesntHave('student')
    ->delete();

echo "Cleaned up invalid student users\n";

// Check thesis records
$theses = \App\Models\Thesis::all();
foreach ($theses as $thesis) {
    if (!\App\Models\Student::find($thesis->student_id)) {
        echo "Thesis {$thesis->id} has invalid student_id\n";
        $thesis->delete();
    }
}

echo "Done!\n";

?>
