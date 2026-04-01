<?php
$dsn = 'mysql:host=localhost;dbname=sibs_ptik;charset=utf8mb4';
$conn = new PDO($dsn, 'root', '');
$stmt = $conn->query('SHOW COLUMNS FROM theses WHERE Field LIKE "approval%"');
$cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($cols as $col) {
    echo "{$col['Field']}: {$col['Type']}\n";
}
?>
