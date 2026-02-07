<x-admin-layout>
    <x-slot name="header">Manajemen User</x-slot>
    <x-slot name="subtitle">Kelola data pengguna aplikasi</x-slot>

    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.user.create') }}" class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition">
            <span class="material-icons-outlined align-middle mr-1 text-sm">add</span>
            Tambah User
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-rose-50 border-b border-rose-100/50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider">Link Undangan</th>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-6 py-4 text-xs font-semibold text-rose-700 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-rose-50/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $user->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            @if($user->role === 'admin')
                                <span class="px-2 py-1 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">Admin</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">User</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($user->invitation && $user->invitation->slug)
                                <a href="{{ route('invitation.show', $user->invitation->slug) }}" target="_blank" class="flex items-center text-rose-600 hover:text-rose-800 transition group">
                                    <span class="truncate max-w-[150px]">{{ $user->invitation->slug }}</span>
                                    <span class="material-icons-outlined text-sm ml-1 opacity-0 group-hover:opacity-100 transition-opacity">open_in_new</span>
                                </a>
                            @else
                                <span class="text-gray-400 text-sm italic">Belum dibuat</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.user.edit', $user) }}" 
                                   class="p-1 text-blue-600 hover:bg-blue-50 rounded transition"
                                   title="Edit">
                                    <span class="material-icons-outlined text-lg">edit</span>
                                </a>
                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" 
                                      onsubmit="confirmDelete(event, 'Apakah Anda yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-1 text-red-600 hover:bg-red-50 rounded transition"
                                            title="Hapus">
                                        <span class="material-icons-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Belum ada data user.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
