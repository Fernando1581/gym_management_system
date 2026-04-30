@extends('dashboard')

@section('dashboard-content')
<div>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-[#252424] mb-2">Members</h1>
            <p class="text-gray-600">Manage gym members and memberships</p>
        </div>
        <a href="{{ route('members.create') }}" class="bg-gradient-to-r from-[#F7C548] to-[#e6b53a] hover:from-[#e6b53a] hover:to-[#F7C548] text-[#252424] px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
            + Add Member
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-[#F7C548]/20">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Member ID</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone Number</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Membership Plan</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Due Date</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($members as $member)
                        @php
                            $latestPlan = \App\Models\MemberPlan::where('member_id', $member->id)->latest()->first();
                        @endphp
                        <tr class="hover:bg-gradient-to-r hover:from-[#F7C548]/5 hover:to-transparent transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="font-semibold text-gray-900">MEM-{{ $member->id }}</div>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="font-semibold text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</div>
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                                {{ $member->phone_number ?? 'N/A' }}
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                                {{ $member->email }}
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="font-semibold text-gray-900">{{ $latestPlan->membership_plan ?? 'No Plan' }}</span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">
                                {{ $latestPlan && $latestPlan->due_date ? \Carbon\Carbon::parse($latestPlan->due_date)->format('M d, Y') : 'N/A' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @php
                                    $planStatus = $latestPlan->status ?? 'Pending';
                                    $planDueDate = $latestPlan->due_date ?? null;
                                    $isActive = $planStatus === 'Active' && $planDueDate && \Carbon\Carbon::parse($planDueDate)->isFuture();
                                @endphp
                                @if($isActive)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">Active</span>
                                @elseif($planDueDate && \Carbon\Carbon::parse($planDueDate)->isPast())
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">Expired</span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">{{ $planStatus }}</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('members.edit', $member->id) }}" class="text-[#F7C548] hover:text-[#e6b53a] font-semibold mr-4 transition-colors">Edit</a>
                                <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this member?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-semibold transition-colors">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">No members have registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $members->links() }}
            </div>
        </div>
    </div>
</div>
@endsection