<div id="cover-overlay" class="fixed inset-0 z-50 flex flex-col items-center justify-center min-h-screen bg-stone-50 transition-transform duration-1000 ease-in-out">
    <!-- Decor 1 -->
    <div class="absolute top-0 left-0 w-32 h-32 md:w-48 md:h-48 bg-contain bg-no-repeat opacity-50" style="background-image: url('{{ asset('images/decor-tl.png') }}');"></div>
    <!-- Decor 2 -->
    <div class="absolute bottom-0 right-0 w-32 h-32 md:w-48 md:h-48 bg-contain bg-no-repeat opacity-50 transform rotate-180" style="background-image: url('{{ asset('images/decor-tl.png') }}');"></div>

    <div class="text-center px-6 z-10 animate-fade-in-up">
        <h3 class="text-sm md:text-base tracking-[0.2em] uppercase text-stone-500 mb-4 font-serif">The Wedding Of</h3>
        
        <div class="mb-6 relative">
            <div class="w-48 h-48 md:w-64 md:h-64 mx-auto rounded-full border-4 p-1 theme-border overflow-hidden shadow-xl relative">
                @if($invitation->cover_photo)
                    <img src="{{ Storage::url($invitation->cover_photo) }}" alt="Couple" class="w-full h-full object-cover rounded-full hover:scale-110 transition-transform duration-700">
                @else
                    <!-- Placeholder if no photo -->
                    <div class="w-full h-full bg-stone-200 flex items-center justify-center theme-bg bg-opacity-20">
                        <span class="text-4xl accent-font theme-text">{{ substr($invitation->groom_name, 0, 1) }} & {{ substr($invitation->bride_name, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            <!-- Decorative circle -->
            <div class="absolute inset-0 border border-[var(--theme-color)] rounded-full -m-4 opacity-30 animate-spin-slow pointer-events-none"></div>
        </div>

        <h1 class="text-4xl md:text-6xl accent-font theme-text mb-4 leading-normal">
            {{ $invitation->groom_name }} <br> <span class="text-2xl md:text-3xl font-serif italic text-stone-400">&</span> <br> {{ $invitation->bride_name }}
        </h1>

        <div class="mt-8 mb-8 p-6 bg-white bg-opacity-80 rounded-xl shadow-sm border border-stone-100 max-w-sm mx-auto backdrop-blur-sm">
            <p class="text-xs text-stone-500 uppercase tracking-widest mb-2">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <h2 class="text-xl md:text-2xl font-semibold text-stone-800 mb-4 uppercase font-serif">
                {{ isset($guest) ? $guest->name : 'Tamu Undangan' }}
            </h2>
            
            @if(isset($guest) && $guest->category)
                <span class="inline-block px-3 py-1 bg-stone-100 text-stone-500 text-xs rounded-full mb-2">
                    {{ $guest->category->name }}
                </span>
            @endif
            
            <p class="text-xs text-stone-400 italic mt-2">
                "Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir di acara pernikahan kami."
            </p>
        </div>

        <button onclick="openInvitation()" class="group relative inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white transition-all duration-200 theme-bg rounded-full shadow-lg hover:shadow-xl hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--theme-color)] overflow-hidden">
            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
            <span class="relative flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76" />
                </svg>
                Buka Undangan
            </span>
        </button>
    </div>
</div>
