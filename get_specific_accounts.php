<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== AKUN LOGIN SPESIFIK ===\n\n";

echo "👑 ADMIN:\n";
$admin = App\Models\User::where('role', 'admin')->first();
echo "Email: " . (optional($admin)->email ?? 'Tidak ditemukan') . "\n";
echo "Password: password\n\n";

echo "👨‍💼 KETUA JURUSAN:\n";
$hod = App\Models\User::where('role', 'HoD')->first();
echo "Email: " . (optional($hod)->email ?? 'Tidak ditemukan') . "\n";
echo "Password: password\n\n";

echo "👨‍🏫 DOSEN (3 contoh):\n";
$lecturers = App\Models\User::where('role', 'lecturer')->take(3)->get();
if ($lecturers->isEmpty()) {
    echo "Tidak ada data dosen.\n\n";
} else {
    foreach ($lecturers as $index => $lecturer) {
        echo ($index + 1) . ". Email: " . (optional($lecturer)->email ?? 'Tidak ditemukan') . "\n";
        echo "   Password: " . (optional($lecturer)->username ?? 'tidak tersedia') . "\n";
        echo "   NIDN: " . (optional($lecturer)->username ?? 'tidak tersedia') . "\n\n";
    }
}

echo "🎓 MAHASISWA (3 contoh):\n";
$students = App\Models\User::where('role', 'student')->take(3)->get();
if ($students->isEmpty()) {
    echo "Tidak ada data mahasiswa.\n\n";
} else {
    foreach ($students as $index => $student) {
        echo ($index + 1) . ". Email: " . (optional($student)->email ?? 'Tidak ditemukan') . "\n";
        echo "   Password: " . (optional($student)->username ?? 'tidak tersedia') . "\n";
        echo "   NIM: " . (optional($student)->username ?? 'tidak tersedia') . "\n\n";
    }
}

