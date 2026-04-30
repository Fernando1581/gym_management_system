@extends('dashboard')

@section('dashboard-content')
<div class="flex items-center justify-center min-h-[80vh]">
    <div class="w-full max-w-lg">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-[#252424] mb-2">Add New Member</h1>
            <p class="text-gray-600">Create a new member account</p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100">
            <form action="{{ route('members.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none text-sm">
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex gap-3 pt-4">
                    <a href="{{ route('members.index') }}" class="flex-1 text-center px-6 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all duration-300 text-sm">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 px-6 py-2.5 bg-[#F7C548] hover:bg-[#e6b53a] text-[#252424] font-semibold rounded-lg transition-all duration-300 text-sm shadow-lg">
                        Add Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection