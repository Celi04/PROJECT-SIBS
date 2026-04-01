<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "=== AKUN LOGIN SISTEM BIMBINGAN SKRIPSI ===\n\n";

$users = User::all();

echo "👑 ADMIN:\n";
$admin = $users->where('role', 'admin')->first();
if ($admin) {
    echo "Email: {$admin->email}\n";
    echo "Password: password\n\n";
}

echo "🏫 KAPRODI:\n";
$kaprodi = $users->where('role', 'HoD')->first();
if ($kaprodi) {
    echo "Email: {$kaprodi->email}\n";
    echo "Password: password\n\n";
}

echo "👨‍🏫 DOSEN:\n";
$dosenUsers = $users->where('role', 'lecturer');
foreach ($dosenUsers as $index => $dosen) {
    echo ($index + 1) . ". Email: {$dosen->email}\n";
    echo "   Password: password\n";
    echo "   NIDN: $dosen->lecturer->nidn ?? 'N/A'\n\n";
}

echo "🎓 MAHASISWA:\n";
$studentUsers = $users->where('role', 'student');
foreach ($studentUsers as $index => $student) {
    echo ($index + 1) . ". Email: {$student->email}\n";
    echo "   Password: password\n";
    echo "   NIM: $student->student->nim ?? 'N/A'\n\n";
}

echo "Total Users: " . $users->count() . "\n";
echo "Total Dosen: " . $dosenUsers->count() . "\n";
echo "Total Mahasiswa: " . $studentUsers->count() . "\n";
