<x-admin-layout>
    <x-slot name="header">Laporan Kehadiran</x-slot>
    <x-slot name="subtitle">Statistik dan data kehadiran tamu</x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_guests'] }}</p>
            <p class="text-sm text-gray-500">Total Tamu</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $stats['attended'] }}</p>
            <p class="text-sm text-gray-500">Hadir</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['confirmed'] }}</p>
            <p class="text-sm text-gray-500">Konfirmasi</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <p class="text-2xl font-bold text-red-600">{{ $stats['declined'] }}</p>
            <p class="text-sm text-gray-500">Tidak Hadir</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
            <p class="text-sm text-gray-500">Pending</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- By Category -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Per Kategori</h3>
            <div class="space-y-3">
                @foreach($byCategory as $category)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $category->color }}"></div>
                        <span class="text-gray-700">{{ $category->name }}</span>
                    </div>
                    <span class="text-sm text-gray-500">{{ $category->attended_count }} / {{ $category->guests_count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Timeline Chart (Simple) -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Timeline Check-in</h3>
            <div class="flex items-end gap-2 h-40">
                @for($i = 0; $i <= 23; $i++)
                @php
                    $count = $timeline[$i] ?? 0;
                    $maxCount = $timeline->max() ?: 1;
                    $height = ($count / $maxCount) * 100;
                    $displayHour = str_pad($i, 2, '0', STR_PAD_LEFT);
                @endphp
                <div class="flex-1 h-full flex flex-col justify-end items-center gap-1">
                    <div class="w-full bg-rose-200 rounded-t relative group" style="height: {{ max($height, 5) }}%">
                        <div class="w-full h-full bg-rose-500 rounded-t opacity-90 group-hover:opacity-100 transition-opacity"></div>
                        <!-- Tooltip -->
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-1 hidden group-hover:block bg-gray-800 text-white text-xs rounded py-1 px-2 whitespace-nowrap z-10">
                            {{ $count }} Tamu
                        </div>
                    </div>
                    @if($i % 2 == 0) <!-- Show label every 2 hours to save space -->
                    <span class="text-[10px] sm:text-xs text-gray-500">{{ $displayHour }}:00</span>
                    @endif
                </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Export Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-center">
            <h3 class="font-semibold text-gray-900">Export Data</h3>
            <div class="flex gap-2">
                <a href="{{ route('admin.report.export', ['type' => 'all']) }}" 
                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 flex items-center gap-2">
                    <span class="material-icons-outlined text-lg">download</span>
                    Semua Tamu
                </a>
                <a href="{{ route('admin.report.export', ['type' => 'attended']) }}" 
                   class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 flex items-center gap-2">
                    <span class="material-icons-outlined text-lg">download</span>
                    Yang Hadir
                </a>
                <a href="{{ route('admin.report.export', ['type' => 'not_attended']) }}" 
                   class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 flex items-center gap-2">
                    <span class="material-icons-outlined text-lg">download</span>
                    Belum Hadir
                </a>
            </div>
        </div>
    </div>

    <!-- Attendees Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="font-semibold text-gray-900">Daftar Kehadiran</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Check-in</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($attendees as $index => $attendance)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $attendees->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900">{{ $attendance->guest->name }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($attendance->guest->category)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium"
                                  style="background-color: {{ $attendance->guest->category->color }}20; color: {{ $attendance->guest->category->color }}">
                                {{ $attendance->guest->category->name }}
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $attendance->checked_in_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                {{ $attendance->check_in_method === 'qr_scan' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $attendance->check_in_method === 'qr_scan' ? 'QR Scan' : 'Manual' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            Belum ada data kehadiran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendees->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $attendees->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
