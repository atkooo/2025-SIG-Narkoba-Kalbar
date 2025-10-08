<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'full_name' => 'Test User',
            'phone_number' => '081234567890'
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function it_can_display_profile_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('profile'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.profile.index');
        $response->assertSee('Test User');
    }

    /** @test */
    public function it_can_update_profile_information()
    {
        $updateData = [
            'full_name' => 'Updated Test User',
            'email' => 'updated@example.com',
            'phone_number' => '081234567891'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profile updated successfully');

        $this->assertDatabaseHas('users', [
            'user_id' => $this->user->user_id,
            'full_name' => 'Updated Test User',
            'email' => 'updated@example.com',
            'phone_number' => '081234567891'
        ]);
    }

    /** @test */
    public function it_can_update_profile_with_profile_image()
    {
        // Skip test if GD extension is not available
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension is not installed');
        }

        $profileImage = UploadedFile::fake()->image('profile.jpg', 200, 200);

        $updateData = [
            'full_name' => 'Test User with Image',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => $profileImage
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profile updated successfully');

        $updatedUser = User::find($this->user->user_id);
        $this->assertNotNull($updatedUser->profile_image);
        
        Storage::disk('public')->assertExists('profile_images/' . $updatedUser->profile_image);
    }

    /** @test */
    public function it_replaces_existing_profile_image_when_updating()
    {
        // Skip test if GD extension is not available
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension is not installed');
        }

        // First, set an existing profile image
        $oldImage = UploadedFile::fake()->image('old-profile.jpg');
        $oldImagePath = $oldImage->store('profile_images', 'public');
        
        $this->user->update(['profile_image' => basename($oldImagePath)]);

        // Now update with a new image
        $newImage = UploadedFile::fake()->image('new-profile.jpg');

        $updateData = [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => $newImage
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profile updated successfully');

        $updatedUser = User::find($this->user->user_id);
        $this->assertNotEquals(basename($oldImagePath), $updatedUser->profile_image);
        
        // Old image should be deleted
        Storage::disk('public')->assertMissing($oldImagePath);
        
        // New image should exist
        Storage::disk('public')->assertExists('profile_images/' . $updatedUser->profile_image);
    }

    /** @test */
    public function it_validates_required_fields_when_updating_profile()
    {
        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), []);

        $response->assertSessionHasErrors([
            'full_name',
            'email',
            'phone_number'
        ]);
    }

    /** @test */
    public function it_validates_email_uniqueness_when_updating_profile()
    {
        $otherUser = User::factory()->create(['email' => 'other@example.com']);

        $updateData = [
            'full_name' => 'Test User',
            'email' => 'other@example.com', // Email already exists
            'phone_number' => '081234567890'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function it_allows_same_email_when_updating_own_profile()
    {
        $updateData = [
            'full_name' => 'Updated Test User',
            'email' => 'test@example.com', // Same email as current user
            'phone_number' => '081234567890'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profile updated successfully');
    }

    /** @test */
    public function it_validates_profile_image_file_type()
    {
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1000);

        $updateData = [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => $invalidFile
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['profile_image']);
    }

    /** @test */
    public function it_validates_profile_image_file_size()
    {
        // Skip test if GD extension is not available
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension is not installed');
        }

        $largeImage = UploadedFile::fake()->image('large-profile.jpg')->size(3000); // 3MB

        $updateData = [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => $largeImage
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['profile_image']);
    }

    /** @test */
    public function it_can_update_password()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Password updated successfully');

        $updatedUser = User::find($this->user->user_id);
        $this->assertTrue(Hash::check('newpassword123', $updatedUser->password));
    }

    /** @test */
    public function it_validates_current_password_when_updating_password()
    {
        $passwordData = [
            'current_password' => 'wrongpassword', // Wrong current password
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertSessionHasErrors(['current_password']);
    }

    /** @test */
    public function it_validates_password_confirmation_when_updating_password()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword' // Different confirmation
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function it_validates_password_minimum_length()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'short', // Less than 8 characters
            'password_confirmation' => 'short'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function it_can_delete_profile_image()
    {
        // Skip test if GD extension is not available
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD extension is not installed');
        }

        // First, set a profile image
        $profileImage = UploadedFile::fake()->image('profile.jpg');
        $imagePath = $profileImage->store('profile_images', 'public');
        
        $this->user->update(['profile_image' => basename($imagePath)]);

        $response = $this->actingAs($this->user)
            ->delete(route('profile.delete-image'));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Gambar profil berhasil dihapus');

        $updatedUser = User::find($this->user->user_id);
        $this->assertNull($updatedUser->profile_image);
        
        Storage::disk('public')->assertMissing($imagePath);
    }

    /** @test */
    public function it_handles_delete_profile_image_when_no_image_exists()
    {
        $response = $this->actingAs($this->user)
            ->delete(route('profile.delete-image'));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Gambar profil berhasil dihapus');
    }

    /** @test */
    public function it_can_handle_ajax_profile_update_request()
    {
        $updateData = [
            'full_name' => 'AJAX Updated User',
            'email' => 'ajax@example.com',
            'phone_number' => '081234567892'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData, [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Profile updated successfully'
        ]);

        $this->assertDatabaseHas('users', [
            'user_id' => $this->user->user_id,
            'full_name' => 'AJAX Updated User',
            'email' => 'ajax@example.com'
        ]);
    }

    /** @test */
    public function it_can_handle_ajax_password_update_request()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'ajaxpassword123',
            'password_confirmation' => 'ajaxpassword123'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData, [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);

        $updatedUser = User::find($this->user->user_id);
        $this->assertTrue(Hash::check('ajaxpassword123', $updatedUser->password));
    }

    /** @test */
    public function it_returns_validation_errors_for_ajax_requests()
    {
        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), [], [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'success',
            'errors' => [
                'full_name',
                'email',
                'phone_number'
            ]
        ]);
    }

    /** @test */
    public function it_requires_authentication_for_profile_operations()
    {
        $this->get(route('profile'))->assertRedirect('/login');
        $this->put(route('profile.update'), [])->assertRedirect('/login');
        $this->put(route('profile.update-password'), [])->assertRedirect('/login');
        $this->delete(route('profile.delete-image'))->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_file_upload_errors_gracefully()
    {
        // This test would require mocking file upload errors
        // For now, we'll test that validation prevents invalid uploads
        $updateData = [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => 'not-a-file' // Invalid file
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['profile_image']);
    }

    /** @test */
    public function it_preserves_other_profile_data_when_updating_specific_fields()
    {
        $originalData = [
            'full_name' => 'Original Name',
            'email' => 'original@example.com',
            'phone_number' => '081234567890'
        ];

        $this->user->update($originalData);

        $updateData = [
            'full_name' => 'Updated Name',
            'email' => 'original@example.com', // Keep same email
            'phone_number' => '081234567890' // Keep same phone
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Profile updated successfully');

        $updatedUser = User::find($this->user->user_id);
        $this->assertEquals('Updated Name', $updatedUser->full_name);
        $this->assertEquals('original@example.com', $updatedUser->email);
        $this->assertEquals('081234567890', $updatedUser->phone_number);
    }
}
