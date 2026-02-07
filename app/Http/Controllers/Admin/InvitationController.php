<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvitationController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\Invitation|null $invitation */
        $invitation = Auth::user()->invitations()->first();

        if (!$invitation) {
            $invitation = Invitation::create([
                'user_id' => Auth::id(),
                'groom_name' => '',
                'bride_name' => '',
                'status' => 'draft',
            ]);
        }

        return view('admin.invitation.edit', compact('invitation'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();

        $validated = $request->validate([
            // Mempelai Pria
            'groom_name' => 'required|string|max:255',
            'groom_father' => 'nullable|string|max:255',
            'groom_mother' => 'nullable|string|max:255',
            'groom_instagram' => 'nullable|string|max:255',
            'groom_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            
            // Mempelai Wanita
            'bride_name' => 'required|string|max:255',
            'bride_father' => 'nullable|string|max:255',
            'bride_mother' => 'nullable|string|max:255',
            'bride_instagram' => 'nullable|string|max:255',
            'bride_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            
            // Akad
            'akad_date' => 'nullable|date',
            'akad_time_start' => 'nullable|string',
            'akad_time_end' => 'nullable|string',
            'akad_location_name' => 'nullable|string|max:255',
            'akad_location_address' => 'nullable|string',
            'akad_location_maps_url' => 'nullable|url',
            'akad_location_maps_embed' => 'nullable|string',
            'akad_timezone' => 'nullable|string|in:WIB,WITA,WIT',
            
            // Resepsi
            'resepsi_date' => 'nullable|date',
            'resepsi_time_start' => 'nullable|string',
            'resepsi_time_end' => 'nullable|string',
            'resepsi_location_name' => 'nullable|string|max:255',
            'resepsi_location_address' => 'nullable|string',
            'resepsi_location_maps_url' => 'nullable|url',
            'resepsi_location_maps_embed' => 'nullable|string',
            'resepsi_timezone' => 'nullable|string|in:WIB,WITA,WIT',
            
            // Countdown
            'countdown_date' => 'nullable|string',
            'countdown_title' => 'nullable|string|max:255',

            // Musik & Quote
            'music_url' => 'nullable|file|mimes:mp3,wav|max:10240',
            'music_autoplay' => 'boolean',
            'quote_text' => 'nullable|string',
            'quote_source' => 'nullable|string|max:255',
            
            // Theme
            'theme_color' => 'nullable|string|max:20',
            'font_family' => 'nullable|string|max:100',
            
            // Status
            'status' => 'nullable|in:draft,published',
        ]);

        // Handle photo uploads
        if ($request->hasFile('groom_photo')) {
            if ($invitation->groom_photo) {
                Storage::disk('public')->delete($invitation->groom_photo);
            }
            $validated['groom_photo'] = $request->file('groom_photo')->store('photos', 'public');
        }

        if ($request->hasFile('bride_photo')) {
            if ($invitation->bride_photo) {
                Storage::disk('public')->delete($invitation->bride_photo);
            }
            $validated['bride_photo'] = $request->file('bride_photo')->store('photos', 'public');
        }

        // Handle music upload
        if ($request->hasFile('music_url')) {
            if ($invitation->music_url) {
                Storage::disk('public')->delete($invitation->music_url);
            }
            $validated['music_url'] = $request->file('music_url')->store('music', 'public');
        }

        // Handle checkbox
        $validated['music_autoplay'] = $request->boolean('music_autoplay');

        // Explicitly handle countdown_date to ensure persistence
        if ($request->filled('countdown_date')) {
            $invitation->countdown_date = \Carbon\Carbon::parse($request->countdown_date);
            unset($validated['countdown_date']); // Remove from validated to avoid double assignment if any
        } else {
            $invitation->countdown_date = null;
        }

        $invitation->fill($validated);
        
        // Debug: Check what's about to be saved
        // dd($invitation->getDirty());

        $invitation->save();

        return back()->with('success', 'Undangan berhasil disimpan!');
    }
}
