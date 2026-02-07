<footer class="py-12 bg-stone-900 text-stone-400 text-center relative overflow-hidden">
    <!-- Overlay Pattern -->
    <div class="absolute inset-0 opacity-5 pattern-dots"></div>

    <div class="relative z-10 max-w-2xl mx-auto px-6">
        <h2 class="text-3xl font-serif text-white mb-6">{{ $invitation->couple_name }}</h2>
        
        <p class="mb-8 text-sm leading-relaxed">
            Merupakan suatu kehormatan dan kebahagiaan bagi kami <br>
            apabila Bapak/Ibu/Saudara/i berkenan hadir <br>
            untuk memberikan doa restu kepada kami.
        </p>
        
        <p class="text-xs uppercase tracking-widest text-[var(--theme-color)] mb-12">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
        
        <hr class="border-stone-800 mb-8 w-1/2 mx-auto">
        
        <p class="text-xs opacity-50">
            &copy; {{ date('Y') }} Wedding Invitation System. <br>
            Built with Laravel 12 & Tailwind CSS.
        </p>
    </div>
</footer>
