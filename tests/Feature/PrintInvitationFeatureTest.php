<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrintInvitationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_print_invitation_page()
    {
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
            'akad_date' => now()->addDays(10),
            'akad_time_start' => '08:00',
            'akad_location_name' => 'Masjid Besar',
        ]);

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name' => 'John Doe',
        ]);

        $response = $this->actingAs($user)->get(route('admin.guest.print', $guest));

        $response->assertOk();
        $response->assertSee('Undangan Fisik');
        $response->assertSee('John Doe');
        $response->assertSee('<svg', false); // Ensure QR code SVG is present
    }
}
