<nav class="fixed top-0 left-0 right-0 z-50 bg-[#252424]/95 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <img src="{{ asset('images/FIT_&_COMMIT_long_(1000_x_500_px)_(1).png') }}" alt="Fit & Commit" class="h-12 w-auto">
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex space-x-8">
                <button onclick="scrollToSection('home')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium">
                    Home
                </button>
                <button onclick="scrollToSection('about')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium">
                    About
                </button>
                <button onclick="scrollToSection('services')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium">
                    Services
                </button>
                <button onclick="scrollToSection('contact')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium">
                    Contact
                </button>
            </div>

            <!-- CTA Button -->
            <div class="hidden md:block">
                <button class="bg-[#F7C548] text-[#252424] px-6 py-2 rounded-md font-semibold hover:bg-[#F7C548]/90 transition-all duration-300 transform hover:scale-105">
                    Join Now
                </button>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white hover:text-[#F7C548] transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="hidden md:hidden bg-[#252424] border-t border-[#F7C548]/20">
        <div class="px-4 pt-2 pb-4 space-y-3">
            <button onclick="scrollToSection('home')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2">
                Home
            </button>
            <button onclick="scrollToSection('about')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2">
                About
            </button>
            <button onclick="scrollToSection('services')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2">
                Services
            </button>
            <button onclick="scrollToSection('contact')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2">
                Contact
            </button>
            <button class="w-full bg-[#F7C548] text-[#252424] px-6 py-2 rounded-md font-semibold hover:bg-[#F7C548]/90 transition-all duration-300 mt-2">
                Join Now
            </button>
        </div>
    </div>
</nav>
