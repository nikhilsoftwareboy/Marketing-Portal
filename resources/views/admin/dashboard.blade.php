<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Admin Dashboard') }}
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
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-medium text-slate-800">Overview</h3>
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm font-medium text-sm">
                        Create Campaign
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Active Campaigns Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Active Campaigns</p>
                            <div class="p-3 bg-indigo-50 rounded-xl">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ $activeCampaigns }}</p>
                        </div>
                    </div>

                    <!-- Total Affiliate Links Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-blue-600 transition-colors">Total Affiliate Links</p>
                            <div class="p-3 bg-blue-50 rounded-xl">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ $totalAffiliateLinks }}</p>
                        </div>
                    </div>

                    <!-- Total System Clicks Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-purple-600 transition-colors">Total System Clicks</p>
                            <div class="p-3 bg-purple-50 rounded-xl">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ number_format($totalSystemClicks) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create Campaign Form -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8">
                <div class="px-8 py-6 border-b border-slate-100">
                    <h3 class="text-lg font-medium text-slate-800">Create a New Campaign</h3>
                </div>
                <div class="p-8">
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.campaigns.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Campaign Name</label>
                                <input type="text" name="name" id="name" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="e.g., Summer Sale 2026">
                            </div>
                            
                            <div class="col-span-1 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                <textarea name="description" id="description" rows="3" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" placeholder="Brief details about the campaign..."></textarea>
                            </div>

                            <div>
                                <label for="target_url" class="block text-sm font-medium text-slate-700 mb-1">Target URL</label>
                                <input type="url" name="target_url" id="target_url" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="https://example.com/landing-page">
                            </div>

                            <div>
                                <label for="commission_amount" class="block text-sm font-medium text-slate-700 mb-1">Commission Amount ($)</label>
                                <input type="number" step="0.01" min="0" name="commission_amount" id="commission_amount" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="50.00">
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-all shadow-sm hover:shadow flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Save Campaign
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Clicks Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-medium text-slate-800">Recent Clicks (Live Analytics)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Affiliate</th>
                                <th class="px-8 py-4 font-medium">Campaign</th>
                                <th class="px-8 py-4 font-medium">IP Address</th>
                                <th class="px-8 py-4 font-medium text-right">Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentClicks as $click)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $click->affiliateLink->user->name }}</div>
                                        <div class="text-sm text-slate-500 mt-1 font-mono text-xs bg-slate-100 inline-block px-2 py-0.5 rounded">{{ $click->affiliateLink->unique_code }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-slate-900 font-medium">{{ $click->affiliateLink->campaign->name }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-medium bg-slate-100 text-slate-700">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                            {{ $click->ip_address }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-slate-500 text-sm text-right whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($click->clicked_at)->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">No clicks recorded yet.</p>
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
