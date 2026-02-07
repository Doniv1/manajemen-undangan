<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\Request;

class InvitationViewController extends Controller
{
    public function show(string $slug)
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $invitation->load(['galleries', 'gifts', 'wishes' => function ($query) {
            $query->where('is_displayed', true)->orderBy('created_at', 'desc')->take(20);
        }]);

        return view('invitation.show', compact('invitation'));
    }

    public function showGuest(string $slug, string $guestSlug)
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $guest = Guest::where('invitation_id', $invitation->id)
            ->where('slug', $guestSlug)
            ->firstOrFail();

        $invitation->load(['galleries', 'gifts', 'wishes' => function ($query) {
            $query->where('is_displayed', true)->orderBy('created_at', 'desc')->take(20);
        }]);

        return view('invitation.show', compact('invitation', 'guest'));
    }

    public function submitWish(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'guest_id' => 'nullable|exists:guests,id',
        ]);

        Wish::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $validated['guest_id'] ?? null,
            'name' => $validated['name'],
            'message' => $validated['message'],
            'is_approved' => true,
            'is_displayed' => true,
        ]);

        return back()->with('success', 'Ucapan berhasil dikirim!');
    }

    public function submitRsvp(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'rsvp_status' => 'required|in:hadir,tidak_hadir',
            'confirmed_guests' => 'nullable|integer|min:1|max:10',
        ]);

        $guest = Guest::findOrFail($validated['guest_id']);
        $guest->update([
            'rsvp_status' => $validated['rsvp_status'],
            'confirmed_guests' => $validated['confirmed_guests'] ?? 1,
            'rsvp_at' => now(),
        ]);

        return back()->with('success', 'RSVP berhasil disimpan!');
    }
}
