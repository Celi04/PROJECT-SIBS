<?php
// Validate syntax of all utility PHP files

$files = [
    'debug_mahasiswa4.php',
    'check_thesis_user_id.php',
    'check_thesis.php',
    'verify_thesis_owner.php',
    'populate_username.php',
    'simulate_edit.php',
];

echo "=== VALIDATING PHP FILES ===\n\n";

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $output = shell_exec("php -l " . escapeshellarg($path) . " 2>&1");
        if (strpos($output, 'No syntax errors') !== false) {
            echo "✓ $file - OK\n";
        } else {
            echo "✗ $file - ERROR:\n";
            echo "  " . trim($output) . "\n";
        }
    } else {
        echo "? $file - NOT FOUND\n";
    }
}

echo "\n✓ Validation complete!\n";
?>
