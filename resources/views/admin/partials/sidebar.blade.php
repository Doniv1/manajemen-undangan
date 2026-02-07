<!-- Sidebar -->
<aside class="fixed inset-y-0 left-0 z-50 flex flex-col bg-gradient-to-b from-rose-900 to-rose-800 text-white transition-all duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen shrink-0"
       :class="{ 
           'w-64': sidebarOpen, 
           'w-20': !sidebarOpen,
           'translate-x-0': mobileMenuOpen,
           '-translate-x-full lg:translate-x-0': !mobileMenuOpen
       }">
    
    <!-- Logo Section -->
    <div class="flex items-center justify-between h-16 px-4 border-b border-rose-700/50 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center">
                <span class="material-icons-outlined text-rose-200">favorite</span>
            </div>
            <span class="font-bold text-lg whitespace-nowrap" x-show="sidebarOpen" x-transition>
                Wedding CMS
            </span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block p-1 rounded hover:bg-white/10">
            <span class="material-icons-outlined text-sm" x-text="sidebarOpen ? 'chevron_left' : 'chevron_right'"></span>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 py-4 px-3 overflow-y-auto custom-scrollbar min-h-0"
         x-data="{ 
            selectedGroup: '{{ 
                request()->routeIs('admin.invitation.*', 'admin.gallery.*', 'admin.gift.*') ? 'content' : 
                (request()->routeIs('admin.guest-category.*', 'admin.guest.*', 'admin.wish.*') ? 'guests' : 
                (request()->routeIs('admin.scanner', 'admin.report') ? 'event' : 
                (request()->routeIs('admin.user.*') ? 'users' : null)))
            }}',
            toggleGroup(group) {
                if (this.selectedGroup === group) {
                    this.selectedGroup = null;
                } else {
                    this.selectedGroup = group;
                    if (!this.sidebarOpen) this.sidebarOpen = true; 
                }
            }
         }">
        <ul class="space-y-1">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-rose-100 hover:bg-white/10' }}">
                    <span class="material-icons-outlined text-xl">dashboard</span>
                    <span x-show="sidebarOpen" x-transition class="whitespace-nowrap font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Manajemen User (Admin Only) -->
            @if(Auth::user()->role === 'admin')
            <li class="pt-1">
                <button @click="toggleGroup('users')"
                        class="w-full flex items-center justify-between px-3 py-2 text-sm rounded-lg text-rose-100 hover:bg-white/10 transition-colors group"
                        :class="{'bg-white/10 text-white': selectedGroup === 'users'}">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-outlined text-xl">manage_accounts</span>
                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap font-medium">Manajemen User</span>
                    </div>
                    <span x-show="sidebarOpen" x-transition class="material-icons-outlined text-sm transition-transform duration-200"
                          :class="{'rotate-180': selectedGroup === 'users'}">expand_more</span>
                </button>
                <div x-show="selectedGroup === 'users' && sidebarOpen" x-collapse
                     class="mt-1 space-y-1 pl-11 pr-2">
                    <a href="{{ route('admin.user.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.user.index') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Daftar User
                    </a>
                    <a href="{{ route('admin.user.create') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.user.create') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Tambah User
                    </a>
                </div>
            </li>
            @endif

            <!-- Konten Group -->
            <li class="pt-2">
                <button @click="toggleGroup('content')"
                        class="w-full flex items-center justify-between px-3 py-2 text-sm rounded-lg text-rose-100 hover:bg-white/10 transition-colors group"
                        :class="{'bg-white/10 text-white': selectedGroup === 'content'}">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-outlined text-xl">layers</span>
                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap font-medium">Konten</span>
                    </div>
                    <span x-show="sidebarOpen" x-transition class="material-icons-outlined text-sm transition-transform duration-200"
                          :class="{'rotate-180': selectedGroup === 'content'}">expand_more</span>
                </button>
                <div x-show="selectedGroup === 'content' && sidebarOpen" x-collapse
                     class="mt-1 space-y-1 pl-11 pr-2">
                    <a href="{{ route('admin.invitation.edit') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.invitation.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Undangan
                    </a>
                    <a href="{{ route('admin.gallery.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.gallery.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Galeri
                    </a>
                    <a href="{{ route('admin.gift.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.gift.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Hadiah
                    </a>
                </div>
            </li>

            <!-- Tamu Group -->
            <li class="pt-1">
                <button @click="toggleGroup('guests')"
                        class="w-full flex items-center justify-between px-3 py-2 text-sm rounded-lg text-rose-100 hover:bg-white/10 transition-colors group"
                        :class="{'bg-white/10 text-white': selectedGroup === 'guests'}">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-outlined text-xl">people</span>
                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap font-medium">Tamu</span>
                    </div>
                    <span x-show="sidebarOpen" x-transition class="material-icons-outlined text-sm transition-transform duration-200"
                          :class="{'rotate-180': selectedGroup === 'guests'}">expand_more</span>
                </button>
                <div x-show="selectedGroup === 'guests' && sidebarOpen" x-collapse
                     class="mt-1 space-y-1 pl-11 pr-2">
                    <a href="{{ route('admin.guest-category.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.guest-category.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Kategori
                    </a>
                    <a href="{{ route('admin.guest.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.guest.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Daftar Tamu
                    </a>
                    <a href="{{ route('admin.wish.index') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.wish.*') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Ucapan
                    </a>
                </div>
            </li>

            <!-- Hari H Group -->
            <li class="pt-1">
                <button @click="toggleGroup('event')"
                        class="w-full flex items-center justify-between px-3 py-2 text-sm rounded-lg text-rose-100 hover:bg-white/10 transition-colors group"
                        :class="{'bg-white/10 text-white': selectedGroup === 'event'}">
                    <div class="flex items-center gap-3">
                        <span class="material-icons-outlined text-xl">event_available</span>
                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap font-medium">Hari H</span>
                    </div>
                    <span x-show="sidebarOpen" x-transition class="material-icons-outlined text-sm transition-transform duration-200"
                          :class="{'rotate-180': selectedGroup === 'event'}">expand_more</span>
                </button>
                <div x-show="selectedGroup === 'event' && sidebarOpen" x-collapse
                     class="mt-1 space-y-1 pl-11 pr-2">
                    <a href="{{ route('admin.scanner') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.scanner') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Scan QR
                    </a>
                    <a href="{{ route('admin.report') }}" 
                       class="block py-2 px-3 text-sm rounded-lg transition-colors {{ request()->routeIs('admin.report') ? 'text-white bg-white/10 font-medium' : 'text-rose-200 hover:text-white hover:bg-white/5' }}">
                        Laporan
                    </a>
                </div>
            </li>
            
            <li>
                <a href="#"
                   class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors
                          text-rose-100 hover:bg-white/10">
                    <span class="material-icons-outlined text-xl">person</span>
                    <span x-show="sidebarOpen" x-transition class="whitespace-nowrap">
                        <div class="flex flex-col leading-tight">
                            <span class="font-medium truncate">
                                {{ Auth::user()->name }}
                            </span>
                            <span class="text-xs text-rose-300 truncate font-light">
                                {{ Auth::user()->email }}
                            </span>
                        </div>
                    </span>
                </a>
            </li>


            <!-- User Section -->
            <li class="mt-auto border-t border-rose-700/50 bg-rose-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-colors
                        text-rose-100 hover:bg-white/10 hover:text-white">
                        <span class="material-icons-outlined text-xl">logout</span>
                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap">Log Out</span>
                    </a>
                </form>
            </li>
        </ul>
    </nav>

    <!-- User Section -->
    {{-- <div class="p-4 border-t border-rose-700/50 shrink-0 bg-rose-800">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
                <span class="material-icons-outlined text-rose-200">person</span>
            </div>
            <div x-show="sidebarOpen" x-transition class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-rose-300 truncate font-light">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-rose-100 hover:bg-white/10 hover:text-white transition-all group border border-transparent hover:border-white/10">
                <span class="material-icons-outlined text-rose-300 group-hover:text-rose-200">logout</span>
                <span x-show="sidebarOpen" x-transition class="whitespace-nowrap text-sm font-medium">Log Out</span>
            </button>
        </form>
    </div> --}}

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</aside>
