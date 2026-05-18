<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Affiliate Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" 
             x-data="{ show: false }" 
             x-init="setTimeout(() => show = true, 100)"
             x-show="show" 
             x-transition:enter="transition ease-out duration-700" 
             x-transition:enter-start="opacity-0 translate-y-8" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;">
            
            <div class="mb-8">
                <h3 class="text-xl font-medium text-slate-800 mb-6">Performance Metrics</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Total Clicks Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Total Clicks</p>
                            <div class="p-3 bg-indigo-50 rounded-xl">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ $totalClicks }}</p>
                        </div>
                    </div>

                    <!-- Conversions Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-green-600 transition-colors">Conversions</p>
                            <div class="p-3 bg-green-50 rounded-xl">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ $conversions }}</p>
                        </div>
                    </div>

                    <!-- Earnings Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-emerald-600 transition-colors">Earnings</p>
                            <div class="p-3 bg-emerald-50 rounded-xl">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">${{ number_format($totalEarnings, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Campaigns Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-slate-800">Available Campaigns</h3>
                </div>
                
                @if(session('success'))
                    <div class="m-6 mb-0 p-4 bg-green-50 text-green-700 rounded-xl flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="m-6 mb-0 p-4 bg-red-50 text-red-700 rounded-xl flex flex-col gap-1">
                        <div class="flex items-center gap-3 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Whoops! Something went wrong.
                        </div>
                        <ul class="list-disc list-inside text-sm ml-8">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Campaign</th>
                                <th class="px-8 py-4 font-medium">Commission</th>
                                <th class="px-8 py-4 font-medium text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($campaigns as $campaign)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $campaign->name }}</div>
                                        <div class="text-sm text-slate-500 mt-1">{{ Str::limit($campaign->description, 60) }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-50 text-emerald-700">
                                            ${{ number_format($campaign->commission_amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        @if(in_array($campaign->id, $userLinks))
                                            @php
                                                $link = auth()->user()->affiliateLinks->where('campaign_id', $campaign->id)->first();
                                                $trackingUrl = route('track.link', $link->unique_code);
                                            @endphp
                                            <div x-data="{ 
                                                    copied: false,
                                                    copy() {
                                                        navigator.clipboard.writeText('{{ $trackingUrl }}').then(() => {
                                                            this.copied = true;
                                                            setTimeout(() => this.copied = false, 2000);
                                                        });
                                                    }
                                                 }">
                                                <button @click="copy" 
                                                        :class="copied ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-medium text-sm transition-colors focus:outline-none">
                                                    <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                                    <svg x-show="copied" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                                                </button>
                                            </div>
                                        @else
                                            <form action="{{ route('affiliate.links.generate') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                                                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium text-sm hover:bg-indigo-700 transition-colors shadow-sm focus:outline-none">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                                    Generate Link
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">No campaigns available right now.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Your Active Links Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-slate-800">Your Active Links</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Campaign</th>
                                <th class="px-8 py-4 font-medium">Tracking Link</th>
                                <th class="px-8 py-4 font-medium text-right">Total Clicks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($activeLinks as $link)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $link->campaign->name }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        @php
                                            $trackingUrl = route('track.link', $link->unique_code);
                                        @endphp
                                        <div x-data="{ 
                                                copied: false,
                                                copy() {
                                                    navigator.clipboard.writeText('{{ $trackingUrl }}').then(() => {
                                                        this.copied = true;
                                                        setTimeout(() => this.copied = false, 2000);
                                                    });
                                                }
                                             }" class="flex items-center gap-3">
                                            <code class="text-sm text-slate-600 bg-slate-100 px-2 py-1 rounded border border-slate-200">{{ $trackingUrl }}</code>
                                            <button @click="copy" 
                                                    :class="copied ? 'text-green-600 bg-green-50' : 'text-slate-500 hover:text-indigo-600 hover:bg-indigo-50'"
                                                    class="p-2 rounded-lg transition-colors focus:outline-none" title="Copy Link">
                                                <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                                <svg x-show="copied" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-bold bg-indigo-50 text-indigo-700">
                                            {{ $link->clicks_count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">You haven't generated any active links yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
