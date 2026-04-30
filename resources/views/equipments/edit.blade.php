@extends('dashboard')

@section('dashboard-content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-[#252424] mb-2">Edit Equipment</h1>
        <p class="text-gray-600">Update status for {{ $equipment->name }}</p>
    </div>

    <form action="{{ route('equipments.update', $equipment->id) }}" method="POST" class="bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Equipment Name</label>
            <input type="text" name="name" value="{{ $equipment->name }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Amount (Quantity)</label>
            <input type="number" name="amount" value="{{ $equipment->amount }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-[#F7C548] text-[#252424] font-bold py-3 rounded-lg hover:bg-[#e6b53a] transition-all">Update Stock</button>
            <a href="{{ route('equipments.index') }}" class="flex-1 bg-gray-100 text-gray-700 font-bold py-3 rounded-lg text-center hover:bg-gray-200 transition-all">Cancel</a>
        </div>
    </form>
</div>
@endsection