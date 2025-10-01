<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        return view('public.profile.index', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        try {
            $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->user_id . ',user_id',
                'phone_number' => 'required|string|max:15',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $updateData = [
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
            ];

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old profile image if exists
                if ($user->profile_image && Storage::disk('public')->exists('profile_images/' . $user->profile_image)) {
                    Storage::disk('public')->delete('profile_images/' . $user->profile_image);
                }

                // Store new profile image
                $file = $request->file('profile_image');
                $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('profile_images', $filename, 'public');
                
                $updateData['profile_image'] = $filename;
            }

            $user->update($updateData);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully'
                ]);
            }

            return redirect()->route('public.profile')->with('success', 'Profile updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    public function updatePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['current_password' => ['The current password is incorrect']]
                    ], 422);
                }
                return back()->withErrors(['current_password' => 'The current password is incorrect']);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password updated successfully'
                ]);
            }

            return redirect()->route('public.profile')->with('success', 'Password updated successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    public function deleteProfileImage(Request $request)
    {
        $user = Auth::user();
        
        try {
            if ($user->profile_image && Storage::disk('public')->exists('profile_images/' . $user->profile_image)) {
                Storage::disk('public')->delete('profile_images/' . $user->profile_image);
            }
            
            $user->update(['profile_image' => null]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Gambar profil berhasil dihapus'
                ]);
            }

            return redirect()->route('public.profile')->with('success', 'Gambar profil berhasil dihapus');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus gambar profil'
                ], 500);
            }
            
            return redirect()->route('public.profile')->with('error', 'Gagal menghapus gambar profil');
        }
    }
}