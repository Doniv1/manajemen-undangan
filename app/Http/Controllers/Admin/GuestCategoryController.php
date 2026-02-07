<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestCategoryController extends Controller
{
    public function index()
    {
        $invitation = Auth::user()->invitations()->firstOrFail();
        $categories = $invitation->guestCategories()->withCount('guests')->orderBy('order')->get();

        return view('admin.guest-category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.guest-category.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:20',
        ]);

        $invitation = Auth::user()->invitations()->firstOrFail();
        $maxOrder = $invitation->guestCategories()->max('order') ?? 0;

        GuestCategory::create([
            'invitation_id' => $invitation->id,
            'name' => $validated['name'],
            'color' => $validated['color'],
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('admin.guest-category.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(GuestCategory $guestCategory)
    {
        return view('admin.guest-category.edit', compact('guestCategory'));
    }

    public function update(Request $request, GuestCategory $guestCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'color' => 'required|string|max:20',
        ]);

        $guestCategory->update($validated);

        return redirect()->route('admin.guest-category.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(GuestCategory $guestCategory)
    {
        $guestCategory->delete();

        return redirect()->route('admin.guest-category.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
