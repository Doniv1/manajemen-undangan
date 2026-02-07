<section id="couple" class="py-20 bg-stone-50">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl text-center font-serif theme-text mb-16" data-aos="fade-down">Mempelai</h2>

        <div class="flex flex-col md:flex-row items-center justify-center gap-12 md:gap-20">
            
            <!-- Groom -->
            <div class="text-center flex-1" data-aos="fade-right">
                <div class="relative w-48 h-48 md:w-64 md:h-64 mx-auto mb-8 group">
                    <div class="absolute inset-0 rounded-full border-2 border-[var(--theme-color)] transform rotate-6 transition-transform group-hover:rotate-12"></div>
                    <div class="absolute inset-0 rounded-full border-2 border-[var(--theme-color)] transform -rotate-6 transition-transform group-hover:-rotate-12 opacity-50"></div>
                    <div class="absolute inset-2 rounded-full overflow-hidden shadow-xl">
                        @if($invitation->groom_photo)
                            <img src="{{ Storage::url($invitation->groom_photo) }}" alt="Groom" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-stone-200 flex items-center justify-center theme-bg bg-opacity-10">
                                <span class="text-6xl accent-font theme-text">Pria</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <h3 class="text-3xl md:text-4xl accent-font theme-text mb-2">{{ $invitation->groom_name }}</h3>
                <p class="text-stone-500 font-medium mb-4">Putra dari</p>
                <p class="text-stone-600 mb-4">{{ $invitation->groom_father }} & {{ $invitation->groom_mother }}</p>
                
                @if($invitation->groom_instagram)
                    <a href="https://instagram.com/{{ str_replace('@', '', $invitation->groom_instagram) }}" target="_blank" class="inline-flex items-center gap-2 text-stone-400 hover:theme-text transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        <span>{{ $invitation->groom_instagram }}</span>
                    </a>
                @endif
            </div>

            <div class="text-6xl accent-font theme-text opacity-50">&</div>

            <!-- Bride -->
            <div class="text-center flex-1" data-aos="fade-left">
                <div class="relative w-48 h-48 md:w-64 md:h-64 mx-auto mb-8 group">
                    <div class="absolute inset-0 rounded-full border-2 border-[var(--theme-color)] transform -rotate-6 transition-transform group-hover:-rotate-12"></div>
                    <div class="absolute inset-0 rounded-full border-2 border-[var(--theme-color)] transform rotate-6 transition-transform group-hover:rotate-12 opacity-50"></div>
                    <div class="absolute inset-2 rounded-full overflow-hidden shadow-xl">
                        @if($invitation->bride_photo)
                            <img src="{{ Storage::url($invitation->bride_photo) }}" alt="Bride" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-stone-200 flex items-center justify-center theme-bg bg-opacity-10">
                                <span class="text-6xl accent-font theme-text">Wanita</span>
                            </div>
                        @endif
                    </div>
                </div>
                
                <h3 class="text-3xl md:text-4xl accent-font theme-text mb-2">{{ $invitation->bride_name }}</h3>
                <p class="text-stone-500 font-medium mb-4">Putri dari</p>
                <p class="text-stone-600 mb-4">{{ $invitation->bride_father }} & {{ $invitation->bride_mother }}</p>
                
                @if($invitation->bride_instagram)
                    <a href="https://instagram.com/{{ str_replace('@', '', $invitation->bride_instagram) }}" target="_blank" class="inline-flex items-center gap-2 text-stone-400 hover:theme-text transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                        <span>{{ $invitation->bride_instagram }}</span>
                    </a>
                @endif
            </div>

        </div>
    </div>
</section>
