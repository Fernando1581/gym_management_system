@extends('layouts.auth')

@section('title', 'Manager Login - Fit & Commit')
@section('content')
<div class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="flex items-center justify-center" style="min-height: calc(100vh - 64px);">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-center">
                <div class="lg:col-span-3 w-full hidden lg:block">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl h-[600px] transform hover:scale-[1.02] transition-transform duration-300">
                        <img 
                            src="{{ asset('images/Gym background.png') }}" 
                            alt="Gym Background"
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute inset-0 bg-gradient-to-br from-[#252424]/60 via-[#252424]/40 to-transparent"></div>
                        <div class="absolute bottom-8 left-8 right-8">
                            <h3 class="text-3xl font-bold text-white mb-2">Welcome Back!</h3>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 w-full flex justify-center lg:justify-start">
                    <div class="bg-white rounded-2xl shadow-xl p-10 w-full max-w-md border border-gray-100 backdrop-blur-sm">
                        <div class="mb-10 text-center">
                            <div class="inline-block p-3 bg-[#F7C548]/10 rounded-full mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#F7C548" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-[#252424] mb-2">
                                Login
                            </h2>
                            <p class="text-gray-500 text-sm">Enter your credentials to access the dashboard</p>
                        </div>

                        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail">
                                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    </div>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        required
                                        placeholder="you@example.com"
                                        value="{{ old('email') }}"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent text-sm transition-all duration-200 hover:border-gray-400 @error('email') border-red-500 @enderror"
                                    />
                                </div>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock">
                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </div>
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        required
                                        placeholder="••••••••"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#F7C548] focus:border-transparent text-sm transition-all duration-200 hover:border-gray-400 @error('password') border-red-500 @enderror"
                                    />
                                </div>
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @if(session('error'))
                                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="pt-4">
                                <button 
                                    type="submit"
                                    class="w-full bg-[#F7C548] hover:bg-[#e6b53a] text-[#252424] font-semibold py-3.5 px-6 rounded-lg transition-all duration-300 text-sm shadow-lg hover:shadow-xl transform hover:scale-[1.02] active:scale-[0.98]"
                                >
                                    Sign In
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection