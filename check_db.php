<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

use App\Models\User;

echo "\n=== DATABASE CHECK ===\n";
echo "Total users: " . User::count() . "\n";
echo "Total lecturers: " . User::where('role', 'lecturer')->count() . "\n";
echo "Total students: " . User::where('role', 'student')->count() . "\n";
echo "Total admin: " . User::where('role', 'admin')->count() . "\n";

echo "\nFirst 10 lecturers:\n";
$lecturers = User::where('role', 'lecturer')->take(10)->get();
foreach ($lecturers as $lec) {
    echo "  - " . $lec->name . " (ID: " . $lec->id . ")\n";
}

echo "\nNeed to setup test data.\n";
