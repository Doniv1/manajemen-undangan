<x-admin-layout>
    <x-slot name="header">Edit Foto</x-slot>
    <x-slot name="subtitle">Ubah keterangan foto</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Image Preview -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>
                    <div class="relative w-full h-64 bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                             alt="{{ $gallery->caption }}"
                             class="w-full h-full object-contain">
                    </div>
                </div>

                <!-- Caption -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Caption / Keterangan</label>
                    <input type="text" name="caption" value="{{ old('caption', $gallery->caption) }}"
                           placeholder="Momen bahagia..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    @error('caption')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $gallery->category) }}"
                           placeholder="Resepsi, Akad, Pre-wedding..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    <p class="text-xs text-gray-500 mt-1">Opsional, untuk pengelompokan foto.</p>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-4 pt-4 border-t border-gray-100">
                    <button type="submit" class="px-6 py-2 bg-rose-600 text-white font-medium rounded-lg hover:bg-rose-700 transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.gallery.index') }}" class="px-6 py-2 bg-white text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
