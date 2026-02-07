<x-admin-layout>
    <x-slot name="header">Hadiah Digital</x-slot>
    <x-slot name="subtitle">Kelola rekening dan alamat pengiriman hadiah</x-slot>

    <!-- Add Button -->
    <div class="mb-6">
        <a href="{{ route('admin.gift.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700">
            <span class="material-icons-outlined">add</span>
            Tambah Hadiah
        </a>
    </div>

    <!-- Gifts List -->
    <div class="space-y-4">
        @forelse($gifts as $gift)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center
                        {{ $gift->type === 'address' ? 'bg-yellow-100' : 'bg-green-100' }}">
                        <span class="material-icons-outlined {{ $gift->type === 'address' ? 'text-yellow-600' : 'text-green-600' }}">
                            {{ $gift->type === 'address' ? 'home' : 'account_balance' }}
                        </span>
                    </div>
                    <div>
                        @if($gift->type === 'address')
                        <p class="font-medium text-gray-900">Alamat Pengiriman</p>
                        <p class="text-sm text-gray-600">{{ $gift->address }}</p>
                        @else
                        <p class="font-medium text-gray-900">{{ $gift->bank_name }}</p>
                        <p class="text-sm text-gray-600">{{ $gift->account_number }} • {{ $gift->account_name }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.gift.edit', $gift) }}" 
                       class="p-2 text-gray-400 hover:text-blue-600">
                        <span class="material-icons-outlined">edit</span>
                    </a>
                    <form action="{{ route('admin.gift.destroy', $gift) }}" method="POST" class="inline"
                          onsubmit="confirmDelete(event, 'Hapus hadiah ini?')">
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
            <span class="material-icons-outlined text-4xl text-gray-300">card_giftcard</span>
            <p class="text-gray-500 mt-2">Belum ada opsi hadiah</p>
            <a href="{{ route('admin.gift.create') }}" class="text-rose-600 hover:underline mt-1 inline-block">
                Tambah hadiah pertama
            </a>
        </div>
        @endforelse
    </div>
</x-admin-layout>
