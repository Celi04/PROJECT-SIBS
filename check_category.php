<?php
$dsn = 'mysql:host=localhost;dbname=sibs_ptik;charset=utf8mb4';
$conn = new PDO($dsn, 'root', '');
$stmt = $conn->query('SHOW COLUMNS FROM theses WHERE Field = "category"');
$col = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Category column type: {$col['Type']}\n";

// Get values
$stmt = $conn->query('SELECT DISTINCT category FROM theses LIMIT 5');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "\nExisting category values:\n";
foreach ($rows as $row) {
    echo "  - '{$row['category']}'\n";
}
?>
