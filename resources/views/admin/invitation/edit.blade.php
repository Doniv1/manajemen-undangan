<x-admin-layout>
    <x-slot name="header">Konten Undangan</x-slot>
    <x-slot name="subtitle">Kelola informasi pasangan, acara, dan pengaturan undangan</x-slot>

    <form action="{{ route('admin.invitation.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Tab Navigation -->
        <div x-data="{ activeTab: 'pasangan' }" class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px overflow-x-auto">
                        <button type="button" @click="activeTab = 'pasangan'" 
                                :class="activeTab === 'pasangan' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                            <span class="flex items-center gap-2">
                                <span class="material-icons-outlined text-lg">favorite</span>
                                Pasangan
                            </span>
                        </button>
                        <button type="button" @click="activeTab = 'akad'" 
                                :class="activeTab === 'akad' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                            <span class="flex items-center gap-2">
                                <span class="material-icons-outlined text-lg">event</span>
                                Akad Nikah
                            </span>
                        </button>
                        <button type="button" @click="activeTab = 'resepsi'" 
                                :class="activeTab === 'resepsi' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                            <span class="flex items-center gap-2">
                                <span class="material-icons-outlined text-lg">celebration</span>
                                Resepsi
                            </span>
                        </button>
                        <button type="button" @click="activeTab = 'countdown'" 
                                :class="activeTab === 'countdown' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                            <span class="flex items-center gap-2">
                                <span class="material-icons-outlined text-lg">timer</span>
                                Countdown
                            </span>
                        </button>
                        <button type="button" @click="activeTab = 'lainnya'" 
                                :class="activeTab === 'lainnya' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                            <span class="flex items-center gap-2">
                                <span class="material-icons-outlined text-lg">settings</span>
                                Lainnya
                            </span>
                        </button>
                    </nav>
                </div>

                <!-- Tab: Pasangan -->
                <div x-show="activeTab === 'pasangan'" class="p-6 space-y-8">
                    <!-- Mempelai Pria -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="material-icons-outlined text-blue-600 text-sm">man</span>
                            </span>
                            Mempelai Pria
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input type="text" name="groom_name" value="{{ old('groom_name', $invitation->groom_name) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                                <input type="text" name="groom_instagram" value="{{ old('groom_instagram', $invitation->groom_instagram) }}" 
                                       placeholder="@username"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                                <input type="text" name="groom_father" value="{{ old('groom_father', $invitation->groom_father) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                                <input type="text" name="groom_mother" value="{{ old('groom_mother', $invitation->groom_mother) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                                <input type="file" name="groom_photo" accept="image/*"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                @if($invitation->groom_photo)
                                <p class="mt-1 text-sm text-gray-500">Foto saat ini: {{ basename($invitation->groom_photo) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Mempelai Wanita -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                                <span class="material-icons-outlined text-pink-600 text-sm">woman</span>
                            </span>
                            Mempelai Wanita
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input type="text" name="bride_name" value="{{ old('bride_name', $invitation->bride_name) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                                <input type="text" name="bride_instagram" value="{{ old('bride_instagram', $invitation->bride_instagram) }}" 
                                       placeholder="@username"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                                <input type="text" name="bride_father" value="{{ old('bride_father', $invitation->bride_father) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                                <input type="text" name="bride_mother" value="{{ old('bride_mother', $invitation->bride_mother) }}" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto</label>
                                <input type="file" name="bride_photo" accept="image/*"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                @if($invitation->bride_photo)
                                <p class="mt-1 text-sm text-gray-500">Foto saat ini: {{ basename($invitation->bride_photo) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Akad -->
                <div x-show="activeTab === 'akad'" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" name="akad_date" value="{{ old('akad_date', $invitation->akad_date?->format('Y-m-d')) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                            <input type="time" name="akad_time_start" value="{{ old('akad_time_start', $invitation->akad_time_start) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
                            <input type="time" name="akad_time_end" value="{{ old('akad_time_end', $invitation->akad_time_end) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zona Waktu</label>
                            <select name="akad_timezone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                <option value="WIB" {{ old('akad_timezone', $invitation->akad_timezone) == 'WIB' ? 'selected' : '' }}>WIB</option>
                                <option value="WITA" {{ old('akad_timezone', $invitation->akad_timezone) == 'WITA' ? 'selected' : '' }}>WITA</option>
                                <option value="WIT" {{ old('akad_timezone', $invitation->akad_timezone) == 'WIT' ? 'selected' : '' }}>WIT</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                        <input type="text" name="akad_location_name" value="{{ old('akad_location_name', $invitation->akad_location_name) }}" 
                               placeholder="Masjid Agung..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="akad_location_address" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">{{ old('akad_location_address', $invitation->akad_location_address) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link Google Maps</label>
                        <input type="url" name="akad_location_maps_url" value="{{ old('akad_location_maps_url', $invitation->akad_location_maps_url) }}" 
                               placeholder="https://maps.google.com/..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Tab: Resepsi -->
                <div x-show="activeTab === 'resepsi'" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" name="resepsi_date" value="{{ old('resepsi_date', $invitation->resepsi_date?->format('Y-m-d')) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                            <input type="time" name="resepsi_time_start" value="{{ old('resepsi_time_start', $invitation->resepsi_time_start) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
                            <input type="time" name="resepsi_time_end" value="{{ old('resepsi_time_end', $invitation->resepsi_time_end) }}" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zona Waktu</label>
                            <select name="resepsi_timezone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                <option value="WIB" {{ old('resepsi_timezone', $invitation->resepsi_timezone) == 'WIB' ? 'selected' : '' }}>WIB</option>
                                <option value="WITA" {{ old('resepsi_timezone', $invitation->resepsi_timezone) == 'WITA' ? 'selected' : '' }}>WITA</option>
                                <option value="WIT" {{ old('resepsi_timezone', $invitation->resepsi_timezone) == 'WIT' ? 'selected' : '' }}>WIT</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                        <input type="text" name="resepsi_location_name" value="{{ old('resepsi_location_name', $invitation->resepsi_location_name) }}" 
                               placeholder="Grand Ballroom..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="resepsi_location_address" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">{{ old('resepsi_location_address', $invitation->resepsi_location_address) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link Google Maps</label>
                        <input type="url" name="resepsi_location_maps_url" value="{{ old('resepsi_location_maps_url', $invitation->resepsi_location_maps_url) }}" 
                               placeholder="https://maps.google.com/..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Tab: Countdown -->
                <div x-show="activeTab === 'countdown'" class="p-6 space-y-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start gap-3">
                            <span class="material-icons-outlined text-blue-600">info</span>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold">Tentang Countdown</p>
                                <p class="mt-1">Secara default, countdown akan mengarah ke tanggal Akad Nikah. Anda bisa mengatur tanggal spesifik di sini jika ingin menggunakan waktu yang berbeda (misalnya: Resepsi, atau waktu acara khusus).</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal & Waktu Target</label>
                            <input type="datetime-local" name="countdown_date" value="{{ old('countdown_date', $invitation->countdown_date?->format('Y-m-d\TH:i')) }}" 
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent {{ $errors->has('countdown_date') ? 'border-red-500' : 'border-gray-300' }}">
                            @error('countdown_date')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Biarkan kosong untuk menggunakan tanggal Akad.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Countdown</label>
                            <input type="text" name="countdown_title" value="{{ old('countdown_title', $invitation->countdown_title) }}" 
                                   placeholder="Menuju Bahagia"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent {{ $errors->has('countdown_title') ? 'border-red-500' : 'border-gray-300' }}">
                            @error('countdown_title')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Tab: Lainnya -->
                <div x-show="activeTab === 'lainnya'" class="p-6 space-y-6">
                    <!-- Quote -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quote / Ayat</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Teks Quote</label>
                                <textarea name="quote_text" rows="3"
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">{{ old('quote_text', $invitation->quote_text) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sumber</label>
                                <input type="text" name="quote_source" value="{{ old('quote_source', $invitation->quote_source) }}" 
                                       placeholder="QS. Ar-Rum: 21"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Musik -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Musik Latar</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">File Musik (MP3/WAV)</label>
                                <input type="file" name="music_url" accept="audio/mp3,audio/wav"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                                @if($invitation->music_url)
                                <div class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                                    <span class="material-icons-outlined text-base">audiotrack</span>
                                    <span>File saat ini: {{ basename($invitation->music_url) }}</span>
                                </div>
                                @endif
                                <p class="mt-1 text-xs text-gray-500">Maksimal 10MB. Upload file untuk mengganti musik yang ada.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="music_autoplay" value="1" id="music_autoplay"
                                       {{ old('music_autoplay', $invitation->music_autoplay) ? 'checked' : '' }}
                                       class="w-4 h-4 text-rose-600 border-gray-300 rounded focus:ring-rose-500">
                                <label for="music_autoplay" class="text-sm text-gray-700">Putar otomatis saat undangan dibuka</label>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    {{-- <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Undangan</h3>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="status" value="draft" {{ $invitation->status === 'draft' ? 'checked' : '' }}
                                       class="w-4 h-4 text-rose-600 border-gray-300 focus:ring-rose-500">
                                <span class="text-sm text-gray-700">Draft</span>
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="status" value="published" {{ $invitation->status === 'published' ? 'checked' : '' }}
                                       class="w-4 h-4 text-rose-600 border-gray-300 focus:ring-rose-500">
                                <span class="text-sm text-gray-700">Published</span>
                            </label>
                        </div>
                    </div> --}}
                </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 bg-rose-600 text-white font-medium rounded-lg hover:bg-rose-700 transition-colors flex items-center gap-2">
                    <span class="material-icons-outlined">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</x-admin-layout>
