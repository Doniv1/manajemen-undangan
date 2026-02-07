<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScannerController extends Controller
{
    public function index()
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();
        
        $stats = [
            'total' => $invitation->guests()->count(),
            'attended' => $invitation->attendances()->count(),
            'pending' => $invitation->guests()->where('rsvp_status', 'pending')->count(),
        ];

        $recentCheckins = Attendance::with('guest.category')
            ->where('invitation_id', $invitation->id)
            ->orderBy('checked_in_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.scanner.index', compact('stats', 'recentCheckins'));
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();

        // Find guest by token
        $guest = Guest::where('invitation_id', $invitation->id)
            ->where('token', $request->token)
            ->first();

        if (!$guest) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu tidak ditemukan!',
            ], 404);
        }

        // Check if already checked in
        $existingCheckin = Attendance::where('guest_id', $guest->id)->first();
        if ($existingCheckin) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu sudah check-in sebelumnya!',
                'guest' => [
                    'name' => $guest->name,
                    'category' => $guest->category?->name,
                    'checked_in_at' => $existingCheckin->checked_in_at->format('H:i'),
                ],
            ], 409);
        }

        // Create check-in record
        $attendance = Attendance::create([
            'guest_id' => $guest->id,
            'invitation_id' => $invitation->id,
            'checked_in_by' => Auth::id(),
            'checked_in_at' => now(),
            'check_in_method' => $request->input('method', 'qr_scan'),
            'actual_guests' => $request->actual_guests ?? 1,
        ]);

        // Update guest RSVP status
        $guest->update(['rsvp_status' => 'hadir']);

        // Get updated stats and recent checkins
        $stats = [
            'total' => $invitation->guests()->count(),
            'attended' => $invitation->attendances()->count(),
            'pending' => $invitation->guests()->where('rsvp_status', 'pending')->count(),
        ];

        $recentCheckins = Attendance::with('guest.category')
            ->where('invitation_id', $invitation->id)
            ->orderBy('checked_in_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'guest_name' => $attendance->guest->name,
                    'category_name' => $attendance->guest->category?->name ?? '-',
                    'time' => $attendance->checked_in_at->format('H:i'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil!',
            'guest' => [
                'name' => $guest->name,
                'category' => $guest->category?->name,
                'checked_in_at' => $attendance->checked_in_at->format('H:i'),
            ],
            'stats' => $stats,
            'recent_checkins' => $recentCheckins,
        ]);
    }

    public function search(Request $request)
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();

        $guests = Guest::where('invitation_id', $invitation->id)
            ->where('name', 'like', "%{$request->q}%")
            ->with('category', 'attendance')
            ->take(10)
            ->get()
            ->map(function ($guest) {
                return [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'token' => $guest->token,
                    'category' => $guest->category?->name,
                    'is_attended' => $guest->attendance !== null,
                    'checked_in_at' => $guest->attendance?->checked_in_at?->format('H:i'),
                ];
            });

        return response()->json($guests);
    }
}
