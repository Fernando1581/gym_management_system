@extends('dashboard')

@section('dashboard-content')
<div>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-[#252424] mb-2">Trainers</h1>
            <p class="text-gray-600">Manage your gym trainers</p>
        </div>
        <a href="{{ route('trainers.create') }}" class="bg-gradient-to-r from-[#F7C548] to-[#e6b53a] hover:from-[#e6b53a] hover:to-[#F7C548] text-[#252424] px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
            + Add Trainer
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-[#F7C548]/20">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone Number</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Specialty</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($trainers ?? [] as $trainer)
                        <tr class="hover:bg-gradient-to-r hover:from-[#F7C548]/5 hover:to-transparent transition-all duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="font-semibold text-gray-900">{{ $trainer->first_name }} {{ $trainer->last_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">{{ $trainer->phone_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">{{ $trainer->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600">{{ $trainer->specialty }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('trainers.edit', $trainer->id) }}" class="text-[#F7C548] hover:text-[#e6b53a] font-semibold mr-4 transition-colors">Edit</a>
                                <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this trainer?')" class="text-red-600 hover:text-red-700 font-semibold transition-colors">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No trainers found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $trainers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection