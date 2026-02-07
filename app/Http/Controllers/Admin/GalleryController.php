<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $invitation = Auth::user()->invitations()->firstOrFail();
        $galleries = $invitation->galleries()->orderBy('order')->get();

        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'captions' => 'nullable|array',
            'category' => 'nullable|string|max:100',
        ]);

        $invitation = Auth::user()->invitations()->firstOrFail();
        $maxOrder = $invitation->galleries()->max('order') ?? 0;

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('gallery', 'public');
            
            Gallery::create([
                'invitation_id' => $invitation->id,
                'image_path' => $path,
                'caption' => $request->captions[$index] ?? null,
                'category' => $request->category,
                'order' => ++$maxOrder,
            ]);
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil ditambahkan!');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'caption' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
        ]);

        $gallery->update($request->only(['caption', 'category']));

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil dihapus!');
    }
}
