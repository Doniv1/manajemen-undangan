<x-admin-layout>
    <x-slot name="header">Edit User</x-slot>
    <x-slot name="subtitle">Ubah data pengguna aplikasi</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.user.index') }}" class="flex items-center text-rose-600 hover:text-rose-700 transition w-fit">
            <span class="material-icons-outlined text-sm mr-1">arrow_back</span>
            Kembali ke Daftar User
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 sm:p-8 max-w-2xl">
        <form action="{{ route('admin.user.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" 
                       value="{{ old('name', $user->name) }}" 
                       class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-colors @error('name') border-red-500 @enderror"
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" 
                       value="{{ old('email', $user->email) }}" 
                       class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-colors @error('email') border-red-500 @enderror"
                       required>
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                <select name="role" id="role" 
                        class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-colors bg-white @error('role') border-red-500 @enderror"
                        required>
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User (Biasa)</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <hr class="my-6 border-gray-100">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Ganti Password (Opsional)</h3>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                <input type="password" name="password" id="password" 
                       class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-colors @error('password') border-red-500 @enderror"
                       placeholder="Biarkan kosong jika tidak ingin mengganti">
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-8">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" 
                       class="w-full px-4 py-2 rounded-lg border border-gray-200 focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition-colors"
                       placeholder="Ulangi password baru">
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2 bg-rose-600 text-white font-medium rounded-lg hover:bg-rose-700 transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
