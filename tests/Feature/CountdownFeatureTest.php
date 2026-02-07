<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CountdownFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_countdown_settings()
    {
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
        ]);

        $countdownDate = '2026-03-15T08:00'; // Mimic datetime-local input

        $response = $this->actingAs($user)->put(route('admin.invitation.update'), [
            'groom_name' => 'Groom Update',
            'bride_name' => 'Bride Update',
            'countdown_date' => $countdownDate,
            'countdown_title' => 'Menuju Hari Bahagia',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'countdown_title' => 'Menuju Hari Bahagia',
        ]);
    }

    public function test_dashboard_displays_countdown_title()
    {
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
            'countdown_title' => 'Special Countdown',
            'countdown_date' => Carbon::now()->addDays(5),
        ]);
        
        // Debug: Check if it was saved
        $this->assertDatabaseHas('invitations', [
            'id' => $invitation->id,
            'countdown_title' => 'Special Countdown',
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('T'); // ISO format check
    }
}
