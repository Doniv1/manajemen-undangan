<section id="intro" class="py-20 md:py-32 px-6 text-center bg-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('{{ asset('images/pattern.png') }}'); background-size: 200px;"></div>

    <div class="max-w-2xl mx-auto relative z-10" data-aos="fade-up">
        
        <img src="{{ asset('images/bismillah.png') }}" class="h-16 mx-auto mb-8 opacity-70" alt="Bismillah" 
             onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/2/27/Basmala.svg'">

        <p class="text-stone-600 mb-8 italic leading-relaxed font-light">
            "Assalamu'alaikum Warahmatullahi Wabarakatuh" <br>
            Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan acara pernikahan putra-putri kami:
        </p>

        <div class="my-10 p-8 border-y border-[var(--theme-color)] border-opacity-30 relative">
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 bg-white text-[var(--theme-color)] text-2xl">♥</span>
            
            <p class="text-stone-600 italic font-serif text-lg leading-loose">
                "{{ $invitation->quote_text ?? 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang.' }}"
            </p>
            
            <p class="mt-4 font-bold text-[var(--theme-color)] text-sm uppercase tracking-widest">
                {{ $invitation->quote_source ?? 'QS. Ar-Rum: 21' }}
            </p>
        </div>
    </div>
</section>
