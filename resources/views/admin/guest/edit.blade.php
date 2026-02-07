<x-admin-layout>
    <x-slot name="header">Edit Tamu</x-slot>
    <x-slot name="subtitle">{{ $guest->name }}</x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.guest.update', $guest) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $guest->name) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $guest->phone) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $guest->email) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="guest_category_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('guest_category_id', $guest->guest_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tamu</label>
                    <input type="number" name="max_guests" value="{{ old('max_guests', $guest->max_guests) }}" min="1" max="10"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status RSVP</label>
                    <select name="rsvp_status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                        <option value="pending" {{ $guest->rsvp_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="hadir" {{ $guest->rsvp_status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="tidak_hadir" {{ $guest->rsvp_status == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                    </select>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                <p class="text-sm text-gray-600"><strong>Token:</strong> {{ $guest->token }}</p>
                <p class="text-sm text-gray-600"><strong>Link Undangan:</strong> 
                    <a href="{{ $guest->invitation_url }}" target="_blank" class="text-rose-600 hover:underline">
                        {{ $guest->invitation_url }}
                    </a>
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.guest.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 flex items-center gap-2">
                    <span class="material-icons-outlined">save</span>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
