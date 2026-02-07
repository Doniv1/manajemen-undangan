<x-admin-layout>
    <x-slot name="header">Ucapan & Doa</x-slot>
    <x-slot name="subtitle">Moderasi ucapan dari tamu undangan</x-slot>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex gap-2">
            <a href="{{ route('admin.wish.index') }}" 
               class="px-4 py-2 rounded-lg {{ !request('filter') ? 'bg-rose-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.wish.index', ['filter' => 'pending']) }}" 
               class="px-4 py-2 rounded-lg {{ request('filter') === 'pending' ? 'bg-rose-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Pending
            </a>
            <a href="{{ route('admin.wish.index', ['filter' => 'hidden']) }}" 
               class="px-4 py-2 rounded-lg {{ request('filter') === 'hidden' ? 'bg-rose-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Disembunyikan
            </a>
        </div>
    </div>

    <!-- Wishes List -->
    <div class="space-y-4">
        @forelse($wishes as $wish)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <p class="font-medium text-gray-900">{{ $wish->name }}</p>
                        @if(!$wish->is_displayed)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                            Tersembunyi
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-600">{{ $wish->message }}</p>
                    <p class="text-sm text-gray-400 mt-2">{{ $wish->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.wish.toggle', $wish) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="p-2 rounded-lg {{ $wish->is_displayed ? 'text-green-600 hover:bg-green-50' : 'text-gray-400 hover:bg-gray-100' }}"
                                title="{{ $wish->is_displayed ? 'Sembunyikan' : 'Tampilkan' }}">
                            <span class="material-icons-outlined">{{ $wish->is_displayed ? 'visibility' : 'visibility_off' }}</span>
                        </button>
                    </form>
                    <form action="{{ route('admin.wish.destroy', $wish) }}" method="POST"
                          onsubmit="return confirm('Hapus ucapan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600">
                            <span class="material-icons-outlined">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <span class="material-icons-outlined text-4xl text-gray-300">chat_bubble_outline</span>
            <p class="text-gray-500 mt-2">Belum ada ucapan</p>
        </div>
        @endforelse

        {{ $wishes->links() }}
    </div>
</x-admin-layout>
