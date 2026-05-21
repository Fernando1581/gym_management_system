@extends('dashboard')

@section('dashboard-content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100 mt-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#252424]">Add New Equipment</h2>
        <p class="text-gray-600 text-sm mt-1">Enter the details of the new equipment below.</p>
    </div>
    
    <form action="{{ route('equipments.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Equipment Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="amount">Amount / Quantity</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="date_added">Date Added</label>
                <input type="date" name="date_added" id="date_added" value="{{ old('date_added') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('date_added')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="flex justify-end items-center gap-4 pt-4 border-t border-gray-100">
            <a href="{{ route('equipments.index') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900 font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-[#F7C548] text-[#252424] px-6 py-2.5 rounded-lg font-bold hover:bg-[#e6b53a] transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Save Equipment
            </button>
        </div>
    </form>
</div>
@endsection