<x-frontend-layout>
    @php
        if (!function_exists('getYoutubeEmbedUrl')) {
            function getYoutubeEmbedUrl($url) {
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
                $id = $match[1] ?? null;
                return $id ? "https://www.youtube.com/embed/{$id}?autoplay=1" : null;
            }
        }

        if (!function_exists('getYoutubeThumbnail')) {
            function getYoutubeThumbnail($url) {
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
                $id = $match[1] ?? null;
                return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
            }
        }

        if (!function_exists('getInstagramEmbedUrl')) {
            function getInstagramEmbedUrl($url) {
                preg_match('%(?:instagram\.com/(?:p|reel|tv)/)([^/?#&]+)%i', $url, $match);
                $shortcode = $match[1] ?? null;
                return $shortcode ? "https://www.instagram.com/reel/{$shortcode}/embed" : null;
            }
        }

        $categories = [
            'retail' => [
                'label' => 'Retail', 
                'text' => 'text-amber-500 dark:text-amber-400', 
                'bg' => 'bg-amber-500/10', 
                'border' => 'border-amber-500/20'
            ],
            'food_beverage' => [
                'label' => 'Food & Beverage', 
                'text' => 'text-rose-500 dark:text-rose-450', 
                'bg' => 'bg-rose-500/10', 
                'border' => 'border-rose-500/20'
            ],
            'hospitality' => [
                'label' => 'Hospitality', 
                'text' => 'text-emerald-500 dark:text-emerald-400', 
                'bg' => 'bg-emerald-500/10', 
                'border' => 'border-emerald-500/20'
            ],
            'healthcare' => [
                'label' => 'Healthcare', 
                'text' => 'text-blue-500 dark:text-blue-400', 
                'bg' => 'bg-blue-500/10', 
                'border' => 'border-blue-500/20'
            ],
            'real_estate' => [
                'label' => 'Real Estate', 
                'text' => 'text-indigo-500 dark:text-indigo-400', 
                'bg' => 'bg-indigo-500/10', 
                'border' => 'border-indigo-500/20'
            ],
            'products' => [
                'label' => 'Products', 
                'text' => 'text-purple-500 dark:text-purple-400', 
                'bg' => 'bg-purple-500/10', 
                'border' => 'border-purple-500/20'
            ],
        ];
    @endphp
    <!-- CSS Animations for Infinite Marquee & Parallax Optimization -->
    <style>
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 55s linear infinite;
        }
        @media (min-width: 1024px) and (hover: hover) {
            .animate-marquee:hover {
                animation-play-state: paused;
            }
        }
        @media (max-width: 1023px) {
            .animate-marquee {
                animation-play-state: running !important;
            }
        }
        [data-parallax-speed] {
            will-change: transform;
        }
        @media (min-width: 1024px) {
            .hero-outer-fullscreen {
                height: calc(100vh - 80px) !important;
            }
            .hero-fullscreen-frame {
                height: calc(100vh - 128px) !important;
            }
        }
        @media (max-width: 1023px) {
            .hero-outer-fullscreen {
                min-height: auto !important;
                height: auto !important;
            }
            .hero-fullscreen-frame {
                min-height: auto !important;
                height: auto !important;
            }
        }
        .hero-outer-fullscreen {
            min-height: calc(100vh - 80px);
        }
        .hero-fullscreen-frame {
            min-height: calc(100vh - 128px);
        }
    </style>

    <!-- Page Container -->
    <div class="relative overflow-hidden selection:bg-[#111111] selection:text-white" x-data="{
        activeEmbed: null,
        activePlatform: null,
        activeVideoSrc: null,
        activeVideoTitle: null,
        activeVideoPoster: null,
        scrollToShowreel() {
            const el = document.getElementById('showreel-section');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        },
        openMediaModal(src, platform, title = '', poster = '') {
            if (platform === 'html5') {
                this.activeVideoSrc = src;
                this.activeVideoPoster = poster;
                this.activeVideoTitle = title;
                this.activePlatform = 'html5';
                this.activeEmbed = null;
            } else {
                this.activeEmbed = src;
                this.activePlatform = platform;
                this.activeVideoSrc = null;
                this.activeVideoTitle = title;
                this.activeVideoPoster = null;
            }
        },
        closeMediaModal() {
            this.activeEmbed = null;
            this.activePlatform = null;
            this.activeVideoSrc = null;
            this.activeVideoTitle = null;
            this.activeVideoPoster = null;
        }
    }">

        <!-- HERO SECTION -->
        <section class="relative bg-white flex items-center overflow-hidden py-4 lg:py-6 hero-outer-fullscreen">
            <div class="max-w-[1440px] w-full mx-auto px-6 lg:px-[90px]">
                <div class="relative w-full bg-white border border-[#ECECEC] rounded-[32px] overflow-hidden shadow-[0_10px_30px_rgba(0,0,0,0.015)] p-6 sm:p-10 lg:p-16 flex items-center hero-fullscreen-frame">
                    <!-- Ambient Glow Effects -->
                    <div class="absolute top-0 right-1/4 w-[550px] h-[550px] bg-gradient-to-br from-[#FF6A00]/8 via-[#FF6A00]/3 to-transparent rounded-full blur-3xl pointer-events-none -z-10 animate-pulse"></div>
                    <div class="absolute bottom-0 left-10 w-[450px] h-[450px] bg-gradient-to-tr from-[#FF6A00]/5 to-transparent rounded-full blur-2xl pointer-events-none -z-10"></div>
                    
                    <!-- Floating Background Graphic Text -->
                    <div class="absolute top-8 left-1/2 -translate-x-1/2 text-[140px] md:text-[220px] font-black text-gray-900/[0.01] select-none pointer-events-none tracking-tighter uppercase whitespace-nowrap -z-10">
                        KKSB STUDIOS
                    </div>
 
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center w-full relative z-10">
                        <!-- Left Content (50%) -->
                        <div class="lg:col-span-6 space-y-5 md:space-y-6" data-aos="fade-up" data-aos-duration="1000">
                            <h1 class="text-3xl sm:text-4xl lg:text-[46px] xl:text-[52px] lg:leading-[1.12] font-extrabold tracking-tight">
                                <span class="text-[#111111]">We Build Brands</span> <span class="text-gray-400">That Grow & Inspire</span><span class="text-[#FF6A00]">.</span>
                            </h1>
                            <p class="text-[15px] sm:text-[16px] text-[#666666] leading-relaxed font-light max-w-xl">
                                KKSB Studios helps ambitious businesses stand out with creative strategy, compelling content and performance-driven marketing.
                            </p>
 
                            <!-- CTAs -->
                            <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                                <a href="/services" 
                                   class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 bg-[#FF6A00] hover:bg-[#E55F00] text-white font-semibold h-[52px] px-[20px] rounded-[12px] text-[14px] transition-all duration-300 shadow-md shadow-[#FF6A00]/25 hover:shadow-lg hover:shadow-[#FF6A00]/35 hover:-translate-y-0.5 group">
                                    <span>Our Services</span>
                                    <i data-lucide="arrow-up-right" class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform duration-200"></i>
                                </a>
                                <a href="/portfolio" 
                                   class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 border border-[#ECECEC] text-[#111111] hover:border-[#111111] hover:bg-white font-semibold h-[52px] px-[20px] rounded-[12px] text-[14px] transition-all duration-300 hover:-translate-y-0.5 shadow-sm group">
                                    <span>View Work</span>
                                    <i data-lucide="arrow-up-right" class="w-4 h-4 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform duration-200"></i>
                                </a>
                            </div>
 
                            <!-- Trust Indicators -->
                            <div class="flex flex-wrap items-center gap-y-2.5 gap-x-5 pt-6 border-t border-[#ECECEC] mt-6 text-[13px] text-[#666666] font-medium">
                                <span class="flex items-center space-x-2">
                                    <span class="text-[#FF6A00]"><i data-lucide="check-circle" class="w-4 h-4"></i></span>
                                    <span>Strategy</span>
                                </span>
                                <span class="flex items-center space-x-2">
                                    <span class="text-[#FF6A00]"><i data-lucide="check-circle" class="w-4 h-4"></i></span>
                                    <span>Production</span>
                                </span>
                                <span class="flex items-center space-x-2">
                                    <span class="text-[#FF6A00]"><i data-lucide="check-circle" class="w-4 h-4"></i></span>
                                    <span>Marketing</span>
                                </span>
                                <span class="flex items-center space-x-2">
                                    <span class="text-[#FF6A00]"><i data-lucide="check-circle" class="w-4 h-4"></i></span>
                                    <span>Growth</span>
                                </span>
                            </div>
                        </div>
 
                        <!-- Right Side Image with Parallax Depth -->
                        <div class="lg:col-span-6 relative" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                            <div class="relative overflow-hidden rounded-[20px] shadow-xl aspect-[16/10] bg-gray-100 group border border-[#ECECEC]">
                                <img src="{{ asset('images/landing-shoot.jpg') }}" 
                                     alt="KKSB Studios Video Production Shoot" 
                                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition duration-300"></div>
 
                                <!-- Floating Live Badge -->
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md border border-white/40 rounded-full px-3.5 py-1.5 flex items-center space-x-2 shadow-md">
                                    <span class="w-2 h-2 rounded-full bg-[#FF6A00] animate-ping"></span>
                                    <span class="text-[11px] font-bold text-[#111111] tracking-wide">KKSB Production</span>
                                </div>
 
                                <!-- Floating Glassmorphic Card Effect -->
                                <div class="absolute bottom-4 left-4 right-4 sm:right-auto bg-white/90 backdrop-blur-md border border-white/40 rounded-xl p-3.5 text-[#111111] flex items-center space-x-3.5 shadow-xl max-w-xs">
                                    <div class="w-9 h-9 rounded-lg bg-[#FF6A00] flex items-center justify-center flex-shrink-0 text-white shadow-md shadow-[#FF6A00]/30">
                                        <i data-lucide="video" class="w-4.5 h-4.5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[12.5px] font-bold text-[#111111] leading-tight">High-Impact Production</p>
                                        <p class="text-[10.5px] text-[#666666] font-light mt-0.5">Creating content that connects & converts</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRUST STATS -->
        <section class="relative py-12 bg-white overflow-hidden border-t border-[#ECECEC]">
            <!-- Background Parallax Text -->
            <div class="absolute top-1/2 left-10 -translate-y-1/2 text-[180px] font-black pointer-events-none select-none uppercase"
                 data-parallax-speed="-0.2"
                 style="color: rgba(0, 0, 0, 0.015); z-index: 1;">
                STATS
            </div>
            <div class="max-w-[1440px] mx-auto px-6 lg:px-[90px] relative z-10">
                <div class="text-center mb-8" data-aos="fade-up">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FF6A00]/10 text-[#FF6A00] text-xs font-bold tracking-[0.2em] uppercase mb-3 border border-[#FF6A00]/20">
                        <span class="w-2 h-2 rounded-full bg-[#FF6A00] animate-pulse"></span> Impact & Performance
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight uppercase">
                        <span class="text-[#111111]">TRUST</span> <span class="text-gray-400">STATS</span>
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                    <!-- Stat 1 -->
                    <div class="group relative border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 lg:p-5 xl:p-8 text-center bg-white hover:border-[#111111] hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 overflow-hidden" 
                          data-aos="fade-up" data-aos-delay="100">
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] group-hover:scale-110 group-hover:bg-[#111111] group-hover:text-white transition-all duration-300">
                            <i data-lucide="handshake" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <span class="text-xl sm:text-4xl lg:text-[28px] xl:text-[40px] 2xl:text-[56px] font-extrabold text-[#111111] tracking-tight block transition-colors duration-300 group-hover:text-[#111111]">
                            Over 300+
                        </span>
                        <span class="text-[9px] sm:text-[13px] text-[#666666] uppercase tracking-[0.12em] sm:tracking-[0.15em] font-semibold mt-2 sm:mt-3 block">Brands Worked With</span>
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-[#111111] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"></div>
                    </div>

                    <!-- Stat 2 -->
                    <div class="group relative border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 lg:p-5 xl:p-8 text-center bg-white hover:border-[#111111] hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 overflow-hidden" 
                          data-aos="fade-up" data-aos-delay="200">
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] group-hover:scale-110 group-hover:bg-[#111111] group-hover:text-white transition-all duration-300">
                            <i data-lucide="trending-up" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <span class="text-xl sm:text-4xl lg:text-[28px] xl:text-[40px] 2xl:text-[56px] font-extrabold text-[#111111] tracking-tight block transition-colors duration-300 group-hover:text-[#111111]">Millions+</span>
                        <span class="text-[9px] sm:text-[13px] text-[#666666] uppercase tracking-[0.12em] sm:tracking-[0.15em] font-semibold mt-2 sm:mt-3 block">Organic Views Generated</span>
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-[#111111] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"></div>
                    </div>

                    <!-- Stat 3 -->
                    <div class="group relative border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 lg:p-5 xl:p-8 text-center bg-white hover:border-[#111111] hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 overflow-hidden" 
                          data-aos="fade-up" data-aos-delay="300">
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] group-hover:scale-110 group-hover:bg-[#111111] group-hover:text-white transition-all duration-300">
                            <i data-lucide="award" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <span class="text-xl sm:text-4xl lg:text-[28px] xl:text-[40px] 2xl:text-[56px] font-extrabold text-[#111111] tracking-tight block transition-colors duration-300 group-hover:text-[#111111]">
                            7+
                        </span>
                        <span class="text-[9px] sm:text-[13px] text-[#666666] uppercase tracking-[0.12em] sm:tracking-[0.15em] font-semibold mt-2 sm:mt-3 block">Years of Experience</span>
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-[#111111] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"></div>
                    </div>

                    <!-- Stat 4 -->
                    <div class="group relative border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 lg:p-5 xl:p-8 text-center bg-white hover:border-[#111111] hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 overflow-hidden" 
                          data-aos="fade-up" data-aos-delay="400">
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] group-hover:scale-110 group-hover:bg-[#111111] group-hover:text-white transition-all duration-300">
                            <i data-lucide="map-pin" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <span class="text-xl sm:text-3xl lg:text-[22px] xl:text-[30px] 2xl:text-[46px] font-extrabold text-[#111111] tracking-tight block transition-colors duration-300 group-hover:text-[#111111]">Himachal Based</span>
                        <span class="text-[9px] sm:text-[13px] text-[#666666] uppercase tracking-[0.12em] sm:tracking-[0.15em] font-semibold mt-2 sm:mt-3 block">Growing Beyond</span>
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-[#111111] scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CLIENT LOGOS MARQUEE -->
        <section class="py-12 bg-white overflow-hidden">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-[90px]">
                <div class="rounded-[32px] py-12 px-4 sm:px-8 shadow-[0_15px_30px_rgba(0,0,0,0.02)] overflow-hidden relative"
                     style="background-color: #ffffff; border: 1px solid #ECECEC;">
                    <div class="text-center mb-6" data-aos="fade-up">
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FF6A00]/10 text-[#FF6A00] text-xs font-bold tracking-[0.2em] uppercase mb-2 border border-[#FF6A00]/20">
                            <span class="w-2 h-2 rounded-full bg-[#FF6A00] animate-pulse"></span> Our Portfolio & Partners
                        </span>
                        <h2 class="text-xl sm:text-3xl lg:text-[38px] xl:text-[44px] font-black tracking-tight uppercase max-w-4xl mx-auto leading-tight">
                            <span class="text-[#111111]">TRUSTED BY BRANDS</span> <span class="text-gray-400">THAT CHOOSE TO GROW</span>
                        </h2>
                    </div>
                    
                    <!-- Infinite Horizontal Scrolling Logo Marquee -->
                    <div class="relative w-full overflow-x-hidden">
                    <div class="animate-marquee flex items-center space-x-8 text-center select-none py-2 flex-shrink-0">
                        @if($clients->isNotEmpty())
                            @foreach($clients as $client)
                                <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                    @if($client->website_url)
                                        <a href="{{ $client->website_url }}" target="_blank" class="flex items-center justify-center">
                                            <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" class="h-12 md:h-16 w-auto object-contain max-w-[170px]">
                                        </a>
                                    @else
                                        <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" class="h-12 md:h-16 w-auto object-contain max-w-[170px]">
                                    @endif
                                </div>
                            @endforeach
                            <!-- Duplicate once for seamless infinite loop -->
                            @foreach($clients as $client)
                                <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                    @if($client->website_url)
                                        <a href="{{ $client->website_url }}" target="_blank" class="flex items-center justify-center">
                                            <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" class="h-12 md:h-16 w-auto object-contain max-w-[170px]">
                                        </a>
                                    @else
                                        <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}" class="h-12 md:h-16 w-auto object-contain max-w-[170px]">
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <!-- List of 21 Real Brand Logos (Set 1) -->
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/bare-bakers.png') }}" alt="Bare Bakers" class="h-12 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/blackberrys.png') }}" alt="Blackberrys" class="h-11 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/devbhumi.jpg') }}" alt="Devbhumi" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/mcdonalds.png') }}" alt="McDonald's" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/belgian-waffle.jpg') }}" alt="The Belgian Waffle Co." class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/gigo-bytes.jpg') }}" alt="Gigo Bytes" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/hero.png') }}" alt="Hero MotoCorp" class="h-12 md:h-15 w-auto object-contain max-w-[170px]">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/hungry-point.png') }}" alt="Hungry Point" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/swiggy.png') }}" alt="Swiggy" class="h-10 md:h-14 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/laxmanjee.jpg') }}" alt="Laxmanjee" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/lenovo.png') }}" alt="Lenovo" class="h-10 md:h-13 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/lg.jpg') }}" alt="LG" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/liqo.jpg') }}" alt="Liqo" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/maini.jpg') }}" alt="Maini Tour N Travels" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/mehrus.jpg') }}" alt="Mehru's" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/nexa.png') }}" alt="Nexa" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/nfci.jpg') }}" alt="NFCI Solan" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/paris-parker.png') }}" alt="Paris Parker Aveda" class="h-10 md:h-13 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/peter-england.png') }}" alt="Peter England" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/zomato.png') }}" alt="Zomato" class="h-10 md:h-14 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/zorko.png') }}" alt="Zorko Brand of Food Lovers" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>

                            <!-- List of 21 Real Brand Logos (Set 2 Duplicated for Seamless Infinite Loop) -->
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/bare-bakers.png') }}" alt="Bare Bakers" class="h-12 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/blackberrys.png') }}" alt="Blackberrys" class="h-11 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/devbhumi.jpg') }}" alt="Devbhumi" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/mcdonalds.png') }}" alt="McDonald's" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/belgian-waffle.jpg') }}" alt="The Belgian Waffle Co." class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/gigo-bytes.jpg') }}" alt="Gigo Bytes" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/hero.png') }}" alt="Hero MotoCorp" class="h-12 md:h-15 w-auto object-contain max-w-[170px]">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/hungry-point.png') }}" alt="Hungry Point" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/swiggy.png') }}" alt="Swiggy" class="h-10 md:h-14 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/laxmanjee.jpg') }}" alt="Laxmanjee" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/lenovo.png') }}" alt="Lenovo" class="h-10 md:h-13 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/lg.jpg') }}" alt="LG" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/liqo.jpg') }}" alt="Liqo" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/maini.jpg') }}" alt="Maini Tour N Travels" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/mehrus.jpg') }}" alt="Mehru's" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/nexa.png') }}" alt="Nexa" class="h-13 md:h-16 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/nfci.jpg') }}" alt="NFCI Solan" class="h-14 md:h-18 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/paris-parker.png') }}" alt="Paris Parker Aveda" class="h-10 md:h-13 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/peter-england.png') }}" alt="Peter England" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/zomato.png') }}" alt="Zomato" class="h-10 md:h-14 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                            <div class="h-20 md:h-24 px-8 py-3 bg-white border border-[#ECECEC] rounded-[20px] flex items-center justify-center shadow-sm hover:shadow-lg hover:border-[#111111] transition duration-300">
                                <img src="{{ asset('images/clients/zorko.png') }}" alt="Zorko Brand of Food Lovers" class="h-12 md:h-15 w-auto object-contain max-w-[170px]" loading="lazy">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- SERVICES SECTION (SINGLE ROW LAYOUT) -->
        <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
            <!-- Ambient Parallax Backdrop -->
            <div class="absolute -right-20 top-1/3 w-96 h-96 bg-[#FF6A00]/5 rounded-full blur-3xl pointer-events-none -z-10" data-parallax-speed="-0.25"></div>
            
            <div class="max-w-[1440px] mx-auto px-6 lg:px-[60px]">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                    <div class="space-y-3" data-parallax-speed="-0.03">
                        <span class="text-[13px] font-semibold text-[#FF6A00] tracking-[0.2em] uppercase block">
                            OUR SERVICES
                        </span>
                        <h2 class="text-3xl lg:text-[48px] font-bold tracking-tight">
                            <span class="text-[#111111]">Everything You Need</span> <span class="text-gray-400">to Scale Your Brand.</span>
                        </h2>
                    </div>
                    <div>
                        <a href="/services" class="inline-flex items-center space-x-2 bg-[#FF6A00] hover:bg-[#E55F00] text-white text-[14px] font-semibold px-7 py-3.5 rounded-[12px] transition duration-300 group shadow-md shadow-[#FF6A00]/20">
                            <span>Explore All Services</span>
                            <span class="group-hover:translate-x-1 transition-transform duration-200">→</span>
                        </a>
                    </div>
                </div>

                <!-- Services Single Row Layout (6 Cards Side-by-Side) -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-5">
                    @foreach($services as $index => $service)
                        <a href="/services#service-{{ $service->slug }}" class="group border border-[#ECECEC] rounded-[20px] overflow-hidden bg-white hover:shadow-[0_20px_40px_rgba(255,106,0,0.12)] hover:border-[#FF6A00] hover:-translate-y-2 transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 50 }}" data-parallax-speed="{{ ($index % 2 === 0) ? '0.03' : '0.07' }}">
                            <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                                @if($service->image_path)
                                    <img src="{{ asset($service->image_path) }}" 
                                         alt="{{ $service->title }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" loading="lazy">
                                @else
                                    <div class="w-full h-full bg-gray-200"></div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-50 group-hover:opacity-30 transition duration-300"></div>
                                <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-md text-[#111111] p-2 rounded-full shadow-md group-hover:bg-[#FF6A00] group-hover:text-white transition-all duration-300">
                                    <i data-lucide="{{ \Str::kebab($service->icon) }}" class="w-4 h-4"></i>
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                                <div class="space-y-2">
                                    <h3 class="text-[16px] font-bold text-[#111111] tracking-tight leading-snug group-hover:text-[#FF6A00] transition-colors duration-300">{{ $service->title }}</h3>
                                    <p class="text-[12px] text-[#666666] leading-relaxed font-light">
                                        {{ $service->short_description }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center space-x-1 text-[12px] font-bold text-[#111111] group-hover:text-[#FF6A00] group-hover:underline group/link pt-1 transition-colors duration-300">
                                    <span>Learn More</span>
                                    <span class="group-hover/link:translate-x-1 transition-transform duration-200">→</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- HOW WE WORK SECTION -->
        <section class="pt-2 pb-20 bg-[#FAFAFA] border-t border-[#ECECEC] relative overflow-hidden">
            <!-- Background Parallax Accent -->
            <div class="absolute top-10 left-1/2 -translate-x-1/2 text-[160px] font-black text-gray-900/[0.015] pointer-events-none select-none uppercase -z-10"
                 data-parallax-speed="-0.18">
                PROCESS
            </div>

            <div class="max-w-[1440px] mx-auto px-6 lg:px-[60px]">
                <div class="text-center space-y-3 mb-16" data-parallax-speed="-0.03">
                    <span class="text-[13px] font-bold text-[#FF5500] tracking-[0.2em] uppercase block">
                        // HOW WE WORK
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[52px] font-extrabold tracking-tight uppercase">
                        <span class="text-[#111111]">Our</span> <span class="text-gray-400">Process</span>
                    </h2>
                    <p class="text-[15px] text-[#666666] font-light max-w-xl mx-auto">
                        A transparent and proven process that ensures great results every time.
                    </p>
                </div>

                <!-- 6 Process Steps Premium Cards Grid (Single Row on Desktop) -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 xl:gap-5">
                    <!-- Step 1 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            01
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="search" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Discover
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            We understand your business, goals and target audience.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            02
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="file-text" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Research
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            In-depth research on your industry, audience and competitors.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            03
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="target" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Strategize
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            We create a customized strategy aligned with your objectives.
                        </p>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            04
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="edit-3" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Create
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            Our team produces high-quality content and creatives.
                        </p>
                    </div>

                    <!-- Step 5 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            05
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="send" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Publish
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            We launch across the right platforms at the right time.
                        </p>
                    </div>

                    <!-- Step 6 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 text-center overflow-hidden">
                        <!-- Giant Step Number watermark -->
                        <span class="absolute top-2 right-4 text-xl sm:text-[40px] font-black text-gray-100/70 select-none pointer-events-none font-heading">
                            06
                        </span>
                        
                        <!-- Circular Icon Container -->
                        <div class="w-10 h-10 mx-auto mb-3 sm:mb-4 rounded-xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00] flex-shrink-0">
                            <i data-lucide="trending-up" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        
                        <!-- Text Content -->
                        <h3 class="text-xs sm:text-[16px] xl:text-[17px] font-extrabold text-[#111111] tracking-tight uppercase">
                            Optimize
                        </h3>
                        <p class="text-[10px] sm:text-[12px] text-[#666666] leading-relaxed font-light mt-1.5 sm:mt-2 max-w-[160px] mx-auto">
                            We analyze, learn and optimize for maximum results.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURED WORK (PORTFOLIO SINGLE ROW LAYOUT) -->
        <section id="portfolio-section" class="py-20 lg:py-28 bg-[#FAFAFA] border-t border-b border-[#ECECEC] relative overflow-hidden">
            <!-- Background Parallax Accent -->
            <div class="absolute top-1/2 right-10 -translate-y-1/2 text-[180px] font-black text-gray-900/[0.015] pointer-events-none select-none uppercase -z-10"
                 data-parallax-speed="-0.22">
                WORK
            </div>

            <div class="max-w-[1440px] mx-auto px-6 lg:px-[60px]">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6" data-parallax-speed="-0.03">
                    <div class="space-y-3">
                        <span class="text-[13px] font-semibold text-[#FF6A00] tracking-[0.2em] uppercase block">
                            FEATURED WORK
                        </span>
                        <h2 class="text-3xl lg:text-[48px] font-bold tracking-tight">
                            <span class="text-[#111111]">Work That Speaks</span> <span class="text-gray-400">Before We Do.</span>
                        </h2>
                    </div>
                    <div>
                        <a href="/portfolio" class="inline-flex items-center space-x-2 bg-[#FF6A00] hover:bg-[#E55F00] text-white text-[14px] font-semibold px-7 py-3.5 rounded-[12px] transition duration-300 group shadow-md shadow-[#FF6A00]/20">
                            <span>View All Projects</span>
                            <span class="group-hover:translate-x-1 transition-transform duration-200">→</span>
                        </a>
                    </div>
                </div>

                <!-- Portfolio Row/Carousel Layout -->
                @if(count($projects) >= 5)
                    <!-- Carousel Layout for 5+ Projects -->
                    <div x-data="{ 
                        active: 0, 
                        total: {{ count($projects) }}, 
                        interval: null,
                        startTimer() {
                            this.interval = setInterval(() => {
                                this.next();
                            }, 4000);
                        },
                        stopTimer() {
                            if (this.interval) {
                                clearInterval(this.interval);
                            }
                        },
                        next() {
                            this.active = (this.active + 1) % this.total;
                            this.scrollToActive();
                        },
                        prev() {
                            this.active = (this.active - 1 + this.total) % this.total;
                            this.scrollToActive();
                        },
                        scrollToActive() {
                            const el = this.$refs.slider;
                            const card = el.children[this.active];
                            if (card) {
                                el.scrollTo({
                                    left: card.offsetLeft - el.offsetLeft,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    }" 
                    x-init="startTimer()"
                    @mouseenter="stopTimer()" 
                    @mouseleave="startTimer()"
                    class="relative group/carousel">
                        
                        <!-- Slider Track -->
                        <div x-ref="slider" class="flex overflow-x-auto gap-3 sm:gap-6 no-scrollbar snap-x snap-mandatory scroll-smooth pb-4">
                            @foreach($projects as $index => $project)
                                @php
                                    $isDisabled = in_array($project->slug, [
                                        'the-himalayan-resort',
                                        'the-cafe-project',
                                        'bhalla-dental-clinic',
                                        'peter-england-solan',
                                    ]);
                                @endphp
                                <div class="snap-start shrink-0 w-[calc((100%-12px)/2)] sm:w-[calc((100%-24px)/2)] lg:w-[calc((100%-72px)/4)] flex flex-col">
                                    @if($isDisabled)
                                        <div class="group border border-[#ECECEC] rounded-[20px] overflow-hidden bg-white transition-all duration-500 flex flex-col justify-between h-full cursor-default">
                                    @else
                                        <a href="/portfolio/{{ $project->slug }}" class="group border border-[#ECECEC] rounded-[20px] overflow-hidden bg-white transition-all duration-500 flex flex-col justify-between h-full">
                                    @endif
                                        
                                        <!-- Image aspect ratio 4/3 -->
                                        <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                                            @if($project->main_image_url)
                                                <img src="{{ $project->main_image_url }}" 
                                                     alt="{{ $project->title }}" 
                                                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" loading="lazy">
                                            @else
                                                <div class="w-full h-full bg-zinc-200 flex items-center justify-center text-zinc-400">No Image</div>
                                            @endif
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition duration-300"></div>
                                        </div>
                                        
                                        <!-- Content -->
                                        <div class="p-3 sm:p-6 space-y-2.5 sm:space-y-3.5 flex-1 flex flex-col justify-between">
                                            <div class="space-y-1 sm:space-y-2">
                                                <span class="text-[9px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-widest block">{{ strtoupper($project->client ?: $project->title) }}</span>
                                                <h3 class="text-sm sm:text-[20px] font-bold text-[#111111] tracking-tight leading-snug group-hover:text-black transition">{{ $project->title }}</h3>
                                                <p class="text-[11px] sm:text-[13px] text-[#666666] leading-relaxed font-light">
                                                    {{ $project->description }}
                                                </p>
                                            </div>
                                        </div>
                                    @if($isDisabled)
                                        </div>
                                    @else
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Left & Right Arrow Buttons -->
                        <div class="absolute top-1/2 -left-4 -translate-y-1/2 z-10 opacity-0 group-hover/carousel:opacity-100 transition-opacity duration-300 hidden lg:block">
                            <button @click="prev()" class="w-12 h-12 rounded-full bg-white hover:bg-zinc-50 border border-[#ECECEC] flex items-center justify-center text-zinc-700 hover:text-black shadow-lg hover:scale-105 transition-all">
                                <span>←</span>
                            </button>
                        </div>
                        <div class="absolute top-1/2 -right-4 -translate-y-1/2 z-10 opacity-0 group-hover/carousel:opacity-100 transition-opacity duration-300 hidden lg:block">
                            <button @click="next()" class="w-12 h-12 rounded-full bg-white hover:bg-zinc-50 border border-[#ECECEC] flex items-center justify-center text-zinc-700 hover:text-black shadow-lg hover:scale-105 transition-all">
                                <span>→</span>
                            </button>
                        </div>

                        <!-- Small controls for mobile/tablet -->
                        <div class="flex items-center justify-center space-x-3 mt-6 lg:hidden">
                            <button @click="prev()" class="w-9 h-9 rounded-full bg-white border border-[#ECECEC] flex items-center justify-center text-zinc-700">
                                <span>←</span>
                            </button>
                            <span class="text-xs font-semibold text-zinc-500">
                                <span x-text="active + 1"></span> / <span x-text="total"></span>
                            </span>
                            <button @click="next()" class="w-9 h-9 rounded-full bg-white border border-[#ECECEC] flex items-center justify-center text-zinc-700">
                                <span>→</span>
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Grid Layout for 1 to 4 Projects -->
                    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                        @foreach($projects as $index => $project)
                            @php
                                $isDisabled = in_array($project->slug, [
                                    'the-himalayan-resort',
                                    'the-cafe-project',
                                    'bhalla-dental-clinic',
                                    'peter-england-solan',
                                ]);
                            @endphp
                            @if($isDisabled)
                                <div class="group border border-[#ECECEC] rounded-[20px] overflow-hidden bg-white transition-all duration-500 flex flex-col justify-between cursor-default" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                            @else
                                <a href="/portfolio/{{ $project->slug }}" class="group border border-[#ECECEC] rounded-[20px] overflow-hidden bg-white transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                            @endif
                                <!-- Image aspect ratio 4/3 -->
                                <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                                    @if($project->main_image_url)
                                        <img src="{{ $project->main_image_url }}" 
                                             alt="{{ $project->title }}" 
                                             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" loading="lazy">
                                    @else
                                        <div class="w-full h-full bg-zinc-200 flex items-center justify-center text-zinc-400">No Image</div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition duration-300"></div>
                                </div>
                                
                                <!-- Content -->
                                <div class="p-3 sm:p-6 space-y-2.5 sm:space-y-3.5 flex-1 flex flex-col justify-between">
                                    <div class="space-y-1 sm:space-y-2">
                                        <span class="text-[9px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-widest block">{{ strtoupper($project->client ?: $project->title) }}</span>
                                        <h3 class="text-sm sm:text-[20px] font-bold text-[#111111] tracking-tight leading-snug group-hover:text-black transition">{{ $project->title }}</h3>
                                        <p class="text-[11px] sm:text-[13px] text-[#666666] leading-relaxed font-light">
                                            {{ $project->description }}
                                        </p>
                                    </div>
                                </div>
                            @if($isDisabled)
                                </div>
                            @else
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>


        <!-- WHY KKSB STUDIOS -->
        <section id="why-kksb-section" class="pt-8 pb-20 lg:pt-12 lg:pb-28 bg-white relative overflow-hidden">
            <!-- Background Parallax Accent -->
            <div class="absolute bottom-10 left-10 text-[180px] font-black text-gray-900/[0.015] pointer-events-none select-none uppercase -z-10"
                 data-parallax-speed="-0.2">
                AGENCY
            </div>

            <div class="max-w-[1440px] mx-auto px-6 lg:px-[90px]">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FF6A00]/10 text-[#FF6A00] text-xs font-bold tracking-[0.2em] uppercase mb-3 border border-[#FF6A00]/20">
                        <span class="w-2 h-2 rounded-full bg-[#FF6A00] animate-pulse"></span> WHY KKSB STUDIOS
                    </span>
                    <h2 class="text-3xl lg:text-[48px] font-bold tracking-tight">
                        <span class="text-[#111111]">Not Just Content.</span> <span class="text-gray-400">A System Built for Growth.</span>
                    </h2>
                </div>

                <!-- Feature Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                    <!-- Feature 1 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 transition-all duration-300 overflow-hidden">
                        <!-- Giant watermark number -->
                        <span class="absolute top-2 right-4 text-2xl sm:text-[56px] font-black text-gray-100/50 select-none pointer-events-none font-heading">
                            01
                        </span>
                        <div class="space-y-2 sm:space-y-4 relative z-10">
                            <!-- Icon Container -->
                            <div class="w-10 h-10 rounded-xl sm:w-14 sm:h-14 sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00]">
                                <i data-lucide="search" class="w-5 h-5 sm:w-7 sm:h-7"></i>
                            </div>
                            <h3 class="text-xs sm:text-[18px] font-extrabold text-[#111111]">Research Before Execution</h3>
                            <p class="text-[11px] sm:text-[13.5px] text-[#666666] leading-relaxed font-light">We understand your business, demographic and industry values before we sketch a layout.</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 transition-all duration-300 overflow-hidden">
                        <!-- Giant watermark number -->
                        <span class="absolute top-2 right-4 text-2xl sm:text-[56px] font-black text-gray-100/50 select-none pointer-events-none font-heading">
                            02
                        </span>
                        <div class="space-y-2 sm:space-y-4 relative z-10">
                            <!-- Icon Container -->
                            <div class="w-10 h-10 rounded-xl sm:w-14 sm:h-14 sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00]">
                                <i data-lucide="clapperboard" class="w-5 h-5 sm:w-7 sm:h-7"></i>
                            </div>
                            <h3 class="text-xs sm:text-[18px] font-extrabold text-[#111111]">Strategy + Production</h3>
                            <p class="text-[11px] sm:text-[13.5px] text-[#666666] leading-relaxed font-light">From scriptboarding to high-end camera shoots and sound design — everything is executed under our roof.</p>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 transition-all duration-300 overflow-hidden">
                        <!-- Giant watermark number -->
                        <span class="absolute top-2 right-4 text-2xl sm:text-[56px] font-black text-gray-100/50 select-none pointer-events-none font-heading">
                            03
                        </span>
                        <div class="space-y-2 sm:space-y-4 relative z-10">
                            <!-- Icon Container -->
                            <div class="w-10 h-10 rounded-xl sm:w-14 sm:h-14 sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00]">
                                <i data-lucide="map-pin" class="w-5 h-5 sm:w-7 sm:h-7"></i>
                            </div>
                            <h3 class="text-xs sm:text-[18px] font-extrabold text-[#111111]">Regional Market Insights</h3>
                            <p class="text-[11px] sm:text-[13.5px] text-[#666666] leading-relaxed font-light">We know Himachal Pradesh, its culture, and the purchase hooks that appeal to local regional audiences.</p>
                        </div>
                    </div>

                    <!-- Feature 4 -->
                    <div class="relative bg-white border border-[#ECECEC] rounded-[16px] sm:rounded-[24px] p-4 sm:p-8 transition-all duration-300 overflow-hidden">
                        <!-- Giant watermark number -->
                        <span class="absolute top-2 right-4 text-2xl sm:text-[56px] font-black text-gray-100/50 select-none pointer-events-none font-heading">
                            04
                        </span>
                        <div class="space-y-2 sm:space-y-4 relative z-10">
                            <!-- Icon Container -->
                            <div class="w-10 h-10 rounded-xl sm:w-14 sm:h-14 sm:rounded-2xl bg-[#FF6A00]/10 flex items-center justify-center text-[#FF6A00]">
                                <i data-lucide="trending-up" class="w-5 h-5 sm:w-7 sm:h-7"></i>
                            </div>
                            <h3 class="text-xs sm:text-[18px] font-extrabold text-[#111111]">Creator + Agency Strategy</h3>
                            <p class="text-[11px] sm:text-[13.5px] text-[#666666] leading-relaxed font-light">Merging modern micro-influencer attention hooks with highly structured digital marketing frameworks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CINEMATIC PARALLAX BANNER (HIGH VISIBILITY TYPOGRAPHY) -->
        <section id="cinematic-banner-section" class="relative py-20 lg:py-28 bg-scroll md:bg-fixed bg-cover bg-center overflow-hidden my-10 lg:my-16 shadow-2xl" 
                 style="background-image: url('{{ asset('images/landing-shoot.jpg') }}');">
            <!-- Ambient Dark Backdrop Mask to make parallax image visible while keeping text readable -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/45 to-black/65 backdrop-blur-[0.5px]"></div>
            
            <div class="relative z-10 max-w-[1440px] mx-auto px-6 lg:px-[90px] text-center text-white space-y-8" data-aos="fade-up" data-parallax-speed="-0.08">
                <!-- Tag Badge -->
                <div>
                    <span class="inline-block bg-white/15 border border-white/30 text-white text-[13px] font-extrabold tracking-[0.25em] uppercase px-5 py-2 rounded-full backdrop-blur-md shadow-lg">
                        BEHIND THE LENS • CINEMATIC STORYTELLING
                    </span>
                </div>

                <!-- Main Heading with Drop Shadows -->
                <h2 class="text-4xl sm:text-5xl lg:text-[68px] font-black tracking-tight leading-tight max-w-4xl mx-auto text-white drop-shadow-[0_4px_16px_rgba(0,0,0,0.9)]">
                    Capturing Himachal's Soul.<br>
                    <span class="text-gray-100">Delivering National Impact.</span>
                </h2>

                <!-- Subtext -->
                <p class="text-[17px] sm:text-[20px] text-gray-100 max-w-3xl mx-auto font-medium leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">
                    We combine high-altitude field shoots, cinema-grade camera rigs, and growth-driven digital marketing strategy to turn brand stories into iconic campaigns.
                </p>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-center gap-5">
                    <a href="/portfolio" 
                       class="w-full sm:w-auto bg-white/10 border-2 border-white text-white hover:bg-white hover:text-[#111111] font-bold px-9 py-4 rounded-[12px] text-[15px] transition-all duration-300 shadow-xl backdrop-blur-md text-center">
                        Explore Portfolio
                    </a>
                    <a href="/about#team-section" 
                       class="w-full sm:w-auto bg-white text-[#111111] hover:bg-gray-100 font-extrabold px-9 py-4.5 rounded-[12px] text-[15px] transition duration-300 shadow-2xl flex items-center justify-center space-x-2 group hover:scale-105">
                        <span>Meet The Studio Team</span>
                        <span class="group-hover:translate-x-1.5 transition-transform duration-200">→</span>
                    </a>
                </div>
            </div>
        </section>

        @if(isset($testimonials) && $testimonials->isNotEmpty())
        <!-- CLIENT STORIES & VIDEO TESTIMONIALS SECTION (SINGLE SCREEN & RESPONSIVE) -->
        <section id="testimonials-section" class="py-12 lg:py-16 bg-[#FAFAFA] border-t border-b border-[#ECECEC] relative overflow-hidden flex flex-col justify-center">
            <!-- Subtle Accent Glow -->
            <div class="absolute -top-24 right-1/4 w-80 h-80 bg-[#FF6A00]/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 left-1/4 w-80 h-80 bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-[1440px] w-full mx-auto px-6 lg:px-[90px] relative z-10 space-y-6 sm:space-y-8">
                <!-- Section Header (Compact Single Screen Fit) -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-aos="fade-up">
                    <div class="space-y-2 max-w-xl">
                        <span class="inline-flex items-center gap-1.5 bg-[#FF6A00]/10 border border-[#FF6A00]/25 text-[#FF6A00] text-[11px] font-bold tracking-[0.2em] uppercase px-3.5 py-1 rounded-full">
                            <i data-lucide="sparkles" class="w-3 h-3"></i> CLIENT STORIES & SPOTLIGHTS
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-[38px] font-black tracking-tight text-[#111111] leading-tight">
                            Loved by Brands.<br class="hidden sm:block">
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF6A00] to-[#e65f00]">Validated by Impact.</span>
                        </h2>
                    </div>

                    <!-- Right Controls (Trust Pill + Prev / Next Arrows) -->
                    <div class="flex items-center gap-3 sm:gap-4 flex-wrap sm:flex-nowrap">
                        <div class="inline-flex items-center gap-2 bg-white border border-[#ECECEC] px-3.5 py-2 rounded-xl shadow-xs text-xs font-semibold text-[#111111]">
                            <div class="flex text-amber-400">
                                @for($s=1; $s<=5; $s++)
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                @endfor
                            </div>
                            <span class="text-gray-300">|</span>
                            <span>4.9 / 5</span>
                            <span class="text-gray-300">•</span>
                            <span class="text-[#FF6A00]">100% Trust</span>
                        </div>

                        <!-- Prev / Next Slider Arrows -->
                        <div class="flex items-center gap-2">
                            <button type="button" 
                                    class="testimonials-prev w-10 h-10 rounded-xl bg-white border border-[#ECECEC] hover:border-[#FF6A00] hover:bg-[#FF6A00] hover:text-white text-gray-700 transition flex items-center justify-center shadow-xs cursor-pointer active:scale-95" 
                                    aria-label="Previous story">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </button>
                            <button type="button" 
                                    class="testimonials-next w-10 h-10 rounded-xl bg-white border border-[#ECECEC] hover:border-[#FF6A00] hover:bg-[#FF6A00] hover:text-white text-gray-700 transition flex items-center justify-center shadow-xs cursor-pointer active:scale-95" 
                                    aria-label="Next story">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Swiper Carousel Slider Container -->
                <div class="swiper testimonials-swiper !overflow-hidden w-full pb-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper-wrapper items-stretch">
                        @forelse($testimonials as $testimonial)
                            @php
                                $hasVideo = $testimonial->hasVideo();
                                $mediaType = $testimonial->video_path ? 'html5' : ($testimonial->video_platform ?: 'youtube');
                                $videoSrc = $testimonial->video_path ? asset($testimonial->video_path) : ($testimonial->video_url ? (getYoutubeEmbedUrl($testimonial->video_url) ?? $testimonial->video_url) : null);
                                $posterImg = $testimonial->poster_url ?: null;
                            @endphp

                            <div class="swiper-slide !h-auto">
                                <div class="h-full bg-white border border-[#ECECEC] rounded-[22px] p-5 sm:p-6 shadow-[0_4px_16px_rgba(0,0,0,0.02)] hover:shadow-[0_16px_36px_rgba(0,0,0,0.06)] hover:border-[#FF6A00]/40 transition-all duration-300 flex flex-col justify-between group">
                                    <div class="space-y-4">
                                        @if($hasVideo)
                                            <!-- Video Box -->
                                            <div class="relative w-full aspect-video rounded-xl overflow-hidden bg-black shadow-xs border border-gray-100 group/video cursor-pointer"
                                                 @click="openMediaModal('{{ $videoSrc }}', '{{ $mediaType }}', '{{ addslashes($testimonial->client_name) }} • {{ addslashes($testimonial->client_company ?? '') }}', '{{ $posterImg ?? '' }}')">
                                                
                                                @if($posterImg)
                                                    <img src="{{ $posterImg }}" 
                                                         class="w-full h-full object-cover group-hover/video:scale-105 transition-transform duration-500 opacity-85" 
                                                         alt="{{ $testimonial->client_name }}">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-zinc-900 via-neutral-900 to-black flex items-center justify-center">
                                                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-white/30 group-hover/video:text-[#FF6A00] transition">
                                                            <i data-lucide="video" class="w-6 h-6"></i>
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>

                                                <div class="absolute top-2.5 left-2.5 z-10 flex items-center gap-1 bg-black/65 backdrop-blur-md border border-white/15 px-2 py-0.5 rounded-full text-[10px] font-semibold text-white">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF6A00] animate-pulse"></span>
                                                    <span>{{ $testimonial->video_path ? (strtoupper(pathinfo($testimonial->video_path, PATHINFO_EXTENSION)) ?: 'VIDEO') : 'Video Story' }}</span>
                                                </div>

                                                <!-- Play Button -->
                                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                                    <div class="w-11 h-11 rounded-full bg-[#FF6A00] text-white flex items-center justify-center shadow-lg shadow-[#FF6A00]/40 group-hover/video:scale-110 group-hover/video:bg-white group-hover/video:text-[#FF6A00] transition-all duration-300">
                                                        <i data-lucide="play" class="w-4 h-4 fill-current ml-0.5"></i>
                                                    </div>
                                                </div>

                                                <div class="absolute bottom-2 left-3 right-3 z-10 flex items-center justify-between text-white/90 text-[11px] font-medium">
                                                    <span class="truncate">{{ $testimonial->client_company ?: 'Client Reflection' }}</span>
                                                    <span class="text-[#FF6A00] font-semibold group-hover/video:underline">Play Story</span>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Quote Watermark -->
                                            <div class="flex items-center justify-between">
                                                <div class="w-9 h-9 rounded-lg bg-[#FF6A00]/10 text-[#FF6A00] flex items-center justify-center">
                                                    <i data-lucide="quote" class="w-4 h-4"></i>
                                                </div>
                                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Client Review</span>
                                            </div>
                                        @endif

                                        <!-- Rating Stars -->
                                        <div class="flex items-center gap-1 text-amber-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= ($testimonial->rating ?? 5) ? 'fill-current' : 'text-gray-200' }}"></i>
                                            @endfor
                                            <span class="ml-1 text-xs font-bold text-[#111111]">{{ $testimonial->rating ?? 5 }}.0</span>
                                        </div>

                                        <!-- Feedback Quote -->
                                        <blockquote class="text-[14px] text-[#333333] font-normal leading-relaxed italic line-clamp-3">
                                            "{{ $testimonial->feedback }}"
                                        </blockquote>
                                    </div>

                                    <!-- Client Footer -->
                                    <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            @if($testimonial->client_avatar)
                                                <img src="{{ asset($testimonial->client_avatar) }}" 
                                                     class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-2xs flex-shrink-0" 
                                                     alt="{{ $testimonial->client_name }}">
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#111111] to-[#333333] text-white flex items-center justify-center text-xs font-bold uppercase shadow-2xs flex-shrink-0">
                                                    {{ substr($testimonial->client_name, 0, 2) }}
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <h4 class="text-xs sm:text-sm font-bold text-[#111111] group-hover:text-[#FF6A00] transition-colors truncate flex items-center gap-1">
                                                    <span>{{ $testimonial->client_name }}</span>
                                                    <i data-lucide="check-circle" class="w-3 h-3 text-blue-500 fill-blue-50 flex-shrink-0"></i>
                                                </h4>
                                                <p class="text-[11px] text-[#666666] font-medium truncate">
                                                    {{ $testimonial->client_role ? $testimonial->client_role . ' • ' : '' }}{{ $testimonial->client_company ?? 'Client' }}
                                                </p>
                                            </div>
                                        </div>

                                        @if($hasVideo)
                                            <button type="button" 
                                                    @click="openMediaModal('{{ $videoSrc }}', '{{ $mediaType }}', '{{ addslashes($testimonial->client_name) }} • {{ addslashes($testimonial->client_company ?? '') }}', '{{ $posterImg ?? '' }}')"
                                                    class="p-1.5 text-gray-400 hover:text-[#FF6A00] transition flex-shrink-0" 
                                                    title="Watch Video Story">
                                                <i data-lucide="play-circle" class="w-5 h-5"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="swiper-slide">
                                <div class="bg-white border border-[#ECECEC] rounded-[22px] p-6 text-center text-gray-500">
                                    <p>Client stories coming soon.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination Bullets -->
                    <div class="testimonials-pagination flex justify-center items-center gap-1.5 pt-5"></div>
                </div>

            </div>
        </section>

        <!-- Dynamic Swiper Script for Testimonials -->
        <style>
            .testimonials-pagination .swiper-pagination-bullet {
                width: 8px;
                height: 8px;
                background: #d4d4d8;
                opacity: 1;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border-radius: 9999px;
            }
            .testimonials-pagination .swiper-pagination-bullet-active {
                width: 24px;
                background: #FF6A00;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function initTestimonialsSwiper() {
                    if (typeof Swiper !== 'undefined' && document.querySelector('.testimonials-swiper')) {
                        new Swiper('.testimonials-swiper', {
                            slidesPerView: 1.12,
                            spaceBetween: 16,
                            loop: true,
                            speed: 650,
                            autoplay: {
                                delay: 4500,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: true,
                            },
                            navigation: {
                                nextEl: '.testimonials-next',
                                prevEl: '.testimonials-prev',
                            },
                            pagination: {
                                el: '.testimonials-pagination',
                                clickable: true,
                            },
                            breakpoints: {
                                640: {
                                    slidesPerView: 2,
                                    spaceBetween: 20,
                                },
                                1024: {
                                    slidesPerView: 3,
                                    spaceBetween: 24,
                                },
                            },
                            on: {
                                init: function() {
                                    if (window.lucide) {
                                        window.lucide.createIcons();
                                    }
                                }
                            }
                        });
                    }
                }
                initTestimonialsSwiper();
            });
        </script>
        @endif


        <!-- SHOWREEL SECTION -->
        @php
            if (!function_exists('extractYoutubeId')) {
                function extractYoutubeId($url) {
                    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
                    return $match[1] ?? null;
                }
            }

            $video1Url = App\Models\Setting::get('showreel_video_1', 'https://www.youtube.com/watch?v=H7ch9Z3_qeM');
            $video2Url = App\Models\Setting::get('showreel_video_2', 'https://www.youtube.com/watch?v=eyvS1WsEsNY');
            $video3Url = App\Models\Setting::get('showreel_video_3', 'https://www.youtube.com/watch?v=jJmfDRKFFGI');

            $video1Id = extractYoutubeId($video1Url) ?: 'H7ch9Z3_qeM';
            $video2Id = extractYoutubeId($video2Url) ?: 'eyvS1WsEsNY';
            $video3Id = extractYoutubeId($video3Url) ?: 'jJmfDRKFFGI';

            $title1 = App\Models\Setting::get('showreel_title_1', 'Mahasu Devta Documentary');
            $title2 = App\Models\Setting::get('showreel_title_2', 'Shoolini Mata Documentary');
            $title3 = App\Models\Setting::get('showreel_title_3', 'Laxmanjees Sweets Kandaghat');
        @endphp

        <section id="showreel-section" class="py-10 bg-white overflow-hidden">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-[90px]">
                <div class="relative bg-[#111111] text-white rounded-[32px] py-12 lg:py-16 px-6 lg:px-12 overflow-hidden shadow-xl" data-aos="fade-up">
                    <!-- Dotgrid Pattern -->
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

                    <div class="relative z-10 max-w-[1280px] mx-auto space-y-10">
                        <!-- Header area with button on the right on desktop -->
                        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6" data-parallax-speed="-0.03">
                            <div class="space-y-3">
                                <span class="text-[13px] font-semibold text-gray-400 tracking-[0.2em] uppercase block">
                                    SHOWREEL
                                </span>
                                <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-bold tracking-tight">
                                    <span class="text-white font-heading">See What</span> <span class="text-gray-400 font-heading">We Create.</span>
                                </h2>
                                <p class="text-[15px] sm:text-[16px] text-gray-450 font-light max-w-xl leading-relaxed">
                                    A glimpse of our work, our process and the results we create for brands.
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <a href="https://www.youtube.com/@KKSBVLOGS" 
                                   target="_blank"
                                   class="inline-flex items-center space-x-2 bg-white hover:bg-gray-100 text-[#111111] font-semibold px-7 py-3.5 rounded-[12px] text-[14px] transition duration-300 shadow-md group">
                                    <span>Explore YouTube Channel</span>
                                    <span class="group-hover:translate-x-1.5 transition-transform duration-200">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <!-- Asymmetrical Video Showcase Grid -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch pt-4">
                            
                            <!-- Main Featured Video (8 Cols on Desktop) -->
                            <div class="lg:col-span-8 flex">
                                <div x-data="{ playing: false }" 
                                     class="w-full flex flex-col justify-between hover:shadow-[0_20px_40px_rgba(255,255,255,0.08)] transition-all duration-500 hover:-translate-y-1 hover:border-white/30 group relative aspect-[16/10] rounded-[24px] overflow-hidden border border-white/15 bg-zinc-950 cursor-pointer">
                                    
                                    <!-- Thumbnail Cover -->
                                    <div x-show="!playing" @click="playing = true" class="absolute inset-0 select-none">
                                        <img src="https://img.youtube.com/vi/{{ $video1Id }}/maxresdefault.jpg" 
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                                             alt="{{ $title1 }}"
                                             onerror="this.src='https://img.youtube.com/vi/{{ $video1Id }}/hqdefault.jpg'" loading="lazy">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                        
                                        <!-- Featured Badge -->
                                        <span class="absolute top-4 left-4 bg-[#FF6A00] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                                            Featured Work
                                        </span>
 
                                        <!-- Play Button -->
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="w-16 h-16 bg-[#FF6A00] text-white rounded-full flex items-center justify-center shadow-lg relative group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(255,106,0,0.6)] transition-all duration-300">
                                                <i data-lucide="play" class="w-6 h-6 fill-white translate-x-0.5"></i>
                                                <span class="absolute inset-0 rounded-full border-2 border-[#FF6A00] animate-ping opacity-45"></span>
                                            </div>
                                        </div>
 
                                        <!-- Title Overlay -->
                                        <div class="absolute bottom-6 left-6 right-6 text-left space-y-2">
                                            <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight leading-tight">
                                                {{ $title1 }}
                                            </h3>
                                            <p class="text-sm text-gray-300 font-light line-clamp-1">
                                                Click to watch our featured cinematic brand shoot.
                                            </p>
                                        </div>
                                    </div>
 
                                    <!-- Embedded Player -->
                                    <template x-if="playing">
                                        <iframe class="w-full h-full rounded-[24px]" 
                                                src="https://www.youtube.com/embed/{{ $video1Id }}?autoplay=1" 
                                                title="{{ $title1 }}" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                                referrerpolicy="strict-origin-when-cross-origin" 
                                                allowfullscreen></iframe>
                                    </template>
                                </div>
                            </div>
 
                            <!-- Sidebar Supplementary Videos (4 Cols on Desktop, Stacked Vertically) -->
                            <div class="lg:col-span-4 flex flex-col justify-between gap-6">
                                
                                <!-- Video 2 -->
                                <div x-data="{ playing: false }" 
                                     class="flex-1 hover:shadow-[0_20px_40px_rgba(255,255,255,0.08)] transition-all duration-500 hover:-translate-y-1 hover:border-white/30 group relative aspect-video rounded-[20px] overflow-hidden border border-white/15 bg-zinc-950 cursor-pointer">
                                    
                                    <div x-show="!playing" @click="playing = true" class="absolute inset-0 select-none">
                                        <img src="https://img.youtube.com/vi/{{ $video2Id }}/hqdefault.jpg" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $title2 }}" loading="lazy">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                        <!-- Play Button -->
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:bg-[#FF6A00] group-hover:text-white transition-all duration-300">
                                                <i data-lucide="play" class="w-5 h-5 fill-current translate-x-0.5"></i>
                                            </div>
                                        </div>
                                        <!-- Title Overlay -->
                                        <div class="absolute bottom-4 left-4 right-4 text-left">
                                            <h4 class="text-sm font-bold text-white tracking-tight line-clamp-1">
                                                {{ $title2 }}
                                            </h4>
                                        </div>
                                    </div>
 
                                    <template x-if="playing">
                                        <iframe class="w-full h-full rounded-[20px]" 
                                                src="https://www.youtube.com/embed/{{ $video2Id }}?autoplay=1" 
                                                title="{{ $title2 }}" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                                referrerpolicy="strict-origin-when-cross-origin" 
                                                allowfullscreen></iframe>
                                    </template>
                                </div>
 
                                <!-- Video 3 -->
                                <div x-data="{ playing: false }" 
                                     class="flex-1 hover:shadow-[0_20px_40px_rgba(255,255,255,0.08)] transition-all duration-500 hover:-translate-y-1 hover:border-white/30 group relative aspect-video rounded-[20px] overflow-hidden border border-white/15 bg-zinc-950 cursor-pointer">
                                    
                                    <div x-show="!playing" @click="playing = true" class="absolute inset-0 select-none">
                                        <img src="https://img.youtube.com/vi/{{ $video3Id }}/hqdefault.jpg" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $title3 }}" loading="lazy">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                                        <!-- Play Button -->
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:bg-[#FF6A00] group-hover:text-white transition-all duration-300">
                                                <i data-lucide="play" class="w-5 h-5 fill-current translate-x-0.5"></i>
                                            </div>
                                        </div>
                                        <!-- Title Overlay -->
                                        <div class="absolute bottom-4 left-4 right-4 text-left">
                                            <h4 class="text-sm font-bold text-white tracking-tight line-clamp-1">
                                                {{ $title3 }}
                                            </h4>
                                        </div>
                                    </div>
 
                                    <template x-if="playing">
                                        <iframe class="w-full h-full rounded-[20px]" 
                                                src="https://www.youtube.com/embed/{{ $video3Id }}?autoplay=1" 
                                                title="{{ $title3 }}" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                                referrerpolicy="strict-origin-when-cross-origin" 
                                                allowfullscreen></iframe>
                                    </template>
                                </div>
 
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- MOBILE STICKY BOTTOM BAR -->
        <div class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#ECECEC] py-3 px-5 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
            <div class="grid grid-cols-3 gap-3">
                <a href="tel:{{ str_replace(['+', ' '], '', App\Models\Setting::get('contact_phone', '918091710317')) }}" 
                   class="flex flex-col items-center justify-center h-[52px] text-[12px] font-semibold text-[#111111] border border-[#ECECEC] rounded-[10px] bg-[#FAFAFA] hover:border-[#111111] transition">
                    <span class="mb-0.5"><i data-lucide="phone" class="w-4 h-4"></i></span>
                    <span>Call</span>
                </a>
                <a href="https://wa.me/{{ str_replace(['+', ' '], '', App\Models\Setting::get('contact_whatsapp', '918091710317')) }}" target="_blank"
                   class="flex flex-col items-center justify-center h-[52px] text-[12px] font-semibold text-[#111111] border border-[#ECECEC] rounded-[10px] bg-[#FAFAFA] hover:border-[#111111] transition">
                    <span class="mb-0.5"><i data-lucide="message-circle" class="w-4 h-4"></i></span>
                    <span>WhatsApp</span>
                </a>
                <a href="/contact" 
                   class="flex flex-col items-center justify-center h-[52px] text-[12px] font-semibold text-white border border-[#111111] rounded-[10px] bg-[#111111] hover:bg-[#222222] transition">
                    <span class="mb-0.5"><i data-lucide="rocket" class="w-4 h-4"></i></span>
                    <span>Start Project</span>
                </a>
            </div>
        </div>

        <!-- Video Lightbox Popup Modal (Supports Native HTML5 MOV/MP4 and Embeds) -->
        <div x-show="activeEmbed !== null || activeVideoSrc !== null" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-md"
             style="display: none;"
             @keydown.escape.window="closeMediaModal()">
            
            <div @click.away="closeMediaModal()" 
                 :class="{
                    'max-w-4xl aspect-video rounded-2xl': activePlatform === 'youtube' || activePlatform === 'html5',
                    'max-w-sm aspect-[9/16.5] rounded-3xl': activePlatform === 'instagram'
                 }"
                 class="relative w-full bg-zinc-950 overflow-hidden shadow-2xl border border-white/10 p-1 transition-all duration-300 flex flex-col justify-center">
                 
                <!-- Close Button -->
                <button @click="closeMediaModal()" class="absolute top-4 right-4 z-30 text-white bg-black/60 hover:bg-black/90 p-2.5 rounded-full transition border border-white/20">
                    <i data-lucide="x" class="w-4.5 h-4.5"></i>
                </button>

                <!-- Title Badge -->
                <template x-if="activeVideoTitle">
                    <div class="absolute top-4 left-5 z-20 pointer-events-none max-w-[70%]">
                        <span class="text-xs font-semibold text-white/90 bg-black/60 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/10 shadow truncate block" x-text="activeVideoTitle"></span>
                    </div>
                </template>

                <!-- HTML5 Native Player (for MOV, MP4, WebM, etc.) -->
                <template x-if="activePlatform === 'html5' && activeVideoSrc">
                    <video class="w-full h-full rounded-xl object-contain bg-black" 
                           controls 
                           autoplay 
                           playsinline
                           :poster="activeVideoPoster || ''">
                        <source :src="activeVideoSrc">
                        Your browser does not support the video tag.
                    </video>
                </template>

                <!-- Iframe player (YouTube / Vimeo / Instagram) -->
                <template x-if="activeEmbed">
                    <iframe class="w-full h-full" 
                            :class="activePlatform === 'youtube' ? 'rounded-xl' : 'rounded-2xl'"
                            :src="activeEmbed" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                            allowfullscreen 
                            allowtransparency="true" 
                            scrolling="no"></iframe>
                </template>
            </div>
        </div>


    </div>

    <!-- SMOOTH HARDWARE-ACCELERATED PARALLAX ENGINE -->
    <script>
        (function() {
            function initParallax() {
                const parallaxEls = document.querySelectorAll('[data-parallax-speed]');
                if (!parallaxEls.length) return;

                let ticking = false;

                function updateParallax() {
                    if (window.innerWidth < 1024) {
                        parallaxEls.forEach(el => {
                            if (el.style.transform) {
                                el.style.transform = '';
                            }
                        });
                        ticking = false;
                        return;
                    }

                    const viewportHeight = window.innerHeight;

                    parallaxEls.forEach(el => {
                        const speed = parseFloat(el.getAttribute('data-parallax-speed') || '0.1');
                        const rect = el.getBoundingClientRect();

                        if (rect.bottom >= -350 && rect.top <= viewportHeight + 350) {
                            const elementCenter = rect.top + rect.height / 2;
                            const distanceFromCenter = elementCenter - viewportHeight / 2;
                            const translateY = (distanceFromCenter * speed * -1).toFixed(1);
                            
                            el.style.transform = `translate3d(0, ${translateY}px, 0)`;
                        }
                    });

                    ticking = false;
                }

                window.addEventListener('scroll', function() {
                    if (!ticking) {
                        window.requestAnimationFrame(updateParallax);
                        ticking = true;
                    }
                }, { passive: true });

                window.addEventListener('resize', updateParallax, { passive: true });
                updateParallax();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initParallax);
            } else {
                initParallax();
            }
        })();
    </script>

    <!-- PREVENT REDIRECTION EXCEPT ON 'View All Projects' -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const targetSections = [
                '#portfolio-section',
                '#why-kksb-section',
                '#cinematic-banner-section',
                '#showreel-section',
                'footer'
            ];
            
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a');
                if (!link) return;
                
                // Check if the link is within any of our target sections
                const isTargetSection = targetSections.some(selector => link.closest(selector));
                if (isTargetSection) {
                    // Allow redirect on specific links
                    const text = link.textContent.trim();
                    if (text.includes('View All Projects') || 
                        text.includes('Meet The Studio Team') || 
                        text.includes('Explore Portfolio') ||
                        link.closest('footer')) {
                        return; // Allow redirect
                    }
                    
                    // Otherwise, prevent redirect
                    e.preventDefault();
                }
            }, true); // Use capture phase to intercept click events early
        });
    </script>

    <!-- DISABLE HOVER EFFECTS ON TOUCH DEVICES & MOBILE VIEW FOR HOME PAGE -->
    <script>
        (function() {
            let observer = null;
            let originalClassesMap = new Map();

            function getOriginalClasses(el) {
                if (originalClassesMap.has(el)) {
                    return originalClassesMap.get(el);
                }
                const classes = Array.from(el.classList);
                originalClassesMap.set(el, classes);
                return classes;
            }

            function updateHoverClasses() {
                const isMobile = (window.innerWidth < 1024) || ('ontouchstart' in window) || (navigator.maxTouchPoints > 0) || (navigator.msMaxTouchPoints > 0);
                
                if (isMobile) {
                    // Strip hover classes
                    document.querySelectorAll('*').forEach(el => {
                        if (!el || !el.classList) return;
                        const classesToRemove = [];
                        for (let i = 0; i < el.classList.length; i++) {
                            const className = el.classList[i];
                            if (className.includes('hover:')) {
                                classesToRemove.push(className);
                            }
                        }
                        if (classesToRemove.length > 0) {
                            getOriginalClasses(el);
                            el.classList.remove(...classesToRemove);
                        }
                    });

                    // Start observer if not active
                    if (!observer) {
                        observer = new MutationObserver((mutations) => {
                            mutations.forEach((mutation) => {
                                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                                    const el = mutation.target;
                                    observer.disconnect();
                                    
                                    const classesToRemove = [];
                                    for (let i = 0; i < el.classList.length; i++) {
                                        const className = el.classList[i];
                                        if (className.includes('hover:')) {
                                            classesToRemove.push(className);
                                        }
                                    }
                                    if (classesToRemove.length > 0) {
                                        el.classList.remove(...classesToRemove);
                                    }
                                    
                                    observer.observe(document.documentElement, {
                                        attributes: true,
                                        childList: true,
                                        subtree: true,
                                        attributeFilter: ['class']
                                    });
                                } else if (mutation.type === 'childList') {
                                    mutation.addedNodes.forEach((node) => {
                                        if (node.nodeType === 1) {
                                            const processNode = (el) => {
                                                const classesToRemove = [];
                                                for (let i = 0; i < el.classList.length; i++) {
                                                    const className = el.classList[i];
                                                    if (className.includes('hover:')) {
                                                        classesToRemove.push(className);
                                                    }
                                                }
                                                if (classesToRemove.length > 0) {
                                                    el.classList.remove(...classesToRemove);
                                                }
                                            };
                                            processNode(node);
                                            node.querySelectorAll('*').forEach(processNode);
                                        }
                                    });
                                }
                            });
                        });

                        observer.observe(document.documentElement, {
                            attributes: true,
                            childList: true,
                            subtree: true,
                            attributeFilter: ['class']
                        });
                    }
                } else {
                    // Restore original hover classes if we are back on desktop
                    if (observer) {
                        observer.disconnect();
                        observer = null;
                    }
                    originalClassesMap.forEach((classes, el) => {
                        if (el && el.classList) {
                            classes.forEach(className => {
                                if (className.includes('hover:') && !el.classList.contains(className)) {
                                    el.classList.add(className);
                                }
                            });
                        }
                    });
                    originalClassesMap.clear();
                }
            }

            // Run initial check
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', updateHoverClasses);
            } else {
                updateHoverClasses();
            }

            // Watch for resize events
            window.addEventListener('resize', updateHoverClasses);
        })();

        // Disable right click on home page
        document.addEventListener('contextmenu', event => event.preventDefault());
    </script>
</x-frontend-layout>
