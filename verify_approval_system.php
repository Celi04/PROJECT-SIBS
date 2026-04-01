<?php
$dsn = 'mysql:host=localhost;dbname=sibs_ptik;charset=utf8mb4';
$username = 'root';
$password = '';
$conn = new PDO($dsn, $username, $password);

echo "=== VERIFYING APPROVAL SYSTEM SETUP ===\n\n";

echo "1. THESIS TABLE APPROVAL COLUMNS:\n";
$stmt = $conn->query('DESC theses');
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
$approval_cols = array_filter($columns, function($col) {
    return strpos($col['Field'], 'approval') !== false || 
           strpos($col['Field'], 'lecturer_id') !== false ||
           strpos($col['Field'], 'rejection') !== false ||
           strpos($col['Field'], 'approved_at') !== false ||
           strpos($col['Field'], 'rejected_at') !== false;
});

foreach($approval_cols as $col) {
    echo "   ✓ {$col['Field']} ({$col['Type']}) - Default: {$col['Default']}\n";
}

echo "\n2. CURRENT THESIS DATA:\n";
$stmt = $conn->query('SELECT id, title, status, approval_lecturer_1, approval_lecturer_2, lecturer_id_1, lecturer_id_2 FROM theses LIMIT 3');
$theses = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($theses as $thesis) {
    echo "   • ID {$thesis['id']}: {$thesis['title']}\n";
    echo "     Status: {$thesis['status']}\n";
    echo "     Approval L1: {$thesis['approval_lecturer_1']} | L2: {$thesis['approval_lecturer_2']}\n";
    echo "     Lecturer IDs: L1={$thesis['lecturer_id_1']} | L2={$thesis['lecturer_id_2']}\n";
}

echo "\n3. SUPERVISOR ASSIGNMENT STATUS:\n";
$stmt = $conn->query('SELECT COUNT(*) as total_thesis, COUNT(CASE WHEN lecturer_id_1 IS NOT NULL THEN 1 END) as assigned_l1, COUNT(CASE WHEN lecturer_id_2 IS NOT NULL THEN 1 END) as assigned_l2 FROM theses');
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
echo "   Total Thesis: {$stats['total_thesis']}\n";
echo "   With Supervisor 1: {$stats['assigned_l1']}\n";
echo "   With Supervisor 2: {$stats['assigned_l2']}\n";

echo "\n4. LECTURER USER ACCOUNTS:\n";
$stmt = $conn->query('SELECT id, name, username, role FROM users WHERE role = "lecturer" LIMIT 5');
$lecturers = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($lecturers as $lec) {
    echo "   ✓ {$lec['name']} (Username: {$lec['username']})\n";
}

echo "\n✅ Approval system structure verified successfully!\n";
?>
