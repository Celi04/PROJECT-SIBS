<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Thesis;
use App\Models\Guidance;
use App\Models\ExamResult;
use App\Models\Student;

echo "════════════════════════════════════════════════════════════════\n";
echo "VERIFIKASI SISTEM RELASI DAN APPROVAL WORKFLOW\n";
echo "════════════════════════════════════════════════════════════════\n\n";

// 1. Check Theses Table Columns
echo "1. THESES TABLE STRUCTURE\n";
echo "───────────────────────────────────────────────────────────────\n";
$thesesColumns = DB::getSchemaBuilder()->getColumnListing('theses');
echo "Columns: " . implode(', ', $thesesColumns) . "\n\n";

// Check if approval fields exist
if (in_array('approval_lecturer_1', $thesesColumns) && in_array('approval_lecturer_2', $thesesColumns)) {
    echo "✅ Approval fields untuk lecturer EXIST\n";
    echo "   - approval_lecturer_1\n";
    echo "   - approval_lecturer_2\n\n";
} else {
    echo "⚠️  Approval fields TIDAK DITEMUKAN di theses table\n";
    echo "   Fields yang ada: " . implode(', ', array_filter($thesesColumns, fn($col) => strpos($col, 'approval') !== false)) . "\n\n";
}

// Check if lecturer_id_1 and lecturer_id_2 exist
if (in_array('lecturer_id_1', $thesesColumns) && in_array('lecturer_id_2', $thesesColumns)) {
    echo "✅ Supervisor fields EXIST\n";
    echo "   - lecturer_id_1\n";
    echo "   - lecturer_id_2\n\n";
} else {
    echo "⚠️  Supervisor lecturer_id fields TIDAK DITEMUKAN\n\n";
}

// 2. Check Guidances Table Columns
echo "2. GUIDANCES TABLE STRUCTURE\n";
echo "───────────────────────────────────────────────────────────────\n";
$guidancesColumns = DB::getSchemaBuilder()->getColumnListing('guidances');
echo "Columns: " . implode(', ', $guidancesColumns) . "\n\n";

// 3. Check ExamResults Table Columns
echo "3. EXAM_RESULTS TABLE STRUCTURE\n";
echo "───────────────────────────────────────────────────────────────\n";
$examResultsColumns = DB::getSchemaBuilder()->getColumnListing('exam_results');
echo "Columns: " . implode(', ', $examResultsColumns) . "\n\n";

// 4. Check data samples
echo "4. DATA SAMPLES\n";
echo "───────────────────────────────────────────────────────────────\n";

$thesisCount = Thesis::count();
$guidanceCount = Guidance::count();
$examCount = ExamResult::count();

echo "Total Thesis Records: $thesisCount\n";
echo "Total Guidance Records: $guidanceCount\n";
echo "Total Exam Results Records: $examCount\n\n";

// 5. Check relationships
if ($thesisCount > 0) {
    $thesis = Thesis::first();
    echo "Sample Thesis:\n";
    echo "  - ID: " . $thesis->id . "\n";
    echo "  - Student: " . ($thesis->student ? $thesis->student->user->name : 'NOT FOUND') . "\n";
    echo "  - Status: " . $thesis->status . "\n";
    
    if (in_array('approval_lecturer_1', $thesesColumns)) {
        echo "  - Approval Lecturer 1: " . $thesis->approval_lecturer_1 . "\n";
        echo "  - Approval Lecturer 2: " . $thesis->approval_lecturer_2 . "\n";
    }
    
    if (in_array('lecturer_id_1', $thesesColumns)) {
        echo "  - Lecturer ID 1: " . $thesis->lecturer_id_1 . "\n";
        echo "  - Lecturer ID 2: " . $thesis->lecturer_id_2 . "\n";
    }
    echo "\n";
}

if ($guidanceCount > 0) {
    $guidance = Guidance::first();
    echo "Sample Guidance:\n";
    echo "  - ID: " . $guidance->id . "\n";
    echo "  - Student: " . ($guidance->student ? $guidance->student->user->name : 'NOT FOUND') . "\n";
    echo "  - Thesis: " . ($guidance->thesis ? $guidance->thesis->title : 'NOT FOUND') . "\n";
    echo "  - Lecturer: " . ($guidance->lecturer ? $guidance->lecturer->user->name : 'NOT FOUND') . "\n";
    echo "  - Schedule: " . ($guidance->schedule ? $guidance->schedule->format('Y-m-d H:i') : 'NOT SET') . "\n\n";
}

if ($examCount > 0) {
    $exam = ExamResult::first();
    echo "Sample Exam Result:\n";
    echo "  - ID: " . $exam->id . "\n";
    echo "  - Student: " . ($exam->student ? $exam->student->user->name : 'NOT FOUND') . "\n";
    echo "  - Thesis: " . ($exam->thesis ? $exam->thesis->title : 'NOT FOUND') . "\n";
    echo "  - Guidance: " . ($exam->guidance ? $exam->guidance->id : 'NOT FOUND') . "\n\n";
}

echo "════════════════════════════════════════════════════════════════\n";
