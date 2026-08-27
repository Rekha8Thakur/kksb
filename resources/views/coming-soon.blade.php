<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coming Soon | KKSB Studios</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=1" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.png') }}?v=1" sizes="192x192" type="image/png">

    <style>
        .font-serif-coming {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .font-sans-soon {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-black text-white min-h-screen font-sans antialiased selection:bg-[#7A9A95] selection:text-black">

    <div class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-12">
        
        <!-- Left Side: Content -->
        <div class="lg:col-span-5 flex flex-col justify-between p-8 sm:p-12 lg:p-16 bg-[#070707] relative z-10 min-h-[60vh] lg:min-h-screen">
            <!-- Top: Logo -->
            <div class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="KKSB Studios Logo" class="h-10 sm:h-12 w-auto object-contain">
            </div>

            <!-- Middle: Coming Soon Content -->
            <div class="my-auto py-12 space-y-8 max-w-md">
                <div class="space-y-2">
                    <h1 class="text-[55px] sm:text-[70px] lg:text-[80px] leading-none font-normal tracking-wide uppercase font-serif-coming text-white block">
                        COMING
                    </h1>
                    <span class="text-[55px] sm:text-[70px] lg:text-[80px] leading-none font-extrabold tracking-wide uppercase font-sans-soon block text-[#7A9A95]">
                        SOON
                    </span>
                </div>

                <!-- Thin Divider line matching the image -->
                <div class="w-24 border-t border-[#7A9A95]/30"></div>

                <div class="space-y-3">
                    <p class="text-sm sm:text-base font-semibold tracking-[0.25em] text-white/95 uppercase font-sans-soon">
                        CAPTURING STORIES. CREATING IMPACT.
                    </p>
                    <p class="text-xs sm:text-sm font-semibold tracking-[0.15em] text-[#7A9A95]/90 uppercase font-sans-soon">
                        OUR WEBSITE IS LAUNCHING SOON
                    </p>
                </div>
            </div>

            <!-- Bottom: Footer / Contact info -->
            <div class="text-[10px] sm:text-xs text-zinc-500 font-medium tracking-wider uppercase space-y-1 mt-auto pt-6">
                <p>&copy; {{ date('Y') }} {{ App\Models\Setting::get('site_name', 'KKSB Studios') }}. All rights reserved.</p>
                @if($email = App\Models\Setting::get('contact_email'))
                    <p class="text-[#7A9A95] lowercase tracking-normal font-sans-soon"><a href="mailto:{{ $email }}" class="hover:text-white transition duration-200">{{ $email }}</a></p>
                @endif
            </div>
        </div>

        <!-- Right Side: Cinematic Image -->
        <div class="lg:col-span-7 relative min-h-[40vh] lg:min-h-screen w-full bg-zinc-950 overflow-hidden order-first lg:order-last">
            <!-- Background Image -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/coming_soon_camera.jpg') }}');"></div>
            <!-- Soft Gradient Overlay to blend with the left panel -->
            <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-black via-black/40 to-transparent"></div>
        </div>

    </div>

</body>
</html>
