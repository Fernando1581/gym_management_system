@extends('dashboard')

@section('dashboard-content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
    <h2 class="text-2xl font-bold text-[#252424] mb-6">Add New Equipment</h2>
    
    <form action="{{ route('equipments.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Equipment Name</label>
            <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-[#F7C548]" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Amount / Quantity</label>
            <input type="number" name="amount" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-[#F7C548]" required>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Date Added</label>
            <input type="date" name="date_added" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-[#F7C548]" required>
        </div>
        
        <div class="flex justify-end gap-4">
            <a href="{{ route('equipments.index') }}" class="px-6 py-2 text-gray-600 hover:text-gray-800 font-semibold">Cancel</a>
            <button type="submit" class="bg-[#F7C548] text-[#252424] px-6 py-2 rounded-lg font-bold hover:bg-[#e6b53a] transition-colors">Save Equipment</button>
        </div>
    </form>
</div>
@endsection