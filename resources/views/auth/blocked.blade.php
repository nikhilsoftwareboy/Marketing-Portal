<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Blocked - {{ config('app.name', 'Laravel') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-800/80 backdrop-blur-md rounded-3xl border border-slate-700/50 p-8 shadow-2xl relative overflow-hidden transition-all duration-300 hover:shadow-indigo-500/10">
        
        <!-- Background Gradient Glow -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-rose-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <div class="flex flex-col items-center text-center">
            <!-- Icon -->
            <div class="w-16 h-16 bg-rose-500/10 border border-rose-500/20 rounded-2xl flex items-center justify-center mb-6 animate-bounce">
                <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-2xl font-bold text-slate-100 tracking-tight mb-2">Account Temporarily Suspended</h1>
            <p class="text-sm text-slate-400 mb-6">Hello, {{ $user->name }}. Your affiliate partner account has been restricted by an administrator.</p>

            <!-- Custom Block Reason from Admin -->
            <div class="w-full bg-slate-900/60 rounded-2xl border border-slate-700 p-5 text-left mb-6">
                <div class="text-xs font-semibold text-rose-400 uppercase tracking-wider mb-2">Reason for Block:</div>
                <div class="text-slate-200 text-sm leading-relaxed font-medium">
                    {{ $user->block_reason ?: 'No specific reason provided. Please contact support.' }}
                </div>
            </div>

            <!-- Display Session Alerts -->
            @if(session('success'))
                <div class="w-full mb-6 p-4 bg-emerald-500/10 text-emerald-400 rounded-2xl flex items-center gap-3 border border-emerald-500/20 text-sm font-medium text-left">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Appeal form -->
            <form action="{{ route('blocked.appeal') }}" method="POST" class="w-full text-left space-y-4">
                @csrf
                <div>
                    <label for="unblock_request" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Submit an appeal to the Administrator</label>
                    <textarea 
                        name="unblock_request" 
                        id="unblock_request" 
                        rows="4" 
                        required 
                        class="w-full bg-slate-900/30 border border-slate-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl text-sm text-slate-200 placeholder-slate-500 transition-colors py-3 px-4 resize-none shadow-sm"
                        placeholder="Explain why your account should be unblocked or request assistance..."
                    >{{ $user->unblock_request }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-lg shadow-indigo-600/20 hover:shadow-indigo-600/30 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $user->unblock_request ? 'Update Unblock Appeal' : 'Submit Unblock Appeal' }}
                </button>
            </form>

            <div class="mt-8 border-t border-slate-700/50 w-full pt-6 flex justify-between items-center text-xs">
                <span class="text-slate-500">Partner Portal ID: #{{ $user->id }}</span>
                
                <!-- Authentication Logout -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-indigo-400 font-semibold transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
