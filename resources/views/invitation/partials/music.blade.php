<!-- Music Player (Floating Button) -->
@if($invitation->music_url)
    <div class="fixed top-4 right-4 z-40 transition-all duration-300 ease-in-out" 
         x-data="{ 
            playing: false,
            audio: null,
            init() {
                this.audio = this.$refs.audioPlayer;
                
                // Set initial volume
                this.audio.volume = 0.5;

                // Handle autoplay if enabled
                @if($invitation->music_autoplay)
                    this.attemptAutoplay();
                @endif

                // Listen for user interaction to unlock audio if blocked
                document.addEventListener('click', () => {
                   if(@json($invitation->music_autoplay) && this.audio.paused && !this.playing) {
                       this.audio.play().then(() => {
                           this.playing = true;
                       }).catch(e => console.log('Autoplay prevented:', e));
                   }
                }, { once: true });
            },
            toggle() {
                if (this.playing) {
                    this.audio.pause();
                    this.playing = false;
                } else {
                    this.audio.play();
                    this.playing = true;
                }
            },
            attemptAutoplay() {
                this.audio.play().then(() => {
                    this.playing = true;
                }).catch(error => {
                    console.log('Autoplay prevented by browser policy');
                    this.playing = false;
                });
            }
         }"
         x-init="init()">
        
        <audio x-ref="audioPlayer" loop preload="auto">
            <source src="{{ Storage::url($invitation->music_url) }}" type="audio/mp3">
            Your browser does not support the audio element.
        </audio>

        <button @click="toggle()" 
                class="w-10 h-10 md:w-12 md:h-12 rounded-full theme-bg text-white shadow-lg flex items-center justify-center opacity-80 hover:opacity-100 transition-all hover:scale-110 focus:outline-none ring-2 ring-white/50">
            
            <!-- Icon Play -->
            <svg x-show="!playing" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            
            <!-- Icon Pause & Animation -->
            <div x-show="playing" class="relative flex items-center justify-center w-full h-full">
                 <span class="absolute inline-flex h-full w-full rounded-full theme-bg opacity-75 animate-ping"></span>
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </button>
    </div>
@endif
