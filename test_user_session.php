<?php

// Test script untuk memeriksa user session dan role
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing User Session and Role System\n";
echo "====================================\n\n";

try {
    // Test 1: Check if we can simulate a login
    echo "1. Testing user authentication...\n";
    $admin = App\Models\User::where('role', 'admin')->first();
    if ($admin) {
        echo "   ✓ Admin user found: " . $admin->full_name . "\n";
        echo "   ✓ Admin role: " . $admin->role . "\n";
        echo "   ✓ Admin email: " . $admin->email . "\n";
        
        // Test if we can authenticate this user
        \Illuminate\Support\Facades\Auth::login($admin);
        $currentUser = \Illuminate\Support\Facades\Auth::user();
        echo "   ✓ Current authenticated user: " . ($currentUser ? $currentUser->full_name : 'None') . "\n";
        echo "   ✓ Current user role: " . ($currentUser ? $currentUser->role : 'None') . "\n";
    } else {
        echo "   ✗ No admin user found\n";
    }
    echo "\n";

    // Test 2: Test role middleware directly
    echo "2. Testing role middleware...\n";
    if ($currentUser) {
        $middleware = new \App\Http\Middleware\CheckRole();
        $request = \Illuminate\Http\Request::create('/test', 'POST');
        $request->setUserResolver(function () use ($currentUser) {
            return $currentUser;
        });
        
        try {
            $response = $middleware->handle($request, function ($req) {
                return response('OK');
            }, 'admin', 'investigator', 'reporter');
            echo "   ✓ Role middleware passed for admin user\n";
        } catch (\Exception $e) {
            echo "   ✗ Role middleware failed: " . $e->getMessage() . "\n";
        }
    }
    echo "\n";

    // Test 3: Test with non-admin user
    echo "3. Testing with non-admin user...\n";
    $regularUser = App\Models\User::where('role', '!=', 'admin')->first();
    if ($regularUser) {
        echo "   ✓ Regular user found: " . $regularUser->full_name . " (Role: " . $regularUser->role . ")\n";
        
        \Illuminate\Support\Facades\Auth::login($regularUser);
        $currentUser = \Illuminate\Support\Facades\Auth::user();
        
        try {
            $response = $middleware->handle($request, function ($req) {
                return response('OK');
            }, 'admin');
            echo "   ✗ Role middleware should have failed for non-admin user\n";
        } catch (\Exception $e) {
            echo "   ✓ Role middleware correctly blocked non-admin user: " . $e->getMessage() . "\n";
        }
    }
    echo "\n";

    echo "User session and role test completed!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
