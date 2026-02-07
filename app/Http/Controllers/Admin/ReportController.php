<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        /** @var \App\Models\Invitation $invitation */
        $invitation = Auth::user()->invitations()->firstOrFail();

        $stats = $this->getStats($invitation);
        
        // By category
        $byCategory = $invitation->guestCategories()
            ->withCount([
                'guests',
                'guests as attended_count' => function ($query) {
                    $query->whereHas('attendance');
                }
            ])
            ->get();

        $timeline = $this->getTimeline($invitation);

        // All attendees
        $attendees = Attendance::with('guest.category')
            ->where('invitation_id', $invitation->id)
            ->orderBy('checked_in_at', 'desc')
            ->paginate(50);

        return view('admin.report.index', compact('stats', 'byCategory', 'timeline', 'attendees'));
    }

    private function getStats($invitation): array
    {
        return [
            'total_guests' => $invitation->guests()->count(),
            'attended' => $invitation->attendances()->count(),
            'confirmed' => $invitation->guests()->where('rsvp_status', 'hadir')->count(),
            'declined' => $invitation->guests()->where('rsvp_status', 'tidak_hadir')->count(),
            'pending' => $invitation->guests()->where('rsvp_status', 'pending')->count(),
        ];
    }

    private function getTimeline($invitation): \Illuminate\Support\Collection
    {
        // Attendance timeline (by hour)
        $timeline = Attendance::where('invitation_id', $invitation->id)
            ->whereNotNull('checked_in_at')
            ->get()
            ->groupBy(function($date) {
                return (int) $date->checked_in_at->format('H');
            })
            ->map(function ($row) {
                return $row->count();
            });

        // Convert to simple array format [0 => count, 1 => count, ...]
        $timelineData = [];
        foreach(range(0, 23) as $hour) {
             $timelineData[$hour] = $timeline->get($hour, 0);
        }
        
        return collect($timelineData);
    }

    public function export(Request $request)
    {
        $invitation = Auth::user()->invitations()->firstOrFail();

        $type = $request->get('type', 'all'); // all, attended, not_attended

        $query = Guest::with('category', 'attendance')
            ->where('invitation_id', $invitation->id);

        if ($type === 'attended') {
            $query->whereHas('attendance');
        } elseif ($type === 'not_attended') {
            $query->whereDoesntHave('attendance');
        }

        $guests = $query->orderBy('name')->get();

        // Generate CSV
        $filename = 'laporan-tamu-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($guests) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, ['Nama', 'Telepon', 'Email', 'Kategori', 'Status RSVP', 'Waktu Check-in']);
            
            // Data
            foreach ($guests as $guest) {
                fputcsv($file, [
                    $guest->name,
                    $guest->phone,
                    $guest->email,
                    $guest->category?->name ?? '-',
                    $guest->rsvp_status,
                    $guest->attendance?->checked_in_at?->format('d/m/Y H:i') ?? '-',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
