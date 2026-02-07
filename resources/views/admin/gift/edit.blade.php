<x-admin-layout>
    <x-slot name="header">Edit Hadiah</x-slot>

    <div class="max-w-xl">
        <form action="{{ route('admin.gift.update', $gift) }}" method="POST" 
              x-data="{ type: '{{ old('type', $gift->type) }}' }"
              class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type" x-model="type"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    <option value="bank">Bank Transfer</option>
                    <option value="ewallet">E-Wallet</option>
                    <option value="address">Alamat Pengiriman</option>
                </select>
            </div>

            <template x-if="type !== 'address'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bank / E-Wallet</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $gift->bank_name) }}"
                               placeholder="BCA, Mandiri, GoPay, OVO..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="account_number" value="{{ old('account_number', $gift->account_number) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Atas Nama</label>
                        <input type="text" name="account_name" value="{{ old('account_name', $gift->account_name) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">
                    </div>
                </div>
            </template>

            <template x-if="type === 'address'">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-transparent">{{ old('address', $gift->address) }}</textarea>
                </div>
            </template>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.gift.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-admin-layout>
