<x-admin-layout>
    <x-slot name="header">Galeri Foto</x-slot>
    <x-slot name="subtitle">Kelola foto-foto pernikahan</x-slot>

    <!-- Upload Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-col sm:flex-row gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload Foto</label>
                    <input type="file" name="images[]" multiple accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Maksimal 5MB per foto. Format: JPG, PNG, WEBP</p>
                </div>
                <button type="submit" class="px-6 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 flex items-center gap-2">
                    <span class="material-icons-outlined">upload</span>
                    Upload
                </button>
            </div>
        </form>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($galleries as $gallery)
        <div class="group relative bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                 alt="{{ $gallery->caption }}"
                 class="w-full h-48 object-cover">
            
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                {{-- <a href="{{ route('admin.gallery.edit', $gallery) }}" 
                   class="p-2 bg-white rounded-full text-gray-700 hover:bg-gray-100">
                    <span class="material-icons-outlined">edit</span>
                </a> --}}
                <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" class="inline"
                      onsubmit="confirmDelete(event, 'Hapus foto ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 bg-white rounded-full text-red-600 hover:bg-red-50">
                        <span class="material-icons-outlined">delete</span>
                    </button>
                </form>
            </div>

            @if($gallery->caption)
            <div class="p-3">
                <p class="text-sm text-gray-600 truncate">{{ $gallery->caption }}</p>
            </div>
            @endif
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <span class="material-icons-outlined text-4xl text-gray-300">photo_library</span>
            <p class="text-gray-500 mt-2">Belum ada foto</p>
        </div>
        @endforelse
    </div>
</x-admin-layout>
