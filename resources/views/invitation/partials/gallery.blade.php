@if($invitation->galleries->count() > 0)
<section id="gallery" class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl text-center font-serif theme-text mb-4" data-aos="fade-up">Galeri Foto</h2>
        <p class="text-center text-stone-500 mb-12" data-aos="fade-up" data-aos-delay="100">Momen bahagia kami</p>

        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            @foreach($invitation->galleries as $gallery)
                <div class="break-inside-avoid rounded-xl overflow-hidden shadow-md group relative" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->caption ?? 'Gallery Image' }}" class="w-full h-auto transform transition-transform duration-500 group-hover:scale-105">
                    
                    @if($gallery->caption)
                        <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <p class="text-white text-sm font-medium">{{ $gallery->caption }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
