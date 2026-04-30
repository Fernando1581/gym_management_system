@extends('layout')

@section('title', 'Dashboard - Fit & Commit')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Top Navbar -->
    <nav class="fixed top-0 left-0 right-0 bg-[#252424] shadow-md z-50 border-b border-[#F7C548]">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-md text-white hover:bg-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
                        </svg>
                    </button>
                    <img src="{{ asset('images/logo text.png') }}" alt="Fit & Commit" class="h-12">
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-2 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span class="hidden sm:inline font-medium">Manager</span>
                    </div>
                    
                    <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="button" onclick="confirmLogout()" class="flex items-center gap-2 px-3 py-2 text-white hover:text-[#F7C548] rounded-lg transition-all duration-300 text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex pt-16 min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out w-64 bg-white shadow-2xl z-40 mt-16 lg:mt-0 h-[calc(100vh-4rem)] lg:h-auto lg:min-h-[calc(100vh-4rem)]">
            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#F7C548] to-[#e6b53a] text-[#252424] font-semibold shadow-lg transform scale-105' : 'text-gray-700 hover:bg-gray-100 hover:scale-105' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('trainers.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('trainers.*') ? 'bg-gradient-to-r from-[#F7C548] to-[#e6b53a] text-[#252424] font-semibold shadow-lg transform scale-105' : 'text-gray-700 hover:bg-gray-100 hover:scale-105' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Trainers</span>
                </a>
                <a href="{{ route('members.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('members.*') ? 'bg-gradient-to-r from-[#F7C548] to-[#e6b53a] text-[#252424] font-semibold shadow-lg transform scale-105' : 'text-gray-700 hover:bg-gray-100 hover:scale-105' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Members</span>
                </a>
                <a href="{{ route('equipments.index') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('equipments.*') ? 'bg-gradient-to-r from-[#F7C548] to-[#e6b53a] text-[#252424] font-semibold shadow-lg transform scale-105' : 'text-gray-700 hover:bg-gray-100 hover:scale-105' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6.5 6.5 11 11"/><path d="m21 21-1-1"/><path d="m3 3 1 1"/><path d="m18 22 4-4"/><path d="m2 6 4-4"/><path d="m3 10 7-7"/><path d="m14 21 7-7"/>
                    </svg>
                    <span>Equipments</span>
                </a>
            </nav>
        </aside>

        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden mt-16 hidden"></div>

        <main class="flex-1 p-6 lg:p-8">
            @yield('dashboard-content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        sidebarOverlay.classList.toggle('hidden');
    }

    document.getElementById('sidebarOverlay')?.addEventListener('click', () => {
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
    });

    function confirmLogout() {
        if (confirm('Are you sure you want to logout?')) {
            document.getElementById('logout-form').submit();
        }
    }
</script>
@endsection