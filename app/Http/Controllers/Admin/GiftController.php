<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GiftController extends Controller
{
    public function index()
    {
        $invitation = Auth::user()->invitations()->firstOrFail();
        $gifts = $invitation->gifts()->orderBy('order')->get();

        return view('admin.gift.index', compact('gifts'));
    }

    public function create()
    {
        return view('admin.gift.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:bank,ewallet,address',
            'bank_name' => 'required_unless:type,address|nullable|string|max:100',
            'account_number' => 'required_unless:type,address|nullable|string|max:50',
            'account_name' => 'required_unless:type,address|nullable|string|max:100',
            'address' => 'required_if:type,address|nullable|string',
        ]);

        $invitation = Auth::user()->invitations()->firstOrFail();
        $maxOrder = $invitation->gifts()->max('order') ?? 0;

        $validated['invitation_id'] = $invitation->id;
        $validated['order'] = $maxOrder + 1;

        Gift::create($validated);

        return redirect()->route('admin.gift.index')
            ->with('success', 'Hadiah berhasil ditambahkan!');
    }

    public function edit(Gift $gift)
    {
        return view('admin.gift.edit', compact('gift'));
    }

    public function update(Request $request, Gift $gift)
    {
        $validated = $request->validate([
            'type' => 'required|in:bank,ewallet,address',
            'bank_name' => 'required_unless:type,address|nullable|string|max:100',
            'account_number' => 'required_unless:type,address|nullable|string|max:50',
            'account_name' => 'required_unless:type,address|nullable|string|max:100',
            'address' => 'required_if:type,address|nullable|string',
        ]);

        $gift->update($validated);

        return redirect()->route('admin.gift.index')
            ->with('success', 'Hadiah berhasil diperbarui!');
    }

    public function destroy(Gift $gift)
    {
        $gift->delete();

        return redirect()->route('admin.gift.index')
            ->with('success', 'Hadiah berhasil dihapus!');
    }
}
