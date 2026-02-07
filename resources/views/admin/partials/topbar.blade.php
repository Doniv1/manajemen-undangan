<!-- Top Navigation Bar -->
<header class="sticky top-0 z-30 bg-white border-b border-gray-200">
    <div class="flex items-center justify-between h-16 px-4 lg:px-6">
        <!-- Left: Mobile menu button -->
        <div class="flex items-center gap-4">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                <span class="material-icons-outlined">menu</span>
            </button>
            
            <!-- Breadcrumb or Title -->
            <div class="hidden sm:block">
                <h2 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h2>
            </div>
        </div>

        <!-- Right: Actions -->
        <div class="flex items-center gap-2">
            <!-- Preview Button -->
            @if(Auth::user()->invitations()->exists())
            <a href="{{ route('invitation.show', Auth::user()->invitations()->first()->slug ?? 'preview') }}" 
               target="_blank"
               class="hidden sm:flex items-center gap-2 px-4 py-2 text-sm font-medium text-rose-600 bg-rose-50 rounded-lg hover:bg-rose-100 transition-colors">
                <span class="material-icons-outlined text-lg">visibility</span>
                <span>Preview</span>
            </a>
            @endif

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-red-600 transition-colors" title="Keluar">
                    <span class="material-icons-outlined">logout</span>
                </button>
            </form>
        </div>
    </div>
</header>
