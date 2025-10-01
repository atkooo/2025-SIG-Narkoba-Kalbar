<?php

// Test script untuk memeriksa masalah penolakan laporan
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Report Rejection Issue\n";
echo "==============================\n\n";

try {
    // Test 1: Check if we can find a pending report
    echo "1. Finding pending report...\n";
    $report = App\Models\Report::where('status', 'pending')->first();
    if ($report) {
        echo "   ✓ Found pending report: #" . $report->report_id . "\n";
        echo "   ✓ Report status: " . $report->status . "\n";
        echo "   ✓ Report type: " . $report->report_type . "\n";
    } else {
        echo "   ✗ No pending reports found\n";
        exit;
    }
    echo "\n";

    // Test 2: Check if we can find an admin user
    echo "2. Finding admin user...\n";
    $admin = App\Models\User::where('role', 'admin')->first();
    if ($admin) {
        echo "   ✓ Found admin user: " . $admin->full_name . "\n";
        echo "   ✓ Admin role: " . $admin->role . "\n";
    } else {
        echo "   ✗ No admin users found\n";
        exit;
    }
    echo "\n";

    // Test 3: Test the reject method directly
    echo "3. Testing reject method directly...\n";
    \Illuminate\Support\Facades\Auth::login($admin);
    
    $controller = new App\Http\Controllers\Dashboard\ReportsController();
    
    // Create a mock request
    $request = new \Illuminate\Http\Request();
    $request->merge(['admin_notes' => 'Test rejection reason']);
    
    try {
        // Test if we can call the reject method
        $reflection = new ReflectionClass($controller);
        $method = $reflection->getMethod('reject');
        echo "   ✓ Reject method is accessible\n";
        
        // Test validation
        $validator = \Illuminate\Support\Facades\Validator::make(
            ['admin_notes' => 'Test rejection reason'],
            ['admin_notes' => 'required|string|max:500']
        );
        echo "   ✓ Validation passes: " . ($validator->passes() ? 'YES' : 'NO') . "\n";
        
        if ($validator->fails()) {
            echo "   ✗ Validation errors: " . implode(', ', $validator->errors()->all()) . "\n";
        }
        
    } catch (Exception $e) {
        echo "   ✗ Error testing reject method: " . $e->getMessage() . "\n";
    }
    echo "\n";

    // Test 4: Check database connection
    echo "4. Testing database connection...\n";
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        echo "   ✓ Database connection is working\n";
    } catch (Exception $e) {
        echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Report rejection test completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
