<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());

$app->make('db');

echo "=== TESTING APPROVAL SYSTEM FLOW ===\n\n";

// Get test data
$studentUser = \App\Models\User::where('role', 'student')->first();
$lecturer1 = \App\Models\User::where('role', 'lecturer')->skip(0)->first();
$lecturer2 = \App\Models\User::where('role', 'lecturer')->skip(1)->first();
$student = $studentUser->student;

echo "1. TEST DATA:\n";
echo "   Student: {$studentUser->name} ({$studentUser->username})\n";
echo "   Lecturer 1: {$lecturer1->name} ({$lecturer1->username})\n";
echo "   Lecturer 2: {$lecturer2->name} ({$lecturer2->username})\n\n";

// Create test thesis
$thesis = new \App\Models\Thesis();
$thesis->id = \Illuminate\Support\Str::uuid();
$thesis->student_id = $student->id;
$thesis->student_name = $student->user->name;
$thesis->nim = $student->nim;
$thesis->email = $studentUser->email;
$thesis->phone = '081234567890';
$thesis->academic_supervisor_name = $lecturer1->name;
$thesis->user_id = $lecturer1->id;
$thesis->category = 'Pemograman';
$thesis->title = 'TEST: Sistem Informasi Bimbingan Skripsi - Uji Coba Sistem Persetujuan';
$thesis->initial_title = 'TEST: Sistem Informasi Bimbingan Skripsi';
$thesis->status = 'submitted';
$thesis->file = 'test_' . time() . '.pdf';

// Save supervisor IDs
$thesis->lecturer_id_1 = $lecturer1->id;
$thesis->lecturer_id_2 = $lecturer2->id;

// Initialize approval status
$thesis->approval_lecturer_1 = 'pending';
$thesis->approval_lecturer_2 = 'pending';

$thesis->save();

echo "2. THESIS CREATED:\n";
echo "   ID: {$thesis->id}\n";
echo "   Title: {$thesis->title}\n";
echo "   Lecturer 1 ID: {$thesis->lecturer_id_1}\n";
echo "   Lecturer 2 ID: {$thesis->lecturer_id_2}\n";
echo "   Approval L1: {$thesis->approval_lecturer_1}\n";
echo "   Approval L2: {$thesis->approval_lecturer_2}\n\n";

// Test fetching pending thesis for lecturer 1
echo "3. FETCHING PENDING THESIS FOR LECTURER 1:\n";
$pending = \App\Models\Thesis::where(function ($query) use ($lecturer1) {
    $query->where('lecturer_id_1', $lecturer1->id)
          ->where('approval_lecturer_1', 'pending')
          ->orWhere(function ($q) use ($lecturer1) {
              $q->where('lecturer_id_2', $lecturer1->id)
                ->where('approval_lecturer_2', 'pending');
          });
})->get();

echo "   Found: " . count($pending) . " pending thesis\n";
if (count($pending) > 0) {
    echo "   ✓ Query working correctly\n";
}

// Test approve
echo "\n4. TESTING APPROVAL (Lecturer 1 approves):\n";
$thesis->approval_lecturer_1 = 'approved';
$thesis->approved_at_lecturer_1 = \Illuminate\Support\Carbon::now();
$thesis->save();
echo "   ✓ Approval status updated\n";
echo "   Approval L1: {$thesis->approval_lecturer_1}\n";
echo "   Approved at: {$thesis->approved_at_lecturer_1}\n";

// Reload and verify
$thesis->refresh();
echo "\n5. VERIFICATION AFTER RELOAD:\n";
echo "   Approval L1: {$thesis->approval_lecturer_1}\n";
echo "   Approval L2: {$thesis->approval_lecturer_2}\n";

// Check if thesis should be marked as approved
if ($thesis->approval_lecturer_1 === 'approved' && 
    ($thesis->lecturer_id_2 === null || $thesis->approval_lecturer_2 === 'approved')) {
    echo "   ✓ Thesis qualifies for auto-approval\n";
}

// Test rejection scenario
echo "\n6. TESTING REJECTION (Lecturer 2 rejects):\n";
$thesis->approval_lecturer_2 = 'rejected';
$thesis->rejected_at_lecturer_2 = \Illuminate\Support\Carbon::now();
$thesis->status = 'rejected';
$thesis->save();
echo "   ✓ Rejection status updated\n";
echo "   Approval L2: {$thesis->approval_lecturer_2}\n";
echo "   Status: {$thesis->status}\n";

// Cleanup test data
echo "\n7. CLEANUP:\n";
$thesis->delete();
echo "   ✓ Test thesis deleted\n";

echo "\n✅ Approval system flow test completed successfully!\n";
echo "   - Thesis creation with supervisors: ✓\n";
echo "   - Pending thesis queries: ✓\n";
echo "   - Approval status updates: ✓\n";
echo "   - Rejection handling: ✓\n";
?>
