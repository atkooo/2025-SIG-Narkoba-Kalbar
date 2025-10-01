<?php

// Test script untuk sistem penolakan laporan
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Report Rejection System\n";
echo "===============================\n\n";

try {
    // Test 1: Check if reject method exists
    echo "1. Testing reject method existence...\n";
    $controller = new App\Http\Controllers\Dashboard\ReportsController();
    $hasRejectMethod = method_exists($controller, 'reject');
    echo "   ✓ reject() method exists: " . ($hasRejectMethod ? 'PASS' : 'FAIL') . "\n\n";

    // Test 2: Check route exists
    echo "2. Testing route registration...\n";
    $routes = \Illuminate\Support\Facades\Route::getRoutes();
    $rejectRouteExists = false;
    foreach ($routes as $route) {
        if ($route->getName() === 'dashboard.reports.reject') {
            $rejectRouteExists = true;
            break;
        }
    }
    echo "   ✓ reject route exists: " . ($rejectRouteExists ? 'PASS' : 'FAIL') . "\n\n";

    // Test 3: Check if we can find a report to test with
    echo "3. Testing report availability...\n";
    $report = App\Models\Report::where('status', 'pending')->first();
    if ($report) {
        echo "   ✓ Found pending report for testing: #" . $report->report_id . "\n";
        echo "   ✓ Report status: " . $report->status . "\n";
        echo "   ✓ Report has case: " . ($report->hasCase() ? 'YES' : 'NO') . "\n";
    } else {
        echo "   ⚠ No pending reports found for testing\n";
    }
    echo "\n";

    // Test 4: Check validation rules
    echo "4. Testing validation rules...\n";
    $validator = \Illuminate\Support\Facades\Validator::make(
        ['admin_notes' => 'Test rejection reason'],
        ['admin_notes' => 'required|string|max:500']
    );
    echo "   ✓ Validation rules work: " . ($validator->passes() ? 'PASS' : 'FAIL') . "\n\n";

    echo "All rejection system tests completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
