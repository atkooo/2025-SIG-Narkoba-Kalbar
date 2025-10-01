<?php

// Test script untuk memeriksa permission dan middleware
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Dashboard Permission System\n";
echo "==================================\n\n";

try {
    // Test 1: Check middleware exists
    echo "1. Testing middleware registration...\n";
    $middlewareExists = \Illuminate\Support\Facades\Route::hasMiddlewareGroup('role');
    echo "   ✓ Role middleware group exists: " . ($middlewareExists ? 'PASS' : 'FAIL') . "\n\n";

    // Test 2: Check if we can find admin users
    echo "2. Testing admin user availability...\n";
    $adminUsers = App\Models\User::where('role', 'admin')->get();
    echo "   ✓ Admin users found: " . $adminUsers->count() . "\n";
    
    if ($adminUsers->count() > 0) {
        $admin = $adminUsers->first();
        echo "   ✓ First admin: " . $admin->full_name . " (ID: " . $admin->user_id . ")\n";
    }
    echo "\n";

    // Test 3: Check if we can find pending reports
    echo "3. Testing report availability for rejection...\n";
    $pendingReports = App\Models\Report::where('status', 'pending')->get();
    echo "   ✓ Pending reports found: " . $pendingReports->count() . "\n";
    
    if ($pendingReports->count() > 0) {
        $report = $pendingReports->first();
        echo "   ✓ First pending report: #" . $report->report_id . "\n";
        echo "   ✓ Report type: " . $report->report_type . "\n";
        echo "   ✓ Reporter: " . ($report->reporter ? $report->reporter->full_name : 'Unknown') . "\n";
    }
    echo "\n";

    // Test 4: Check route accessibility
    echo "4. Testing route accessibility...\n";
    $rejectRoute = \Illuminate\Support\Facades\Route::getRoutes()->getByName('dashboard.reports.reject');
    if ($rejectRoute) {
        echo "   ✓ Reject route found\n";
        echo "   ✓ Route URI: " . $rejectRoute->uri() . "\n";
        echo "   ✓ Route methods: " . implode(', ', $rejectRoute->methods()) . "\n";
        echo "   ✓ Route middleware: " . implode(', ', $rejectRoute->gatherMiddleware()) . "\n";
    } else {
        echo "   ✗ Reject route not found\n";
    }
    echo "\n";

    echo "Permission system test completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
