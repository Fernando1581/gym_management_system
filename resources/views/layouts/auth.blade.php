<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fit & Commit')</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Roboto', sans-serif; }</style>
</head>
<body class="bg-gray-50">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#252424]/95 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo text.png') }}" alt="Fit & Commit" class="h-8 w-auto">
                    </a>
                </div>

                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-white hover:text-[#F7C548] transition-colors duration-300 font-medium text-sm sm:text-base">
                        Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="h-16"></div>

    @yield('content')

</body>
</html>