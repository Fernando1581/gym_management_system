@extends('dashboard')

@section('dashboard-content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-[#252424] mb-2">Edit Trainer</h1>
        <p class="text-gray-600">Modify details for {{ $trainer->first_name }}</p>
    </div>

    <form action="{{ route('trainers.update', $trainer->id) }}" method="POST" class="bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                <input type="text" name="first_name" value="{{ $trainer->first_name }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                <input type="text" name="last_name" value="{{ $trainer->last_name }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ $trainer->email }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Specialty</label>
            <input type="text" name="specialty" value="{{ $trainer->specialty }}" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-[#F7C548] outline-none">
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-[#F7C548] text-[#252424] font-bold py-3 rounded-lg hover:bg-[#e6b53a] transition-all">Save Changes</button>
            <a href="{{ route('trainers.index') }}" class="flex-1 bg-gray-100 text-gray-700 font-bold py-3 rounded-lg text-center hover:bg-gray-200 transition-all">Cancel</a>
        </div>
    </form>
</div>
@endsection