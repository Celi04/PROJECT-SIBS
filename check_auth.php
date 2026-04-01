<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

$email = 'mursyalina.mahasiswa220401145@example.com';
$username = '220401145';
$pass = 'password';

$userByEmail = User::where('email', $email)->first();
echo "Found by email: " . ($userByEmail ? $userByEmail->id : 'no') . PHP_EOL;

$attemptEmail = Auth::attempt(['email' => $email, 'password' => $pass]);
echo "Auth attempt by email: " . ($attemptEmail ? 'SUCCESS' : 'FAIL') . PHP_EOL;

$attemptUsername = Auth::attempt(['username' => $username, 'password' => $pass]);
echo "Auth attempt by username (NIM): " . ($attemptUsername ? 'SUCCESS' : 'FAIL') . PHP_EOL;

$attemptEmailInUsername = Auth::attempt(['username' => $email, 'password' => $pass]);
echo "Auth attempt with email placed in username field: " . ($attemptEmailInUsername ? 'SUCCESS' : 'FAIL') . PHP_EOL;

?>