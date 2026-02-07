<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\GuestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();
        
        $query = $invitation->guests()->with('category');

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // Filter by category
        if ($request->category) {
            $query->where('guest_category_id', $request->category);
        }

        // Filter by status
        if ($request->status) {
            $query->where('rsvp_status', $request->status);
        }

        $guests = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = $invitation->guestCategories()->get();

        return view('admin.guest.index', compact('guests', 'categories'));
    }

    public function create()
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();
        $categories = $invitation->guestCategories()->get();

        return view('admin.guest.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'guest_category_id' => 'nullable|exists:guest_categories,id',
            'max_guests' => 'nullable|integer|min:1|max:10',
        ]);

        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'guest_category_id' => $validated['guest_category_id'] ?? null,
            'max_guests' => $validated['max_guests'] ?? 2,
        ]);

        return redirect()->route('admin.guest.index')
            ->with('success', "Tamu {$guest->name} berhasil ditambahkan!");
    }

    public function show(Guest $guest)
    {
        $guest->load('category', 'attendance', 'wishes');
        return view('admin.guest.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();
        $categories = $invitation->guestCategories()->get();

        return view('admin.guest.edit', compact('guest', 'categories'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'guest_category_id' => 'nullable|exists:guest_categories,id',
            'max_guests' => 'nullable|integer|min:1|max:10',
            'rsvp_status' => 'nullable|in:pending,hadir,tidak_hadir',
        ]);

        $guest->update($validated);

        return redirect()->route('admin.guest.index')
            ->with('success', "Tamu {$guest->name} berhasil diperbarui!");
    }

    public function destroy(Guest $guest)
    {
        $name = $guest->name;
        $guest->delete();

        return redirect()->route('admin.guest.index')
            ->with('success', "Tamu {$name} berhasil dihapus!");
    }

    public function printQr(Guest $guest)
    {
        $guest->load('category', 'invitation');
        $invitation = $guest->invitation;
        
        // Wrap in collection for uniform handling in view
        $guests = collect([$guest]);

        return view('admin.guest.print-qr', compact('guests', 'invitation'));
    }

    public function printBulk(Request $request)
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();
        
        if ($request->has('print_all')) {
            $guests = $invitation->guests()->with('category')->get();
        } else {
            $request->validate([
                'selected_guests' => 'required|array',
                'selected_guests.*' => 'exists:guests,id',
            ]);
            
            $guests = $invitation->guests()
                ->whereIn('id', $request->selected_guests)
                ->with('category')
                ->get();
        }

        return view('admin.guest.print-qr', compact('guests', 'invitation'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls|max:5120',
        ]);

        // TODO: Implement CSV/Excel import logic
        
        return redirect()->route('admin.guest.index')
            ->with('success', 'Import tamu berhasil!');
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'guest_ids' => 'required|array',
            'guest_ids.*' => 'exists:guests,id',
            'message' => 'required|string',
        ]);

        // TODO: Implement WhatsApp broadcast logic

        return redirect()->route('admin.guest.index')
            ->with('success', 'Broadcast berhasil dikirim!');
    }
}
