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

        /* 1. Ken Burns Backdrop Animation (Desktop Only) */
        @keyframes kenburns {
            0% {
                transform: scale(1.1) translate(0, 0);
            }
            100% {
                transform: scale(1.22) translate(15px, -8px);
            }
        }
        .animate-kenburns {
            animation: kenburns 35s ease-out infinite alternate;
        }

        /* 2. Fade In Up Stagger Animations (Desktop Only) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .reveal-item {
            opacity: 0;
            animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .delay-logo { animation-delay: 150ms; }
        .delay-coming { animation-delay: 350ms; }
        .delay-soon { animation-delay: 500ms; }
        .delay-divider { animation-delay: 650ms; }
        .delay-tagline { animation-delay: 800ms; }
        .delay-badge { animation-delay: 950ms; }
        .delay-footer { animation-delay: 1100ms; }

        /* Disable stagger entrance slide animations on mobile view */
        @media (max-width: 640px) {
            .reveal-item {
                opacity: 1 !important;
                animation: none !important;
            }
        }

        /* 3. Pulsating Blink Glow Animation for SOON text */
        @keyframes pulsateBlink {
            0%, 100% {
                opacity: 0.35;
                text-shadow: 0 0 10px rgba(255, 106, 0, 0.15);
            }
            50% {
                opacity: 1;
                text-shadow: 0 0 35px rgba(255, 106, 0, 0.75), 0 0 60px rgba(255, 106, 0, 0.4);
            }
        }
        .animate-pulsate-blink {
            animation: pulsateBlink 2.2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-black text-white min-h-screen font-sans antialiased relative overflow-y-auto selection:bg-[#FF6A00] selection:text-white">

    <!-- Fullscreen Photographic Background (Hidden on mobile) -->
    <div class="hidden sm:block absolute inset-0 bg-cover bg-center z-0 scale-110 filter brightness-[0.55] blur-md animate-kenburns" 
         style="background-image: url('{{ asset('images/coming_soon_camera.jpg') }}');"></div>

    <!-- Deep Ambient Glow & Radial Vignette Overlay (Hidden on mobile) -->
    <div class="hidden sm:block absolute inset-0 bg-radial-gradient z-1 pointer-events-none" 
         style="background: radial-gradient(circle at center, rgba(7,7,7,0.3) 0%, rgba(0,0,0,0.96) 100%);"></div>

    <!-- Pulsing Orange Ambient Light behind the card (Hidden on mobile) -->
    <div class="hidden sm:block absolute w-[500px] h-[500px] bg-[#FF6A00]/5 rounded-full blur-[140px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-1 pointer-events-none"></div>

    <!-- Scrollable Centering Wrapper -->
    <div class="min-h-screen w-full flex flex-col justify-center items-center p-4 sm:p-6 lg:p-8 relative z-10">

        <!-- Card Container (Renders flat on mobile, glassmorphic on desktop) -->
        <div class="w-full max-w-xl bg-transparent sm:bg-zinc-950/75 sm:backdrop-blur-xl sm:border sm:border-zinc-800/40 rounded-[32px] p-4 sm:p-12 lg:p-14 sm:shadow-[0_20px_50px_rgba(0,0,0,0.5),0_0_40px_rgba(255,106,0,0.06)] flex flex-col items-center text-center space-y-8">

            <!-- Top: Logo -->
            <div class="flex justify-center w-full reveal-item delay-logo">
                <img src="{{ asset('images/new_logo.png') }}" 
                     alt="KKSB Studios Logo" 
                     class="h-14 sm:h-16 w-auto object-contain brightness-0 invert opacity-95 hover:scale-105 transition-transform duration-300">
            </div>

            <!-- Middle: COMING SOON Text -->
            <div class="space-y-3 w-full">
                <h1 class="text-5xl sm:text-6xl font-normal tracking-wide uppercase font-serif-coming text-white reveal-item delay-coming">
                    COMING
                </h1>
                <div class="reveal-item delay-soon">
                    <span class="text-5xl sm:text-6xl font-extrabold tracking-[0.2em] uppercase font-sans-soon block text-[#FF6A00] pl-[0.2em] animate-pulsate-blink">
                        SOON
                    </span>
                </div>
            </div>

            <!-- Thin Glowing Divider Line -->
            <div class="w-24 h-[1px] bg-gradient-to-r from-transparent via-[#FF6A00]/50 to-transparent reveal-item delay-divider"></div>

            <!-- Taglines & Info -->
            <div class="space-y-4 max-w-sm">
                <p class="text-xs sm:text-sm font-bold tracking-[0.3em] text-white/90 uppercase font-sans-soon leading-relaxed reveal-item delay-tagline">
                    CAPTURING STORIES.<br class="sm:hidden"> CREATING IMPACT.
                </p>
                <div class="inline-flex items-center space-x-2 bg-[#FF6A00]/10 border border-[#FF6A00]/20 rounded-full px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#FF6A00] font-sans-soon reveal-item delay-badge">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF6A00] animate-ping"></span>
                    <span>Our Website is Launching Soon</span>
                </div>
            </div>

            <!-- Bottom: Social Links & Contact -->
            <div class="space-y-6 pt-4 w-full border-t border-zinc-900 reveal-item delay-footer">
                <!-- Social Icons -->
                <div class="flex items-center justify-center gap-3">
                    @if($instagram = App\Models\Setting::get('social_instagram'))
                        <a href="{{ $instagram }}" target="_blank" class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-[#FF6A00]/40 hover:bg-[#FF6A00]/5 transition duration-300 text-zinc-400 hover:text-[#FF6A00]" title="Instagram">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                        </a>
                    @endif

                    @if($youtube = App\Models\Setting::get('social_youtube'))
                        <a href="{{ $youtube }}" target="_blank" class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-[#FF6A00]/40 hover:bg-[#FF6A00]/5 transition duration-300 text-zinc-400 hover:text-[#FF6A00]" title="YouTube">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.95 1.96C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"></path>
                                <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon>
                            </svg>
                        </a>
                    @endif

                    @if($linkedin = App\Models\Setting::get('social_linkedin'))
                        <a href="{{ $linkedin }}" target="_blank" class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-[#FF6A00]/40 hover:bg-[#FF6A00]/5 transition duration-300 text-zinc-400 hover:text-[#FF6A00]" title="LinkedIn">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                <rect x="2" y="9" width="4" height="12"></rect>
                                <circle cx="4" cy="4" r="2"></circle>
                            </svg>
                        </a>
                    @endif

                    @if($facebook = App\Models\Setting::get('social_facebook'))
                        <a href="{{ $facebook }}" target="_blank" class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center hover:border-[#FF6A00]/40 hover:bg-[#FF6A00]/5 transition duration-300 text-zinc-400 hover:text-[#FF6A00]" title="Facebook">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a>
                    @endif
                </div>

                <!-- Copyright and Contact -->
                <div class="text-[10px] sm:text-xs text-zinc-500 font-medium tracking-widest uppercase space-y-1.5">
                    <p>&copy; {{ date('Y') }} {{ App\Models\Setting::get('site_name', 'KKSB Studios') }}. All rights reserved.</p>
                    @if($email = App\Models\Setting::get('contact_email'))
                        <p class="lowercase tracking-normal text-zinc-450 font-sans-soon">
                            <a href="mailto:{{ $email }}" class="hover:text-[#FF6A00] transition duration-200">{{ $email }}</a>
                        </p>
                    @endif
                </div>
            </div>

        </div> <!-- End Card Container -->

    </div> <!-- End Scrollable Centering Wrapper -->

</body>
</html>
