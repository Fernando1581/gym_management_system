<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration - Fit & Commit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Navbar -->
    <nav class="bg-[#252424]/95 backdrop-blur-sm shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-12">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <img src="{{ asset('images/logo text.png') }}" alt="Fit & Commit" class="h-8 w-auto">
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm">
                        Home
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-white hover:text-[#F7C548] transition-colors">
                        <svg id="menu-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="close-icon" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden bg-[#252424] border-t border-[#F7C548]/20">
            <div class="px-4 pt-2 pb-4 space-y-3">
                <a href="/" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2">
                    Home
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Registration Section -->
    <div class="min-h-screen relative flex items-center justify-center pt-14 pb-8 px-4 sm:px-6 lg:px-8">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/Gym background.png') }}" alt="Gym Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-[#252424]/70"></div>
        </div>

        <!-- Registration Form -->
        <div class="relative z-10 w-full max-w-sm">
            <div class="bg-white rounded-2xl shadow-2xl p-8 w-full border border-gray-100 backdrop-blur-sm">
                <div class="mb-6 text-center">
                    <div class="inline-block p-2 bg-[#F7C548]/10 rounded-full mb-3">
                        <svg class="w-6 h-6 text-[#F7C548]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-[#252424] mb-1">Member Registration</h2>
                    <p class="text-gray-500 text-xs">Create your account to access the portal</p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200">
                        <ul class="list-disc list-inside text-xs text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="Levi"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Filisilda"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+63 XXX..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                    </div>

                    <hr class="border-gray-100 my-2">

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Create Password</label>
                        <input type="password" name="password" required placeholder="Password"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required placeholder="Password"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F7C548] outline-none text-sm">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-[#F7C548] hover:bg-[#e6b53a] text-[#252424] font-bold py-3 rounded-lg transition-all shadow-lg hover:scale-[1.02] active:scale-[0.98]">
                            Register & Access Portal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>
</body>
</html>
