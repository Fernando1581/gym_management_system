@extends('dashboard')

@section('dashboard-content')
<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-[#252424] mb-2">Dashboard Overview</h1>
        <p class="text-gray-600">Welcome back! Here's what's happening today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Members -->
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-[#F7C548]/30 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-gradient-to-br from-[#F7C548]/20 to-[#F7C548]/5 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F7C548" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-600 text-sm font-medium mb-1">Total Members</h3>
            <p class="text-3xl font-bold text-[#252424] text-right">{{ $totalMembers }}</p>
        </div>

        <!-- Total Trainers -->
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-[#F7C548]/30 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-gradient-to-br from-[#F7C548]/20 to-[#F7C548]/5 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F7C548" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-600 text-sm font-medium mb-1">Total Trainers</h3>
            <p class="text-3xl font-bold text-[#252424] text-right">{{ $totalTrainers }}</p>
        </div>

        <!-- Equipments -->
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-[#F7C548]/30 transform hover:-translate-y-1">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-gradient-to-br from-[#F7C548]/20 to-[#F7C548]/5 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#F7C548" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6.5 6.5 11 11"/><path d="m21 21-1-1"/><path d="m3 3 1 1"/><path d="m18 22 4-4"/><path d="m2 6 4-4"/><path d="m3 10 7-7"/><path d="m14 21 7-7"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-600 text-sm font-medium mb-1">Equipments</h3>
            <p class="text-3xl font-bold text-[#252424] text-right">{{ $totalEquipments }}</p>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        <div class="flex items-center gap-2 mb-6">
            <div class="p-2 bg-[#F7C548]/10 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F7C548" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-[#252424]">Recent Activity</h2>
        </div>
        
        <div class="space-y-3">
            @forelse($activities as $activity)
                <div class="flex items-center justify-between py-3 px-4 rounded-lg hover:bg-gray-50 transition-colors duration-200 border-b border-gray-100 last:border-0">
                    <div class="flex items-center gap-3">
                        @if($activity['type'] === 'member')
                            <div class="w-2.5 h-2.5 bg-green-500 rounded-full flex-shrink-0"></div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['name'] }}</p>
                            </div>
                        @elseif($activity['type'] === 'trainer')
                            <div class="w-2.5 h-2.5 bg-blue-500 rounded-full flex-shrink-0"></div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['name'] }} - {{ $activity['detail'] }}</p>
                            </div>
                        @else
                            <div class="w-2.5 h-2.5 bg-orange-500 rounded-full flex-shrink-0"></div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['name'] }} ({{ $activity['detail'] }})</p>
                            </div>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400 font-medium whitespace-nowrap">{{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}</span>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p class="text-sm">No recent activity yet.</p>
                </div>
            @endforelse
        </div>
        
        @if($activities->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
</div>
@endsection