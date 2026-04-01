<?php
/** @var mysqli $conn */
$conn = mysqli_connect('localhost', 'root', '', 'sibs_ptik');

echo "=== STUDENTS TABLE ===\n";
/** @var mysqli_result $s */
$s = mysqli_query($conn, 'SELECT id, user_id, nim FROM students');
$count = 0;
if ($s) {
    while(($r = mysqli_fetch_assoc($s)) !== null && $count++ < 5) {
        echo "Student ID: " . $r['id'] . " | User ID: " . $r['user_id'] . " | NIM: " . $r['nim'] . "\n";
    }
}

echo "\n=== LECTURERS TABLE ===\n";
/** @var mysqli_result $l */
$l = mysqli_query($conn, 'SELECT id, user_id FROM lecturers');
$count = 0;
if ($l) {
    while(($r = mysqli_fetch_assoc($l)) !== null && $count++ < 5) {
        echo "Lecturer ID: " . $r['id'] . " | User ID: " . $r['user_id'] . "\n";
    }
}

echo "\n=== HEAD_OF_DEPARTEMENTS TABLE ===\n";
/** @var mysqli_result $h */
$h = mysqli_query($conn, 'SELECT id, user_id FROM head_of_departements');
if ($h) {
    while(($r = mysqli_fetch_assoc($h)) !== null) {
        echo "HoD ID: " . $r['id'] . " | User ID: " . $r['user_id'] . "\n";
    }
}

echo "\n=== USERS TABLE ===\n";
/** @var mysqli_result $u */
$u = mysqli_query($conn, 'SELECT id, email, name, role FROM users');
$count = 0;
if ($u) {
    while(($r = mysqli_fetch_assoc($u)) !== null && $count++ < 10) {
        echo "User ID: " . $r['id'] . " | Email: " . $r['email'] . " | Role: " . $r['role'] . "\n";
    }
}

mysqli_close($conn);
?>
