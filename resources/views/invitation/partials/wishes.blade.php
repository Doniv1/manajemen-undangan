<section id="wishes" class="py-20 bg-stone-50">
    <div class="max-w-5xl mx-auto px-6">
        
        <div class="grid md:grid-cols-2 gap-12">
            
            <!-- RSVP Form -->
            <div class="bg-white rounded-2xl p-8 shadow-lg border-t-4 theme-border" data-aos="fade-right">
                <h3 class="text-2xl font-serif theme-text mb-6">Konfirmasi Kehadiran</h3>
                
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(isset($guest))
                    <form action="{{ route('invitation.rsvp', $invitation->slug) }}" method="POST">
                        @csrf
                        <input type="hidden" name="guest_id" value="{{ $guest->id }}">
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Tamu</label>
                            <input type="text" value="{{ $guest->name }}" readonly class="w-full bg-stone-100 border-stone-200 rounded-lg text-stone-500 cursor-not-allowed text-sm">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-stone-700 mb-1">Kehadiran</label>
                            <select name="rsvp_status" required class="w-full border-stone-200 rounded-lg text-sm focus:border-[var(--theme-color)] focus:ring-[var(--theme-color)]">
                                <option value="">Pilih konfirmasi...</option>
                                <option value="hadir" {{ $guest->rsvp_status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="tidak_hadir" {{ $guest->rsvp_status == 'tidak_hadir' ? 'selected' : '' }}>Maaf, Tidak Bisa Hadir</option>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-stone-700 mb-1">Jumlah Tamu (Max: {{ $guest->max_guests }})</label>
                            <select name="confirmed_guests" class="w-full border-stone-200 rounded-lg text-sm focus:border-[var(--theme-color)] focus:ring-[var(--theme-color)]">
                                @for($i = 1; $i <= $guest->max_guests; $i++)
                                    <option value="{{ $i }}" {{ $guest->confirmed_guests == $i ? 'selected' : '' }}>{{ $i }} Orang</option>
                                @endfor
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full py-3 theme-bg text-white rounded-lg font-medium shadow-md hover:bg-opacity-90 transition-opacity">
                            Kirim Konfirmasi
                        </button>
                    </form>
                @else
                    <div class="text-center py-8 text-stone-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <p>Silakan buka undangan melalui link personal yang telah dikirimkan untuk melakukan RSVP.</p>
                    </div>
                @endif
                
                <hr class="my-8 border-stone-100">
                
                <!-- Wish Form -->
                <h3 class="text-xl font-serif theme-text mb-4">Kirim Ucapan</h3>
                <form action="{{ route('invitation.wish', $invitation->slug) }}" method="POST">
                    @csrf
                    @if(isset($guest))
                        <input type="hidden" name="guest_id" value="{{ $guest->id }}">
                        <input type="hidden" name="name" value="{{ $guest->name }}">
                    @else
                        <div class="mb-4">
                            <input type="text" name="name" placeholder="Nama Anda" required class="w-full border-stone-200 rounded-lg text-sm focus:border-[var(--theme-color)] focus:ring-[var(--theme-color)]">
                        </div>
                    @endif
                    
                    <div class="mb-4">
                        <textarea name="message" rows="3" placeholder="Tulis ucapan & doa restu..." required class="w-full border-stone-200 rounded-lg text-sm focus:border-[var(--theme-color)] focus:ring-[var(--theme-color)]"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full py-2 bg-stone-800 text-white rounded-lg font-medium shadow-md hover:bg-stone-700 transition-colors text-sm">
                        Kirim Ucapan
                    </button>
                </form>
            </div>

            <!-- Wishes List -->
            <div class="relative" data-aos="fade-left">
                <h3 class="text-3xl font-serif text-center theme-text mb-8">Doa & Ucapan</h3>
                
                <div class="h-[600px] overflow-y-auto custom-scrollbar pr-2 space-y-4">
                    @forelse($invitation->wishes as $wish)
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 rounded-full theme-bg flex items-center justify-center text-white text-xs font-bold">
                                    {{ substr($wish->name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="font-bold text-stone-800 text-sm">{{ $wish->name }}</h5>
                                    <span class="text-xs text-stone-400">{{ $wish->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <p class="text-stone-600 text-sm leading-relaxed italic">"{{ $wish->message }}"</p>
                        </div>
                    @empty
                        <div class="text-center text-stone-400 py-12 italic">
                            Belum ada ucapan. Jadilah yang pertama mengirimkan doa!
                        </div>
                    @endforelse
                </div>
                
                <!-- Gradient fade for scroll -->
                <div class="absolute bottom-0 left-0 w-full h-24 bg-gradient-to-t from-stone-50 to-transparent pointer-events-none"></div>
            </div>

        </div>
    </div>
</section>
