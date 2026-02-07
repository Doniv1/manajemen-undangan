<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $invitation = $user->invitations()->first();

        if (!$invitation) {
            // Create a new invitation for the user if none exists
            $invitation = Invitation::create([
                'user_id' => $user->id,
                'groom_name' => 'Mempelai Pria',
                'bride_name' => 'Mempelai Wanita',
                'status' => 'draft',
            ]);
        }

        // Statistics
        $stats = [
            'total_guests' => $invitation->guests()->count(),
            'attended_guests' => $invitation->attendances()->count(),
            'pending_guests' => $invitation->guests()->where('rsvp_status', 'pending')->count(),
            'confirmed_guests' => $invitation->guests()->where('rsvp_status', 'hadir')->count(),
            'declined_guests' => $invitation->guests()->where('rsvp_status', 'tidak_hadir')->count(),
            'total_wishes' => $invitation->wishes()->count(),
        ];

        // Attendance percentage
        $stats['attendance_percentage'] = $stats['total_guests'] > 0 
            ? round(($stats['attended_guests'] / $stats['total_guests']) * 100, 1) 
            : 0;

        // Recent check-ins
        $recentCheckins = Attendance::with(['guest.category'])
            ->where('invitation_id', $invitation->id)
            ->orderBy('checked_in_at', 'desc')
            ->take(5)
            ->get();

        // Recent wishes
        $recentWishes = Wish::where('invitation_id', $invitation->id)
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Countdown to wedding
        $weddingDate = $invitation->countdown_date ?? $invitation->akad_date ?? $invitation->resepsi_date;
        $daysUntilWedding = $weddingDate ? now()->diffInDays($weddingDate, false) : null;

        return view('admin.dashboard', compact(
            'invitation',
            'stats',
            'recentCheckins',
            'recentWishes',
            'daysUntilWedding'
        ));
    }
}
