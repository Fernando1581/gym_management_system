@extends('dashboard')

@section('dashboard-content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100 mt-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-[#252424]">Add New Trainer</h2>
        <p class="text-gray-600 text-sm mt-1">Enter the details of the new trainer below.</p>
    </div>
    
    <form action="{{ route('trainers.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="first_name">First Name</label>
                <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('first_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="last_name">Last Name</label>
                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('last_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="phone_number">Phone Number</label>
                <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('phone_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="specialty">Specialty</label>
            <input type="text" name="specialty" id="specialty" value="{{ old('specialty') }}" placeholder="e.g. Weightlifting, Yoga, Boxing" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent transition-all" required>
            @error('specialty')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-end items-center gap-4 pt-4 border-t border-gray-100">
            <a href="{{ route('trainers.index') }}" class="px-6 py-2 text-gray-600 hover:text-gray-900 font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="bg-[#F7C548] text-[#252424] px-6 py-2.5 rounded-lg font-bold hover:bg-[#e6b53a] transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                Save Trainer
            </button>
        </div>
    </form>
</div>
@endsection