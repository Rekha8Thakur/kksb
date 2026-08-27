<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Under Maintenance | KKSB Studios</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=1" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.png') }}?v=1" sizes="192x192" type="image/png">
</head>
<body class="bg-[#0B0B0B] text-white min-h-screen flex flex-col justify-between p-6 sm:p-12 font-sans antialiased selection:bg-[#FF6A00] selection:text-white">

    <!-- Top: Logo -->
    <div class="flex items-center justify-center lg:justify-start">
        <img src="{{ asset('images/logo.png') }}" alt="KKSB Studios Logo" class="h-10 sm:h-12 w-auto object-contain">
    </div>

    <!-- Center: Content -->
    <div class="max-w-2xl mx-auto text-center space-y-8 my-auto py-12">
        <!-- Animated Icon Container -->
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-zinc-900 border border-zinc-800 shadow-inner relative group overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-[#FF6A00]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <!-- Wrench / Tool Icon using standard SVG or simple path -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-[#FF6A00] animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A1.5 1.5 0 1019.4 18.85l-5.83-5.83M11.42 15.17a3 3 0 11-4.24-4.24m4.24 4.24a3 3 0 002-2M11.42 15.17L12 14.5M7.18 10.93L1.5 5.25A1.5 1.5 0 013.65 3.1l5.68 5.68M7.18 10.93L7.75 11.5M12 14.5c.07-.1.15-.2.22-.3M12 14.5l5.25-5.25A2.23 2.23 0 0120.25 6a2.25 2.25 0 01-2.23 2.25c-.53 0-1.01-.18-1.4-.49L12.4 12.2a3 3 0 00-.4 2M12.22 14.2a3 3 0 00.38-.4m-.38.4L12 14.5M12 14.5L6.75 9.25a2.23 2.23 0 00-3.03.02 2.25 2.25 0 00.02 3.18L9 17.75a3 3 0 003-3.25z" />
            </svg>
        </div>

        <div class="space-y-4">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight bg-gradient-to-r from-white via-white to-zinc-400 bg-clip-text text-transparent">
                Currently at Service
            </h1>
            <p class="text-zinc-400 text-base sm:text-lg font-light leading-relaxed max-w-lg mx-auto">
                We are currently performing scheduled maintenance to upgrade your experience. We will be back shortly with exciting new updates!
            </p>
        </div>

        <!-- Social Media Links (if configured in settings) -->
        <div class="flex items-center justify-center gap-4 pt-4">
            @if($instagram = App\Models\Setting::get('social_instagram'))
                <a href="{{ $instagram }}" target="_blank" class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-zinc-700 hover:bg-zinc-800 transition duration-300 text-zinc-400 hover:text-white" title="Instagram">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
            @endif

            @if($youtube = App\Models\Setting::get('social_youtube'))
                <a href="{{ $youtube }}" target="_blank" class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-zinc-700 hover:bg-zinc-800 transition duration-300 text-zinc-400 hover:text-white" title="YouTube">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"></path>
                        <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon>
                    </svg>
                </a>
            @endif

            @if($linkedin = App\Models\Setting::get('social_linkedin'))
                <a href="{{ $linkedin }}" target="_blank" class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-zinc-700 hover:bg-zinc-800 transition duration-300 text-zinc-400 hover:text-white" title="LinkedIn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </a>
            @endif

            @if($facebook = App\Models\Setting::get('social_facebook'))
                <a href="{{ $facebook }}" target="_blank" class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-zinc-700 hover:bg-zinc-800 transition duration-300 text-zinc-400 hover:text-white" title="Facebook">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>
            @endif
        </div>
    </div>

    <!-- Bottom: Footer -->
    <div class="text-center text-xs text-zinc-600 tracking-wider uppercase">
        <p>&copy; {{ date('Y') }} {{ App\Models\Setting::get('site_name', 'KKSB Studios') }}. All rights reserved.</p>
    </div>

</body>
</html>
