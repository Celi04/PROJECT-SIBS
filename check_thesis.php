<?php
/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');
$thesis_id = 'a0e82f94-820a-4bae-8d74-544fb619ca3a';
/** @var mysqli_result|false $result */
$result = mysqli_query($conn, "SELECT id, title FROM theses WHERE id = '$thesis_id'");
/** @var array|null $row */
$row = $result ? mysqli_fetch_assoc($result) : null;

if ($row) {
    echo "✓ Thesis ditemukan: " . $row['title'] . "\n";
} else {
    echo "❌ Thesis TIDAK ditemukan!\n";
    
    // Check semua thesis
    /** @var mysqli_result|false $all */
    $all = mysqli_query($conn, "SELECT id, title FROM theses LIMIT 5");
    echo "\nDaftar thesis di database:\n";
    if ($all) {
        while (($t = mysqli_fetch_assoc($all)) !== null) {
            echo "- " . $t['id'] . ": " . substr($t['title'], 0, 50) . "\n";
        }
    }
}

mysqli_close($conn);
?>
