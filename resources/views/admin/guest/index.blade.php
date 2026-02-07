<x-admin-layout>
    <x-slot name="header">Daftar Tamu</x-slot>
    <x-slot name="subtitle">Kelola tamu undangan dan kirim broadcast</x-slot>

    <!-- Actions Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <!-- Search & Filter -->
            <form action="{{ route('admin.guest.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <span class="material-icons-outlined text-gray-400">search</span>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari nama, telepon..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                </div>
                <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    Filter
                </button>
            </form>

            <div class="flex items-center gap-2">
                <!-- Add Button -->
                <a href="{{ route('admin.guest.create') }}" 
                   class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 flex items-center gap-2 justify-center">
                    <span class="material-icons-outlined">add</span>
                    Tambah
                </a>
            </div>
        </div>
    </div>

    <!-- Bulk Action Form -->
    <form action="{{ route('admin.guest.print-bulk') }}" method="POST" target="_blank" id="bulkForm">
        @csrf
        
        <!-- Bulk Buttons -->
        <div class="mb-4 flex gap-2">
            <button type="submit" name="print_selected" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 flex items-center gap-2 text-sm disabled:opacity-50 disabled:cursor-not-allowed" id="btnSelected" disabled>
                <span class="material-icons-outlined text-sm">print</span>
                Cetak Terpilih
            </button>
            <button type="submit" name="print_all" value="1" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center gap-2 text-sm">
                <span class="material-icons-outlined text-sm">print_disabled</span>
                Cetak Semua
            </button>
        </div>

        <!-- Guests Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($guests as $guest)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="selected_guests[]" value="{{ $guest->id }}" class="guest-checkbox rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-medium text-rose-600">{{ substr($guest->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $guest->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $guest->max_guests }} orang</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-gray-900">{{ $guest->phone ?? '-' }}</p>
                                <p class="text-sm text-gray-500">{{ $guest->email ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($guest->category)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                      style="background-color: {{ $guest->category->color }}20; color: {{ $guest->category->color }}">
                                    {{ $guest->category->name }}
                                </span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($guest->attendance)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <span class="material-icons-outlined text-sm mr-1">check_circle</span>
                                    Hadir
                                </span>
                                @elseif($guest->rsvp_status === 'hadir')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Konfirmasi
                                </span>
                                @elseif($guest->rsvp_status === 'tidak_hadir')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Tidak Hadir
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Pending
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- <a href="{{ route('admin.guest.qr', $guest) }}" 
                                       class="p-2 text-gray-400 hover:text-gray-600" title="Download QR">
                                        <span class="material-icons-outlined text-lg">qr_code</span>
                                    </a> --}}
                                    <a href="{{ route('admin.guest.print', $guest) }}" target="_blank"
                                       class="p-2 text-gray-400 hover:text-gray-600" title="Cetak Undangan Fisik">
                                        <span class="material-icons-outlined text-lg">print</span>
                                    </a>
                                    <a href="{{ $guest->invitation_url }}" target="_blank"
                                       class="p-2 text-gray-400 hover:text-gray-600" title="Link Undangan">
                                        <span class="material-icons-outlined text-lg">link</span>
                                    </a>
                                    <a href="{{ route('admin.guest.edit', $guest) }}" 
                                       class="p-2 text-gray-400 hover:text-blue-600" title="Edit">
                                        <span class="material-icons-outlined text-lg">edit</span>
                                    </a>
                                    <button type="button" onclick="confirmDelete(event, 'Hapus tamu ini?')"
                                       class="p-2 text-gray-400 hover:text-red-600" title="Hapus"
                                       form="delete-form-{{ $guest->id }}">
                                        <span class="material-icons-outlined text-lg">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <span class="material-icons-outlined text-4xl text-gray-300">people</span>
                                <p class="text-gray-500 mt-2">Belum ada tamu</p>
                                <a href="{{ route('admin.guest.create') }}" class="text-rose-600 hover:underline mt-1 inline-block">
                                    Tambah tamu pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
    </form>
            
            <!-- Hidden Delete Forms (moved out of table to avoid nesting issues) -->
            @foreach($guests as $guest)
            <form id="delete-form-{{ $guest->id }}" action="{{ route('admin.guest.destroy', $guest) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
            @endforeach

    <script>
        document.addEventListener('alpine:init', () => {
             // If using alpine, but pure JS is fine too
        });

        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.guest-checkbox');
        const btnSelected = document.getElementById('btnSelected');

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            toggleButton();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', toggleButton);
        });

        function toggleButton() {
            const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
            btnSelected.disabled = !anyChecked;
        }
    </script>

        <!-- Pagination -->
        @if($guests->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $guests->withQueryString()->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
