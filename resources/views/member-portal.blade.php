<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Portal - Fit & Commit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <nav class="bg-[#252424]/95 backdrop-blur-sm shadow-md fixed w-full top-0 z-50 border-b border-[#F7C548]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <img src="{{ asset('images/logo text.png') }}" alt="Fit & Commit" class="h-12 w-auto">
                </div>

                <div class="hidden md:flex items-center gap-3">  
                    <form action="{{ route('member.logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="button" onclick="confirmLogout()" class="flex items-center gap-2 px-3 py-2 text-white hover:text-[#F7C548] rounded-lg transition-all duration-300 text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>

                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-white hover:text-[#F7C548] transition-colors">
                        <svg id="menu-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="close-icon" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-[#252424] border-t border-[#F7C548]/20">
            <div class="px-4 pt-2 pb-4 space-y-3">
                <form action="{{ route('member.logout') }}" method="POST" onsubmit="return confirm('Are you sure you want to logout?')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 w-full text-left text-white hover:text-[#F7C548] transition-colors py-2 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-bold text-[#252424] mb-1">Hello, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
                    <p class="text-gray-600">Here is what's happening with your membership.</p>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-xs text-gray-500 uppercase font-bold tracking-widest">Today's Date</p>
                    <p class="text-sm font-semibold text-[#252424]">{{ now()->format('M d, Y') }}</p>
                </div>
            </div>

            @php
                $memberRecord = \App\Models\Member::where('email', auth()->user()->email)->first();
                $latestPlan = null;
                
                if ($memberRecord) {
                    $latestPlan = \App\Models\MemberPlan::where('member_id', $memberRecord->id)
                                    ->latest()
                                    ->first();
                }
                
                $status = $latestPlan->status ?? 'Pending';
                $dueDate = $latestPlan->due_date ?? null;
                $isExpired = $dueDate && \Carbon\Carbon::parse($dueDate)->isPast();
                $plan = $latestPlan->membership_plan ?? null;
                $startDate = $latestPlan ? $latestPlan->created_at : null;
            @endphp

            <div class="bg-gradient-to-br from-[#252424] to-[#3a3a3a] rounded-2xl shadow-xl overflow-hidden mb-8 border-b-4 border-[#F7C548]">
                <div class="p-6 sm:p-8 pb-6">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <p class="text-[#F7C548] text-xs uppercase font-bold tracking-widest mb-1">Current Membership</p>
                            <h3 class="text-4xl font-black text-white italic tracking-tight">
                                {{ $plan ?? 'NO PLAN' }}
                            </h3>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md px-4 py-2 rounded-lg border border-white/10 text-center">
                            <p class="text-white text-xs font-medium opacity-70 uppercase">Status</p>
                            <p class="text-sm font-bold {{ $status === 'Active' && !$isExpired ? 'text-green-400' : 'text-red-400' }}">
                                {{ strtoupper($isExpired ? 'Expired' : $status) }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-1">Member ID</p>
                            <p class="text-white font-mono font-bold">
                                {{ $memberRecord ? 'MEM-' . $memberRecord->id : (auth()->user()->member_id ?? 'N/A') }}
                            </p>
                        </div>
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-1">Plan</p>
                            <p class="text-white font-bold">{{ $plan ?? 'No Plan' }}</p>
                        </div>
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-1">Started</p>
                            <p class="text-white font-bold">
                                {{ $startDate ? $startDate->format('M d, Y') : 'N/A' }}
                            </p>
                        </div>
                        <div class="bg-white/5 rounded-xl p-4 border border-white/5">
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-1">Due Date</p>
                            <p class="text-white font-bold">{{ $dueDate ? \Carbon\Carbon::parse($dueDate)->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Details -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h4 class="text-sm font-black uppercase tracking-widest text-[#252424] mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-[#F7C548] rounded-full"></span>
                    Account Details
                </h4>
                <div class="space-y-4">
                    <div class="flex justify-between border-b border-gray-50 pb-2">
                        <span class="text-gray-500 text-sm">Full Name</span>
                        <span class="text-[#252424] font-semibold text-sm">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-2">
                        <span class="text-gray-500 text-sm">Email</span>
                        <span class="text-[#252424] font-semibold text-sm">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="flex justify-between border-b border-gray-50 pb-2">
                        <span class="text-gray-500 text-sm">Phone</span>
                        <span class="text-[#252424] font-semibold text-sm">{{ auth()->user()->phone ?? $memberRecord->phone_number ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });

        function confirmLogout() {
            if (confirm('Are you sure you want to logout?')) {
                document.getElementById('logout-form').submit();
            }
        }
    </script>
</body>
</html>