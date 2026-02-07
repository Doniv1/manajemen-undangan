<x-admin-layout>
    <x-slot name="header">QR Scanner</x-slot>
    <x-slot name="subtitle">Check-in tamu dengan QR Code</x-slot>

    <!-- Initial Data for Alpine -->
    @php
    $initialStats = $stats;
    $initialCheckins = $recentCheckins->map(function($c) {
        return [
            'id' => $c->id,
            'guest_name' => $c->guest->name,
            'category_name' => $c->guest->category->name ?? '-',
            'time' => $c->checked_in_at->format('H:i'),
        ];
    });
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" 
         x-data="scannerApp(@js($initialStats), @js($initialCheckins))">
        
        <!-- Scanner Section -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-3xl font-bold text-gray-900" x-text="stats.total"></p>
                    <p class="text-sm text-gray-500">Total Tamu</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-3xl font-bold text-green-600" x-text="stats.attended"></p>
                    <p class="text-sm text-gray-500">Sudah Hadir</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                    <p class="text-3xl font-bold text-yellow-600" x-text="stats.pending"></p>
                    <p class="text-sm text-gray-500">Belum Hadir</p>
                </div>
            </div>

            <!-- Toast Notification -->
            <div x-show="toast.show" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-4"
                 class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 min-w-[300px] max-w-md"
                 style="display: none;">
                <div :class="{'bg-green-100 border-green-200 text-green-800': toast.success, 'bg-red-100 border-red-200 text-red-800': !toast.success}"
                     class="flex items-center p-4 rounded-lg shadow-lg border">
                    <div class="flex-shrink-0 mr-3">
                        <span class="material-icons-outlined text-2xl" x-text="toast.success ? 'check_circle' : 'error'"></span>
                    </div>
                    <div>
                        <h4 class="font-bold" x-text="toast.title"></h4>
                        <p class="text-sm" x-text="toast.message"></p>
                    </div>
                    <button @click="toast.show = false" class="ml-auto text-gray-500 hover:text-gray-700">
                        <span class="material-icons-outlined">close</span>
                    </button>
                </div>
            </div>

            <!-- QR Scanner & Manual Input Container -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <!-- Scanner UI -->
                <div id="scanner-container" class="space-y-4" x-show="!showResultModal">
                    <div class="aspect-square max-w-md mx-auto bg-gray-100 rounded-xl overflow-hidden relative">
                        <div id="reader" class="w-full h-full"></div>
                        <div id="scan-placeholder" class="absolute inset-0 flex items-center justify-center pointer-events-none" x-show="!isScanning">
                            <div class="text-gray-400 flex flex-col items-center p-4 bg-white/80 rounded-lg shadow-sm">
                                <span class="material-icons-outlined text-6xl mb-2">qr_code_scanner</span>
                                <span class="text-sm font-medium">Kamera Belum Aktif</span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="camera-error" class="hidden p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm text-center"></div>

                    <div class="text-center">
                        <button id="start-scanner" @click="startScanner()" x-show="!isScanning" class="px-6 py-3 bg-rose-600 text-white rounded-lg hover:bg-rose-700 flex items-center gap-2 mx-auto shadow-md transition-transform hover:-translate-y-1">
                            <span class="material-icons-outlined">videocam</span>
                            Mulai Kamera
                        </button>
                    </div>
                </div>

                <!-- Result Modal (For Scan Mode) -->
                <div x-show="showResultModal" class="space-y-6" style="display: none;">
                    <div class="text-center py-8 rounded-xl border" 
                         :class="resultData.success ? 'bg-green-50 border-green-100' : 'bg-red-50 border-red-100'">
                        
                        <div class="w-20 h-20 mx-auto rounded-full flex items-center justify-center mb-4 shadow-lg"
                             :class="resultData.success ? 'bg-green-500' : 'bg-red-500'">
                            <span class="material-icons-outlined text-4xl text-white" x-text="resultData.success ? 'check' : 'close'"></span>
                        </div>
                        
                        <h3 class="text-xl font-bold mb-2" 
                            :class="resultData.success ? 'text-green-800' : 'text-red-800'"
                            x-text="resultData.success ? 'Check-in Berhasil!' : 'Gagal!'"></h3>
                        
                        <p class="mb-4" 
                           :class="resultData.success ? 'text-green-600' : 'text-red-600'"
                           x-text="resultData.message"></p>
                        
                        <template x-if="resultData.guest">
                            <div class="bg-white max-w-xs mx-auto p-4 rounded-lg shadow-sm border border-gray-100">
                                <p class="font-bold text-lg text-gray-800" x-text="resultData.guest.name"></p>
                                <p class="text-sm text-gray-500" x-text="resultData.guest.category"></p>
                                <p class="text-xs text-gray-400 mt-2 font-mono" x-text="'Time: ' + resultData.guest.checked_in_at"></p>
                            </div>
                        </template>
                    </div>

                    <div class="text-center">
                         <button @click="resetScanner()" class="px-6 py-3 bg-gray-800 text-white rounded-lg hover:bg-gray-700 flex items-center gap-2 mx-auto">
                            <span class="material-icons-outlined">refresh</span>
                            Scan Lagi
                        </button>
                    </div>
                </div>

                <!-- Manual Search Area -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h4 class="font-medium text-gray-900 mb-3 flex items-center gap-2">
                        <span class="material-icons-outlined text-gray-400">search</span>
                        Check-in Manual
                    </h4>
                    
                    <div class="relative">
                        <input type="text" 
                               x-model="search"
                               @input.debounce.300ms="searchGuest()"
                               placeholder="Cari nama tamu..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent pl-10"
                               @keydown.escape="searchResults = []">
                         <span class="material-icons-outlined absolute left-3 top-2.5 text-gray-400 pointer-events-none">person_search</span>
                        
                        <!-- Search Results Dropdown -->
                        <div x-show="searchResults.length > 0 || (hasSearched && search.length >= 2 && !loading)" 
                             @click.outside="searchResults = []; hasSearched = false"
                             class="absolute z-10 w-full mt-2 bg-white rounded-lg shadow-lg border border-gray-200 max-h-60 overflow-y-auto"
                             style="display: none;">
                            
                            <template x-for="guest in searchResults" :key="guest.id">
                                <div class="p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0"
                                     @click="checkinGuest(guest.token, 'manual')">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 text-xs font-bold" x-text="getInitials(guest.name)"></div>
                                            <div>
                                                <p class="font-medium text-gray-900 text-sm" x-text="guest.name"></p>
                                                <p class="text-xs text-gray-500" x-text="guest.category || 'Umum'"></p>
                                            </div>
                                        </div>
                                        <div>
                                            <template x-if="guest.is_attended">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                    Hadir <span class="material-icons-outlined text-[10px] ml-1">check</span>
                                                </span>
                                            </template>
                                            <template x-if="!guest.is_attended">
                                                <button class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 hover:border-rose-300 transition-colors">
                                                    Check-in
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            
                            <!-- No Results Message -->
                            <div x-show="searchResults.length === 0 && hasSearched && !loading" class="p-4 text-center text-gray-500">
                                <p class="text-sm">Tamu tidak ditemukan</p>
                            </div>
                        </div>
                        
                        <p x-show="loading" class="text-xs text-gray-400 mt-2 ml-1 animate-pulse">Mencari...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Check-ins -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit sticky top-6">
            <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span class="material-icons-outlined text-green-600">history</span>
                Check-in Terbaru
            </h3>
            
            <div class="space-y-3">
                <template x-for="checkin in recentCheckins" :key="checkin.id">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100 animate-fade-in-up transition-all duration-300">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="material-icons-outlined text-green-600 text-lg">check</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 truncate" x-text="checkin.guest_name"></p>
                            <p class="text-xs text-gray-500">
                                <span x-text="checkin.time"></span> • <span x-text="checkin.category_name"></span>
                            </p>
                        </div>
                    </div>
                </template>
                
                <template x-if="recentCheckins.length === 0">
                    <p class="text-center text-gray-500 py-4 italic text-sm">Belum ada tamu check-in hari ini</p>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function scannerApp(initialStats, initialCheckins) {
            return {
                isScanning: false,
                html5QrCode: null,
                search: '',
                searchResults: [],
                hasSearched: false,
                loading: false,
                showResultModal: false,
                resultData: {},
                stats: initialStats,
                recentCheckins: initialCheckins,
                toast: {
                    show: false,
                    success: true,
                    title: '',
                    message: ''
                },

                getInitials(name) {
                    return name ? name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() : '?';
                },

                async startScanner() {
                    if (this.isScanning) return;
                    
                    const errorDiv = document.getElementById('camera-error');
                    errorDiv.classList.add('hidden');
                    
                    try {
                        if (!this.html5QrCode) {
                            this.html5QrCode = new Html5Qrcode("reader");
                        }

                        await this.html5QrCode.start(
                            { facingMode: "environment" },
                            { 
                                fps: 20, 
                                qrbox: (viewfinderWidth, viewfinderHeight) => {
                                    return { 
                                        width: Math.floor(viewfinderWidth * 0.9), 
                                        height: Math.floor(viewfinderHeight * 0.9) 
                                    };
                                },
                                aspectRatio: 1.0
                            },
                            (decodedText) => {
                                if (this.isScanning) {
                                    this.onScanSuccess(decodedText);
                                }
                            },
                            (errorMessage) => {}
                        );

                        this.isScanning = true;
                        this.showResultModal = false;
                        
                    } catch (err) {
                        console.error("Camera error:", err);
                        errorDiv.innerHTML = `<strong>Gagal akses kamera:</strong><br>${err}<br>Pastikan izin kamera aktif.`;
                        errorDiv.classList.remove('hidden');
                    }
                },

                async onScanSuccess(decodedText) {
                    if (!this.isScanning) return;
                    this.isScanning = false;
                    
                    try { await this.html5QrCode.stop(); } catch (e) {}

                    let token = decodedText;
                    try {
                        const data = JSON.parse(decodedText);
                        if (data.token) token = data.token;
                    } catch (e) {}
                    
                    this.checkinGuest(token, 'scan');
                },

                async checkinGuest(token, source = 'scan') {
                    // source: 'scan' | 'manual'
                    
                    try {
                        const response = await fetch('{{ route("admin.scanner.checkin") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ 
                                token: token,
                                method: source === 'manual' ? 'manual' : 'qr_scan'
                            })
                        });

                        const result = await response.json();
                        
                        if (response.ok) {
                            // Update Stats & Recent List Real-time
                            if (result.stats) this.stats = result.stats;
                            if (result.recent_checkins) this.recentCheckins = result.recent_checkins;
                            
                            // Clear search if manual
                            if (source === 'manual') {
                                this.search = '';
                                this.searchResults = [];
                            }
                        }

                        if (source === 'scan') {
                            // Show Modal
                            this.resultData = {
                                success: response.ok,
                                message: response.ok ? result.message : (result.message || 'Gagal check-in'),
                                guest: result.guest
                            };
                            this.showResultModal = true;
                        } else {
                            // Manual: Show Toast
                            this.showToast(response.ok, response.ok ? 'Berhasil' : 'Gagal', result.message || 'Gagal');
                        }

                    } catch (error) {
                        console.error("API Error:", error);
                        if (source === 'scan') {
                            this.resultData = { success: false, message: 'Koneksi error' };
                            this.showResultModal = true;
                        } else {
                            this.showToast(false, 'Error', 'Gagal menghubungi server');
                        }
                    }
                },

                showToast(success, title, message) {
                    this.toast.success = success;
                    this.toast.title = title;
                    this.toast.message = message;
                    this.toast.show = true;
                    setTimeout(() => { this.toast.show = false }, 3000);
                },

                resetScanner() {
                    this.showResultModal = false;
                },

                searchGuest() {
                    this.hasSearched = false; // Reset status search
                    
                    if (this.search.length < 2) {
                        this.searchResults = [];
                        return;
                    }

                    this.loading = true;
                    fetch(`{{ route("admin.scanner.search") }}?q=${this.search}`)
                        .then(r => r.json())
                        .then(data => {
                            this.searchResults = data;
                            this.loading = false;
                            this.hasSearched = true; // Tandai search selesai
                        })
                        .catch(e => {
                            console.error(e);
                            this.loading = false;
                            this.hasSearched = true;
                        });
                }
            }
        }
    </script>
    @endpush
</x-admin-layout>
