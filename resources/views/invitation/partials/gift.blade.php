<section id="gift" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl text-center font-serif theme-text mb-8" data-aos="fade-up">Kado Pernikahan</h2>
        <p class="text-center text-stone-600 mb-12 max-w-lg mx-auto leading-relaxed" data-aos="fade-up">
            Tanpa mengurangi rasa hormat, bagi Anda yang ingin memberikan tanda kasih untuk kami, dapat melalui:
        </p>

        <div class="grid md:grid-cols-2 gap-8 mb-16">
            @foreach($invitation->gifts as $gift)
                <div class="bg-stone-50 border border-stone-100 rounded-2xl p-8 flex flex-col items-center text-center shadow-lg transform hover:-translate-y-1 transition-transform" data-aos="flip-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 theme-text text-2xl">
                        🎁
                    </div>
                    
                    @if($gift->type == 'bank' || $gift->type == 'ewallet')
                        <h4 class="font-bold text-lg text-stone-800">{{ $gift->bank_name }}</h4>
                        <p class="text-2xl font-mono text-[var(--theme-color)] my-2 tracking-wider">{{ $gift->account_number }}</p>
                        <p class="text-stone-500 text-sm mb-6">a.n. {{ $gift->account_name }}</p>
                        
                        <button onclick="navigator.clipboard.writeText('{{ $gift->account_number }}'); alert('Nomor rekening berhasil disalin!');" 
                                class="px-6 py-2 bg-white border theme-border theme-text rounded-full hover:theme-bg hover:text-white transition-colors text-sm font-medium flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Salin No. Rekening
                        </button>
                    @elseif($gift->type == 'address')
                        <h4 class="font-bold text-lg text-stone-800">Kirim Kado</h4>
                        <p class="text-stone-600 my-4 leading-relaxed">{{ $gift->address }}</p>
                        
                        <button onclick="navigator.clipboard.writeText('{{ $gift->address }}'); alert('Alamat berhasil disalin!');" 
                                class="px-6 py-2 bg-white border theme-border theme-text rounded-full hover:theme-bg hover:text-white transition-colors text-sm font-medium flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Salin Alamat
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

        @if(isset($guest))
        <!-- Guest QR Code -->
        <div class="max-w-md mx-auto bg-stone-800 rounded-2xl p-8 text-center text-white shadow-2xl relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-[var(--theme-color)] to-pink-300"></div>
            
            <h3 class="text-xl font-serif mb-6 text-white">QR Code Check-in</h3>
            
            <div class="bg-white p-4 rounded-xl inline-block mb-6">
                <!-- QR Code Logic -->
                @php
                    $qrData = json_encode($guest->qr_data);
                @endphp
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($qrData) !!}
            </div>
            
            <p class="text-stone-300 text-sm mb-2">{{ $guest->name }}</p>
            <p class="text-xs text-stone-500">Tunjukkan QR Code ini kepada penerima tamu saat kehadiran.</p>
        </div>
        @endif

    </div>
</section>
