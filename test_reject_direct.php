<?php

// Test script untuk memeriksa method reject secara langsung
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Reject Method Directly\n";
echo "==============================\n\n";

try {
    // Test 1: Find a pending report
    echo "1. Finding pending report...\n";
    $report = App\Models\Report::where('status', 'pending')->first();
    if (!$report) {
        echo "   ✗ No pending reports found\n";
        exit;
    }
    echo "   ✓ Found pending report: #" . $report->report_id . "\n\n";

    // Test 2: Find admin user
    echo "2. Finding admin user...\n";
    $admin = App\Models\User::where('role', 'admin')->first();
    if (!$admin) {
        echo "   ✗ No admin users found\n";
        exit;
    }
    echo "   ✓ Found admin user: " . $admin->full_name . "\n\n";

    // Test 3: Login as admin
    echo "3. Logging in as admin...\n";
    \Illuminate\Support\Facades\Auth::login($admin);
    $currentUser = \Illuminate\Support\Facades\Auth::user();
    echo "   ✓ Logged in as: " . $currentUser->full_name . "\n";
    echo "   ✓ User role: " . $currentUser->role . "\n\n";

    // Test 4: Test reject method
    echo "4. Testing reject method...\n";
    
    // Create a mock request
    $request = new \Illuminate\Http\Request();
    $request->merge(['admin_notes' => 'Test rejection reason - automated test']);
    
    // Create controller instance
    $controller = new App\Http\Controllers\Dashboard\ReportsController();
    
    try {
        // Call the reject method
        $response = $controller->reject($request, $report);
        echo "   ✓ Reject method executed successfully\n";
        echo "   ✓ Response type: " . get_class($response) . "\n";
        
        // Check if report status was updated
        $report->refresh();
        echo "   ✓ Report status after rejection: " . $report->status . "\n";
        echo "   ✓ Report approved_by: " . $report->approved_by . "\n";
        echo "   ✓ Report admin_notes: " . ($report->admin_notes ? 'Set' : 'Not set') . "\n";
        
    } catch (\Exception $e) {
        echo "   ✗ Error in reject method: " . $e->getMessage() . "\n";
        echo "   ✗ Stack trace:\n" . $e->getTraceAsString() . "\n";
    }
    echo "\n";

    // Test 5: Test with invalid data
    echo "5. Testing with invalid data...\n";
    $invalidRequest = new \Illuminate\Http\Request();
    $invalidRequest->merge(['admin_notes' => '']); // Empty notes should fail validation
    
    try {
        $response = $controller->reject($invalidRequest, $report);
        echo "   ✗ Reject method should have failed with empty notes\n";
    } catch (\Exception $e) {
        echo "   ✓ Reject method correctly failed with empty notes: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Direct reject method test completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
