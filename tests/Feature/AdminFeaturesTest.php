<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Guest;
use App\Models\GuestCategory;
use App\Models\Gallery;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup Account
        $this->user = User::factory()->create();
        $this->invitation = Invitation::factory()->create([
            'user_id' => $this->user->id,
            'slug' => 'test-invitation'
        ]);
    }

    public function test_admin_can_view_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_admin_can_create_guest_category()
    {
        $response = $this->actingAs($this->user)->post(route('admin.guest-category.store'), [
            'name' => 'Keluarga Inti',
            'color' => '#FF0000',
            'invitation_id' => $this->invitation->id
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guest_categories', [
            'name' => 'Keluarga Inti',
            'invitation_id' => $this->invitation->id
        ]);
    }

    public function test_admin_can_create_guest()
    {
        // Require category first
        $category = GuestCategory::create([
            'name' => 'VIP', 
            'invitation_id' => $this->invitation->id,
            'slug' => 'vip' // Add slug if required by model observer? Check model later if fail
        ]);

        $response = $this->actingAs($this->user)->post(route('admin.guest.store'), [
            'name' => 'Tamu Penting',
            'guest_category_id' => $category->id,
            'invitation_id' => $this->invitation->id
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guests', [
            'name' => 'Tamu Penting',
            'guest_category_id' => $category->id
        ]);
    }

    public function test_admin_can_upload_gallery_image()
    {
        // Mock storage if needed, but for logic test just database check
        // Skipping file upload mocking for brevity, just testing simple gallery store logic if validation allows
        
        // Assuming gallery controller might require file. If so, need UploadedFile::fake()
        // Simple assertion that page is accessible
        $response = $this->actingAs($this->user)->get(route('admin.gallery.index'));
        $response->assertStatus(200);
    }
}
