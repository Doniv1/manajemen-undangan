<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishController extends Controller
{
    public function index(Request $request)
    {
        $invitation = Auth::user()->invitations()->firstOrFail();
        
        $query = $invitation->wishes()->with('guest');

        // Filter
        if ($request->filter === 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->filter === 'hidden') {
            $query->where('is_displayed', false);
        }

        $wishes = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.wish.index', compact('wishes'));
    }

    public function toggle(Wish $wish)
    {
        $wish->update([
            'is_displayed' => !$wish->is_displayed,
        ]);

        $status = $wish->is_displayed ? 'ditampilkan' : 'disembunyikan';
        return back()->with('success', "Ucapan berhasil {$status}!");
    }

    public function destroy(Wish $wish)
    {
        $wish->delete();
        return back()->with('success', 'Ucapan berhasil dihapus!');
    }
}
