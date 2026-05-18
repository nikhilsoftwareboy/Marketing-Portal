<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MarketPortal 🚀</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Vite Styles and Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-900 font-sans selection:bg-indigo-500 selection:text-white">

    <!-- Navigation Bar -->
    <nav class="absolute top-0 left-0 right-0 z-50 py-6 px-6 lg:px-12 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="text-xl font-extrabold tracking-tight text-slate-900">
                MarketPortal <span class="text-indigo-600">🚀</span>
            </span>
        </div>

        <div class="flex items-center gap-6">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-full hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 transition-all shadow-sm hover:shadow-md">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen flex flex-col items-center justify-center pt-32 pb-16 px-6 relative overflow-hidden">
        
        <!-- Background decorative elements -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-50 rounded-full blur-3xl opacity-50 pointer-events-none -z-10"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-slate-100 rounded-full blur-3xl opacity-70 pointer-events-none -z-10 translate-x-1/3 -translate-y-1/3"></div>

        <!-- Hero Section -->
        <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" 
             x-show="show" 
             x-transition:enter="transition ease-out duration-1000 transform" 
             x-transition:enter-start="opacity-0 translate-y-12" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;"
             class="text-center w-full max-w-4xl mx-auto z-10">
            
            <h1 class="text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                The Intelligent Engine for <br class="hidden sm:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Modern Affiliate Marketing.</span>
            </h1>
            
            <p class="text-lg text-slate-600 max-w-2xl mx-auto mt-6 leading-relaxed">
                Connect world-class brands with elite affiliates. Create campaigns, generate unique tracking links, and measure live analytics with unparalleled precision.
            </p>

            <!-- Primary Actions -->
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 text-base font-semibold text-white bg-indigo-600 rounded-2xl hover:bg-indigo-700 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 transition-all shadow-lg hover:shadow-indigo-500/30">
                    Get Started as Affiliate
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 text-base font-semibold text-slate-700 bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all shadow-sm hover:shadow">
                    For Brands/Admins
                </a>
            </div>
        </div>

        <!-- Features Grid -->
        <div x-data="{ showCards: false }" x-init="setTimeout(() => showCards = true, 400)"
             x-show="showCards"
             x-transition:enter="transition ease-out duration-1000 transform" 
             x-transition:enter-start="opacity-0 translate-y-12" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;"
             class="w-full max-w-6xl mx-auto mt-24 z-10">
             
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-indigo-100 transition-all group">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Create Campaigns</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Admins can instantly spin up promotional campaigns, set commission rates, and manage target destinations effortlessly.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-purple-100 transition-all group">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Instant Link Tracking</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Affiliates generate unique, collision-proof alphanumeric tracking links with a single click, ready for distribution.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-100 transition-all group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Real-time Analytics</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Watch your dashboard metrics calculate total clicks, track unique IPs, and dynamically update earnings in real-time.
                    </p>
                </div>

            </div>
        </div>
    </main>

</body>
</html>
