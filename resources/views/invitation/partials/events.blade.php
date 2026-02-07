<section id="events" class="py-20 bg-white relative overflow-hidden">
    <!-- Countdown Background -->
    <div class="absolute inset-0 bg-[var(--theme-color)] opacity-[0.03] pattern-grid-lg"></div>

    <div class="max-w-6xl mx-auto px-6 relative z-10">
        <h2 class="text-3xl md:text-4xl text-center font-serif theme-text mb-8" data-aos="fade-up">Rangkaian Acara</h2>
        
        <!-- Countdown -->
        <div class="max-w-3xl mx-auto mb-16" x-data="countdown('{{ $invitation->countdown_date ? $invitation->countdown_date->format('Y-m-d\TH:i:s') : ($invitation->resepsi_date ? $invitation->resepsi_date->format('Y-m-d') . 'T' . ($invitation->resepsi_time_start ?? '08:00:00') : now()->addDays(1)->format('Y-m-d\TH:i:s')) }}')">
            <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8 flex justify-center gap-4 md:gap-8 border-b-4 theme-border">
                <div class="text-center">
                    <div class="text-2xl md:text-4xl font-bold theme-text mb-1" x-text="days">00</div>
                    <div class="text-xs text-stone-400 uppercase tracking-widest">Hari</div>
                </div>
                <div class="text-2xl md:text-4xl theme-text self-start mt-[-4px]">:</div>
                <div class="text-center">
                    <div class="text-2xl md:text-4xl font-bold theme-text mb-1" x-text="hours">00</div>
                    <div class="text-xs text-stone-400 uppercase tracking-widest">Jam</div>
                </div>
                <div class="text-2xl md:text-4xl theme-text self-start mt-[-4px]">:</div>
                <div class="text-center">
                    <div class="text-2xl md:text-4xl font-bold theme-text mb-1" x-text="minutes">00</div>
                    <div class="text-xs text-stone-400 uppercase tracking-widest">Menit</div>
                </div>
                <div class="text-2xl md:text-4xl theme-text self-start mt-[-4px]">:</div>
                <div class="text-center">
                    <div class="text-2xl md:text-4xl font-bold theme-text mb-1" x-text="seconds">00</div>
                    <div class="text-xs text-stone-400 uppercase tracking-widest">Detik</div>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 md:gap-12">
            
            <!-- Akad -->
            <div class="bg-stone-50 rounded-2xl p-8 shadow-lg text-center transform hover:-translate-y-2 transition-transform duration-300 border border-stone-100" data-aos="fade-right">
                <div class="w-16 h-16 mx-auto bg-white rounded-full flex items-center justify-center shadow-md mb-6 text-3xl theme-text">
                    💍
                </div>
                
                <h3 class="text-2xl font-serif text-stone-800 mb-4">Akad Nikah</h3>
                
                @if($invitation->akad_date)
                    <div class="mb-6 pb-6 border-b border-stone-200">
                        <p class="text-lg font-semibold text-stone-700">{{ $invitation->akad_date->translatedFormat('l, d F Y') }}</p>
                        <p class="text-stone-500">
                            {{ \Carbon\Carbon::parse($invitation->akad_time_start)->format('H:i') }}
                            {{ $invitation->akad_time_end ? ' - ' . \Carbon\Carbon::parse($invitation->akad_time_end)->format('H:i') : ' - Selesai' }}
                            {{ $invitation->akad_timezone }}
                        </p>
                    </div>
                @endif
                
                <div class="mb-6">
                    <p class="font-semibold text-stone-800 mb-2">{{ $invitation->akad_location_name }}</p>
                    <p class="text-stone-500 text-sm leading-relaxed">{{ $invitation->akad_location_address }}</p>
                </div>
                
                @if($invitation->akad_location_maps_url)
                    <a href="{{ $invitation->akad_location_maps_url }}" target="_blank" class="inline-block px-6 py-2 rounded-full border theme-border theme-text hover:theme-bg hover:text-white transition-colors text-sm font-medium">
                        Lihat Lokasi
                    </a>
                @endif
            </div>

            <!-- Resepsi -->
            <div class="bg-stone-50 rounded-2xl p-8 shadow-lg text-center transform hover:-translate-y-2 transition-transform duration-300 border border-stone-100" data-aos="fade-left">
                <div class="w-16 h-16 mx-auto bg-white rounded-full flex items-center justify-center shadow-md mb-6 text-3xl theme-text">
                    🎉
                </div>
                
                <h3 class="text-2xl font-serif text-stone-800 mb-4">Resepsi Pernikahan</h3>
                
                @if($invitation->resepsi_date)
                    <div class="mb-6 pb-6 border-b border-stone-200">
                        <p class="text-lg font-semibold text-stone-700">{{ $invitation->resepsi_date->translatedFormat('l, d F Y') }}</p>
                        <p class="text-stone-500">
                            {{ \Carbon\Carbon::parse($invitation->resepsi_time_start)->format('H:i') }}
                            {{ $invitation->resepsi_time_end ? ' - ' . \Carbon\Carbon::parse($invitation->resepsi_time_end)->format('H:i') : ' - Selesai' }}
                            {{ $invitation->resepsi_timezone }}
                        </p>
                    </div>
                @endif
                
                <div class="mb-6">
                    <p class="font-semibold text-stone-800 mb-2">{{ $invitation->resepsi_location_name }}</p>
                    <p class="text-stone-500 text-sm leading-relaxed">{{ $invitation->resepsi_location_address }}</p>
                </div>
                
                @if($invitation->resepsi_location_maps_url)
                    <a href="{{ $invitation->resepsi_location_maps_url }}" target="_blank" class="inline-block px-6 py-2 rounded-full border theme-border theme-text hover:theme-bg hover:text-white transition-colors text-sm font-medium">
                        Lihat Lokasi
                    </a>
                @endif
            </div>

        </div>

        <!-- Google Maps Embed -->
        @if($invitation->resepsi_location_maps_embed)
            <div class="mt-12 rounded-xl overflow-hidden shadow-lg h-96 w-full" data-aos="zoom-in">
                <div class="w-full h-full">
                    {!! $invitation->resepsi_location_maps_embed !!}
                </div>
            </div>
        @endif
    </div>

    <!-- Alpine JS for Countdown -->
    <script>
        function countdown(date) {
            return {
                endTime: new Date(date).getTime(),
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                init() {
                    setInterval(() => {
                        const now = new Date().getTime();
                        const distance = this.endTime - now;
                        
                        if (distance < 0) {
                            // Event expired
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
                    }, 1000);
                }
            }
        }
    </script>
</section>
