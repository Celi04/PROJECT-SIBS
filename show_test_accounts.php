<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "╔════════════════════════════════════════════════════════════════════╗\n";
echo "║              DAFTAR AKUN UJI SISTEM (DATA REAL)                   ║\n";
echo "╚════════════════════════════════════════════════════════════════════╝\n\n";

echo "🎓 MAHASISWA (6)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
User::where('role', 'student')->orderBy('name')->get()->each(function ($u) {
    echo sprintf("Email     : %s\n", $u->email);
    echo sprintf("Username  : %s (NIM)\n", $u->username);
    echo sprintf("Nama      : %s\n", $u->name);
    echo sprintf("Password  : password\n");
    echo "───────────────────────────────────────────────────────────────────\n";
});

echo "\n👨‍🏫 DOSEN (6)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
User::where('role', 'lecturer')->orderBy('name')->get()->each(function ($u) {
    echo sprintf("Email     : %s\n", $u->email);
    echo sprintf("Username  : %s (NIP)\n", $u->username);
    echo sprintf("Nama      : %s\n", $u->name);
    echo sprintf("Password  : password\n");
    echo "───────────────────────────────────────────────────────────────────\n";
});

echo "\n📋 KAPRODI / HEAD OF DEPARTMENT (1)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
User::where('role', 'HoD')->orderBy('name')->get()->each(function ($u) {
    echo sprintf("Email     : %s\n", $u->email);
    echo sprintf("Username  : %s\n", $u->username);
    echo sprintf("Nama      : %s\n", $u->name);
    echo sprintf("Password  : password\n");
    echo "───────────────────────────────────────────────────────────────────\n";
});

echo "\n⚙️  ADMIN (1)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
User::where('role', 'admin')->orderBy('name')->get()->each(function ($u) {
    echo sprintf("Email     : %s\n", $u->email);
    echo sprintf("Username  : %s\n", $u->username);
    echo sprintf("Nama      : %s\n", $u->name);
    echo sprintf("Password  : password\n");
    echo "───────────────────────────────────────────────────────────────────\n";
});

echo "\n✅ TOTAL AKUN: " . User::count() . " akun\n\n";
echo "📝 CARA LOGIN:\n";
echo "   • Email + Password (recommended)\n";
echo "   • Username + Password (juga bisa)\n\n";
?>
