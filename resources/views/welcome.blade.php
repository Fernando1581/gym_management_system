<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fit & Commit - Transform Your Body & Mind</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
        }
        
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .delay-200 {
            animation-delay: 0.2s;
        }
        
        .delay-400 {
            animation-delay: 0.4s;
        }
        
        .delay-600 {
            animation-delay: 0.6s;
        }
    </style>
</head>
<body class="bg-white">
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#252424]/95 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <img src="{{ asset('images/logo text.png') }}" alt="Fit & Commit" class="h-8 w-auto">
                </div>

                <!-- Desktop Navigation & Login Button - All on Left -->
                <div class="hidden md:flex items-center space-x-8 ml-auto">
                    <button onclick="scrollToSection('home')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm">
                        Home
                    </button>
                    <button onclick="scrollToSection('about')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm">
                        About
                    </button>
                    <button onclick="scrollToSection('services')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm">
                        Services
                    </button>
                    <button onclick="scrollToSection('contact')" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm">
                        Contact
                    </button>
                    <a href="{{ route('admin.login') }}" class="inline-block border border-[#F7C548] text-[#F7C548] px-5 py-1.5 rounded-md font-semibold text-sm hover:bg-[#F7C548] hover:text-[#252424] transition-all duration-300 text-center">
                        Login
                    </a>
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
                <button onclick="scrollToSection('home')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2 text-sm">
                    Home
                </button>
                <button onclick="scrollToSection('about')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2 text-sm">
                    About
                </button>
                <button onclick="scrollToSection('services')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2 text-sm">
                    Services
                </button>
                <button onclick="scrollToSection('contact')" class="block w-full text-left text-white hover:text-[#F7C548] transition-colors py-2 text-sm">
                    Contact
                </button>
                <a href="{{ route('admin.login') }}" class="block w-full border-2 border-[#F7C548] text-[#F7C548] px-6 py-2 rounded-md font-semibold hover:bg-[#F7C548] hover:text-[#252424] transition-all duration-300 mt-2 text-center">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/Gym background.png') }}" alt="Gym background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#252424]/90 via-[#252424]/70 to-transparent"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl opacity-0 animate-fade-in-up">
                <h1 class="text-4xl md:text-5xl font-black text-white mb-4 leading-tight opacity-0 animate-fade-in-up delay-200">
                    TRANSFORM YOUR
                    <span class="text-[#F7C548] block">BODY & MIND</span>
                </h1>
                
                <p class="text-base md:text-lg text-gray-300 mb-6 leading-relaxed opacity-0 animate-fade-in-up delay-400">
                    Join the ultimate fitness community and achieve your goals with expert trainers, 
                    state-of-the-art equipment, and personalized programs.
                </p>

                <div class="opacity-0 animate-fade-in-up delay-600">
                   <a href="{{ route('register.show') }}" class="inline-flex bg-[#F7C548] text-[#252424] px-8 py-3 rounded-md font-bold text-base hover:bg-[#F7C548]/90 transition-all duration-300 transform hover:scale-105 items-center gap-2">
                        Join Now
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-black text-[#252424] mb-3">
                    ABOUT <span class="text-[#F7C548]">FIT & COMMIT</span>
                </h2>
                <div class="w-24 h-1 bg-[#F7C548] mx-auto mb-4"></div>
            </div>

            <!-- Images Grid -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <!-- Image 1 with styled background -->
                <div class="relative">
                    <div class="absolute inset-0 bg-[#F7C548] rounded-2xl transform rotate-3"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/about me pic 1.png') }}" alt="Gym member training" class="w-full h-64 md:h-80 object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#252424]/60 to-transparent"></div>
                    </div>
                </div>

                <!-- Image 2 with styled background -->
                <div class="relative">
                    <div class="absolute inset-0 bg-[#F7C548] rounded-2xl transform rotate-3"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/about me pic 2.png') }}" alt="Gym member training" class="w-full h-64 md:h-80 object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#252424]/60 to-transparent"></div>
                    </div>
                </div>

                <!-- Image 3 with styled background -->
                <div class="relative">
                    <div class="absolute inset-0 bg-[#F7C548] rounded-2xl transform rotate-3"></div>
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/about me pic 3.png') }}" alt="Gym member training" class="w-full h-64 md:h-80 object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#252424]/60 to-transparent"></div>
                    </div>
                </div>
            </div>

            <!-- About Content -->
            <div class="max-w-4xl mx-auto text-center">
                <p class="text-base text-gray-700 leading-relaxed">
                    We built this gym for people who actually want to see progress. No distractions, no pressure just a space where you can focus on getting stronger and improving yourself.
                </p>
                <p class="text-base text-gray-700 mt-4 leading-relaxed">
                    Whether you're just starting out or already experienced, this is a place where you can train at your own pace and keep getting better every day. It's not about being perfect, it's about showing up and putting in the work.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-[#252424]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-black text-white mb-3">
                    OUR <span class="text-[#F7C548]">SERVICES</span>
                </h2>
                <div class="w-24 h-1 bg-[#F7C548] mx-auto mb-4"></div>
                <p class="text-base text-gray-300 max-w-3xl mx-auto">
                    Discover our comprehensive range of fitness services designed to help you 
                    reach your goals, no matter your fitness level.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- Service 1: Gym Access -->
                <div class="bg-white/5 backdrop-blur-sm border border-[#F7C548]/20 rounded-lg p-6 hover:bg-white/10 hover:border-[#F7C548]/50 transition-all duration-300 group text-center">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/dumbell icon.png') }}" alt="Gym Access" class="w-16 h-16 group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-xl font-bold text-[#F7C548] mb-3">Gym Access</h3>
                    <p class="text-sm text-[#F7C548] leading-relaxed">Full access to our state-of-the-art equipment and training facilities. Work out on your schedule with 24/7 availability.</p>
                </div>

                <!-- Service 2: Member Support -->
                <div class="bg-white/5 backdrop-blur-sm border border-[#F7C548]/20 rounded-lg p-6 hover:bg-white/10 hover:border-[#F7C548]/50 transition-all duration-300 group text-center">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/membership  icon.png') }}" alt="Member Support" class="w-16 h-16 group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-xl font-bold text-[#F7C548] mb-3">Member Support</h3>
                    <p class="text-sm text-[#F7C548] leading-relaxed">Dedicated support team ready to help you with any questions or concerns. We're here to ensure your fitness journey is smooth.</p>
                </div>

                <!-- Service 3: Personal Training -->
                <div class="bg-white/5 backdrop-blur-sm border border-[#F7C548]/20 rounded-lg p-6 hover:bg-white/10 hover:border-[#F7C548]/50 transition-all duration-300 group text-center">
                    <div class="flex justify-center mb-4">
                        <img src="{{ asset('images/trainer icon.png') }}" alt="Personal Training" class="w-16 h-16 group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="text-xl font-bold text-[#F7C548] mb-3">Personal Training</h3>
                    <p class="text-sm text-[#F7C548] leading-relaxed">One-on-one coaching from certified trainers who will create customized programs to help you achieve your specific goals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-black text-[#252424] mb-3">
                    GET IN <span class="text-[#F7C548]">TOUCH</span>
                </h2>
                <div class="w-24 h-1 bg-[#F7C548] mx-auto mb-4"></div>
                <p class="text-sm text-gray-600 max-w-2xl mx-auto">
                    Ready to start your fitness journey? Reach out to us and let's make it happen
                </p>
            </div>

            <!-- Contact Content -->
            <div class="max-w-5xl mx-auto">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <!-- Left: Contact Image -->
                    <div class="relative">
                        <div class="absolute inset-0 bg-[#F7C548] rounded-2xl transform rotate-3"></div>
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                            <img src="{{ asset('images/contact.png') }}" alt="Personal Training" class="w-full h-80 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#252424]/60 to-transparent"></div>
                        </div>
                    </div>

                    <!-- Right: Contact Info Cards -->
                    <div class="space-y-4">
                        <!-- Email Card -->
                        <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 border-[#F7C548]">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-[#F7C548]/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#F7C548]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Email Us</h3>
                                    <p class="text-base font-bold text-[#252424]">!!!!@gmail.com</p>
                                    <p class="text-xs text-gray-500 mt-1">We'll respond within 24 hours</p>
                                </div>
                            </div>
                        </div>

                        <!-- Phone Card -->
                        <div class="bg-white rounded-xl p-6 shadow-lg border-l-4 border-[#F7C548]">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-[#F7C548]/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#F7C548]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Call Us</h3>
                                    <p class="text-base font-bold text-[#252424]">+09XX XXX XXXX</p>
                                    <p class="text-xs text-gray-500 mt-1">Available Mon-Sat, 6AM - 10PM</p>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Message -->
                        <div class="bg-gradient-to-r from-[#252424] to-[#252424]/90 rounded-xl p-6 shadow-lg">
                            <p class="text-sm text-white leading-relaxed">
                                <span class="text-[#F7C548] font-bold">Ready to transform?</span> Our team is here to support you every step of the way. Let's achieve your fitness goals together!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#252424] text-white py-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-center gap-2">
                <!-- Logo -->
                <img src="{{ asset('images/small logo.png') }}" alt="Fit & Commit" class="h-6 w-auto">
                
                <!-- Copyright -->
                <p class="text-gray-400 text-xs">
                    &copy; 2026 Fit & Commit. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (menuButton && mobileMenu) {
            menuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }
        
        // Smooth scroll to sections
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth' });
                // Close mobile menu if open
                if (mobileMenu) {
                    mobileMenu.classList.add('hidden');
                }
            }
        }
    </script>
</body>
</html>