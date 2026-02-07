<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>
    <x-slot name="subtitle">Selamat datang, {{ Auth::user()->name }}!</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Tamu -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Tamu</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_guests'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <span class="material-icons-outlined text-blue-600">people</span>
                </div>
            </div>
        </div>

        <!-- Sudah Hadir -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Sudah Hadir</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['attended_guests'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <span class="material-icons-outlined text-green-600">check_circle</span>
                </div>
            </div>
            <div class="mt-3">
                <div class="flex items-center gap-2">
                    <div class="flex-1 bg-gray-100 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['attendance_percentage'] }}%"></div>
                    </div>
                    <span class="text-sm font-medium text-gray-600">{{ $stats['attendance_percentage'] }}%</span>
                </div>
            </div>
        </div>

        <!-- Konfirmasi Hadir -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Konfirmasi Hadir</p>
                    <p class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['confirmed_guests'] }}</p>
                </div>
                <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center">
                    <span class="material-icons-outlined text-rose-600">event_available</span>
                </div>
            </div>
        </div>

        <!-- Total Ucapan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Ucapan</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1">{{ $stats['total_wishes'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <span class="material-icons-outlined text-purple-600">chat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Countdown + Quick Actions -->
        <div class="space-y-6">
            <!-- Countdown Card -->
            @if($daysUntilWedding !== null)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center gap-3 mb-6">
                    <span class="material-icons-outlined text-rose-600">celebration</span>
                    <h3 class="font-semibold text-gray-900">{{ !empty($invitation->countdown_title) ? $invitation->countdown_title : 'Menuju Bahagia' }}</h3>
                </div>

                <div x-data="{
                    endTime: new Date('{{ $invitation->countdown_date ? $invitation->countdown_date->format('Y-m-d\TH:i:s') : ($invitation->akad_date ? $invitation->akad_date->format('Y-m-d') . 'T' . ($invitation->akad_time_start ?? '08:00:00') : now()->addDays(1)->format('Y-m-d\TH:i:s')) }}').getTime(),
                    days: '00',
                    hours: '00',
                    minutes: '00',
                    seconds: '00',
                    init() {
                        this.calculate();
                        setInterval(() => {
                            this.calculate();
                        }, 1000);
                    },
                    calculate() {
                        const now = new Date().getTime();
                        const distance = this.endTime - now;
                        
                        if (distance < 0) {
                            this.days = '00';
                            this.hours = '00';
                            this.minutes = '00';
                            this.seconds = '00';
                        } else {
                            this.days = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
                            this.hours = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                            this.minutes = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                            this.seconds = String(Math.floor((distance % (1000 * 60)) / 1000)).padStart(2, '0');
                        }
                    }
                }" 
                     class="flex justify-between text-center">
                    <div>
                        <div class="text-3xl font-bold text-gray-900" x-text="days">00</div>
                        <div class="text-xs text-rose-500 uppercase font-medium mt-1">Hari</div>
                    </div>
                    <div class="text-2xl text-gray-300 font-light">:</div>
                    <div>
                        <div class="text-3xl font-bold text-gray-900" x-text="hours">00</div>
                        <div class="text-xs text-rose-500 uppercase font-medium mt-1">Jam</div>
                    </div>
                    <div class="text-2xl text-gray-300 font-light">:</div>
                    <div>
                        <div class="text-3xl font-bold text-gray-900" x-text="minutes">00</div>
                        <div class="text-xs text-rose-500 uppercase font-medium mt-1">Menit</div>
                    </div>
                    <div class="text-2xl text-gray-300 font-light">:</div>
                    <div>
                        <div class="text-3xl font-bold text-gray-900" x-text="seconds">00</div>
                        <div class="text-xs text-rose-500 uppercase font-medium mt-1">Detik</div>
                    </div>
                </div>

                @if($invitation->countdown_date || $invitation->akad_date)
                <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($invitation->countdown_date ?? $invitation->akad_date)->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::parse($invitation->countdown_date ?? $invitation->akad_time_start)->format('H:i') }} WIB
                    </p>
                </div>
                @endif
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.guest.create') }}" 
                       class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                            <span class="material-icons-outlined text-blue-600">person_add</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Tambah Tamu</p>
                            <p class="text-sm text-gray-500">Undang tamu baru</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.scanner') }}" 
                       class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                            <span class="material-icons-outlined text-green-600">qr_code_scanner</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Scan QR</p>
                            <p class="text-sm text-gray-500">Check-in tamu</p>
                        </div>
                    </a>
                    <a href="{{ route('invitation.show', $invitation->slug) }}" 
                       target="_blank"
                       class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 bg-rose-50 rounded-lg flex items-center justify-center">
                            <span class="material-icons-outlined text-rose-600">visibility</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Preview Undangan</p>
                            <p class="text-sm text-gray-500">Lihat undangan</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Middle Column: Recent Check-ins -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">Tamu Baru Check-in</h3>
                <a href="{{ route('admin.report') }}" class="text-sm text-rose-600 hover:underline">Lihat Semua</a>
            </div>
            
            @if($recentCheckins->count() > 0)
            <div class="space-y-3">
                @foreach($recentCheckins as $checkin)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="material-icons-outlined text-green-600 text-lg">check</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 truncate">{{ $checkin->guest->name }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $checkin->guest->category?->name ?? 'Umum' }} • 
                            {{ $checkin->checked_in_at->format('H:i') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <span class="material-icons-outlined text-4xl text-gray-300">how_to_reg</span>
                <p class="text-gray-500 mt-2">Belum ada tamu yang check-in</p>
            </div>
            @endif
        </div>

        <!-- Right Column: Recent Wishes -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900">Ucapan Terbaru</h3>
                <a href="{{ route('admin.wish.index') }}" class="text-sm text-rose-600 hover:underline">Lihat Semua</a>
            </div>
            
            @if($recentWishes->count() > 0)
            <div class="space-y-3">
                @foreach($recentWishes as $wish)
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="font-medium text-gray-900">{{ $wish->name }}</p>
                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $wish->message }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ $wish->created_at->diffForHumans() }}</p>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <span class="material-icons-outlined text-4xl text-gray-300">chat_bubble_outline</span>
                <p class="text-gray-500 mt-2">Belum ada ucapan</p>
            </div>
            @endif
        </div>
    </div>
</x-admin-layout>

@push('scripts')
@endpush
