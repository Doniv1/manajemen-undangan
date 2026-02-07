<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReportFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_timeline_data_structure()
    {
        $user = User::factory()->create();
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
        ]);

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name' => 'Guest 1',
        ]);

        Attendance::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest->id,
            'checked_in_at' => Carbon::today()->setHour(9)->setMinute(30), // 09:30
        ]);

        $response = $this->actingAs($user)->get(route('admin.report'));

        $response->assertOk();
        // Check if the check-in count (1) is present in the computed timeline bars or text
        // In the view, the height is calculated. We can check if the view rendered successfully.
        // Or check view data
        $response->assertViewHas('timeline');
        $timeline = $response->viewData('timeline');
        $this->assertEquals(1, $timeline->firstWhere('hour', 9)->count);
    }
}
