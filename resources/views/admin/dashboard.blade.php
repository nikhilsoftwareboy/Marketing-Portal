<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8" 
             x-data="{ 
                 show: false,
                 editOpen: false,
                 editId: null,
                 editName: '',
                 editDesc: '',
                 editUrl: '',
                 editCommission: 0,
                 openEdit(campaign) {
                     this.editId = campaign.id;
                     this.editName = campaign.name;
                     this.editDesc = campaign.description || '';
                     this.editUrl = campaign.target_url;
                     this.editCommission = campaign.commission_amount;
                     this.editOpen = true;
                 },
                 blockOpen: false,
                 blockUserId: null,
                 blockUserName: '',
                 blockReason: '',
                 openBlock(user) {
                     this.blockUserId = user.id;
                     this.blockUserName = user.name;
                     this.blockReason = '';
                     this.blockOpen = true;
                 }
             }" 
             x-init="setTimeout(() => show = true, 100)"
             x-show="show" 
             x-transition:enter="transition ease-out duration-700" 
             x-transition:enter-start="opacity-0 translate-y-8" 
             x-transition:enter-end="opacity-100 translate-y-0"
             style="display: none;">
            
            <div class="mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-medium text-slate-800">Overview</h3>
                    <button onclick="document.getElementById('create-campaign-form').scrollIntoView({ behavior: 'smooth' }); document.getElementById('name').focus();" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm font-medium text-sm">
                        Create Campaign
                    </button>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl flex items-center gap-3 border border-emerald-100 shadow-sm transition-all duration-300">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 text-rose-700 border border-rose-100 rounded-xl flex flex-col gap-1 shadow-sm">
                        <div class="flex items-center gap-3 font-medium">
                            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Action Failed:
                        </div>
                        <ul class="list-disc list-inside text-sm ml-8">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <!-- Total Registered Users Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-amber-600 transition-colors">Registered Users</p>
                            <div class="p-3 bg-amber-50 rounded-xl">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">{{ $totalUsers }}</p>
                        </div>
                    </div>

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

                    <!-- Spend on Users Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-300 group">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider group-hover:text-emerald-600 transition-colors">Spend on Users</p>
                            <div class="p-3 bg-emerald-50 rounded-xl">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-4xl font-bold text-slate-900">${{ number_format($totalSpend, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
                <!-- Traffic Chart -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:col-span-2 hover:shadow-md transition-shadow duration-300">
                    <h4 class="text-md font-semibold text-slate-800 mb-4">Click Traffic Trend (Last 7 Days)</h4>
                    <div id="traffic-chart" class="min-h-[250px]"></div>
                </div>
                
                <!-- Device breakdown -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 hover:shadow-md transition-shadow duration-300">
                    <h4 class="text-md font-semibold text-slate-800 mb-4">Device breakdown Audit</h4>
                    <div id="device-chart" class="min-h-[250px] flex items-center justify-center"></div>
                </div>
            </div>

            <!-- Payout Approval Panel -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8 hover:shadow-md transition-shadow duration-300">
                <div class="px-8 py-6 border-b border-slate-100">
                    <h3 class="text-lg font-medium text-slate-800">Pending Payout Requests</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Affiliate</th>
                                <th class="px-8 py-4 font-medium">Method</th>
                                <th class="px-8 py-4 font-medium">Amount</th>
                                <th class="px-8 py-4 font-medium">Request Date</th>
                                <th class="px-8 py-4 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($pendingPayouts as $payout)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $payout->user->name }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $payout->user->email }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="px-2 py-1 bg-slate-100 text-slate-700 text-xs font-semibold rounded">{{ $payout->payout_method }}</span>
                                        @if($payout->notes)
                                            <div class="text-xs text-slate-400 mt-1">Note: {{ $payout->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 font-bold text-slate-800">${{ number_format($payout->amount, 2) }}</td>
                                    <td class="px-8 py-5 text-slate-500 text-sm">{{ $payout->created_at->diffForHumans() }}</td>
                                    <td class="px-8 py-5 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.payouts.update', $payout->id) }}" method="POST" class="inline-block mr-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition-colors shadow-sm">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.payouts.update', $payout->id) }}" method="POST" class="inline-block" onsubmit="const notes = prompt('Enter rejection reason:'); if (!notes) return false; this.admin_notes.value = notes;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <input type="hidden" name="admin_notes" value="">
                                            <button type="submit" class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition-colors shadow-sm">
                                                Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center text-slate-400">
                                        No pending payout requests.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Manage Campaigns Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8 hover:shadow-md transition-shadow duration-300">
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <h3 class="text-lg font-medium text-slate-800">Manage Campaigns</h3>
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-72">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search campaigns..." class="w-full text-sm rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm">
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Campaign</th>
                                <th class="px-8 py-4 font-medium">Target URL</th>
                                <th class="px-8 py-4 font-medium">Commission</th>
                                <th class="px-8 py-4 font-medium">Links Active</th>
                                <th class="px-8 py-4 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($campaigns as $campaign)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $campaign->name }}</div>
                                        @if($campaign->description)
                                            <div class="text-xs text-slate-500 mt-1 max-w-xs md:max-w-md truncate">{{ $campaign->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5">
                                        <a href="{{ $campaign->target_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm inline-flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            {{ Str::limit($campaign->target_url, 30) }}
                                        </a>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            ${{ number_format($campaign->commission_amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-slate-500 text-sm">
                                        <span class="font-semibold text-slate-700">{{ $campaign->affiliate_links_count }}</span> active links
                                    </td>
                                    <td class="px-8 py-5 text-right whitespace-nowrap font-medium text-sm">
                                        <button type="button" 
                                                @click="openEdit({{ json_encode([
                                                    'id' => $campaign->id,
                                                    'name' => $campaign->name,
                                                    'description' => $campaign->description ?? '',
                                                    'target_url' => $campaign->target_url,
                                                    'commission_amount' => (float)$campaign->commission_amount,
                                                ]) }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 transition-colors mr-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.campaigns.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this campaign? This will also delete all generated affiliate links and click logs associated with it.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">No campaigns found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($campaigns->hasPages())
                    <div class="px-8 py-4 border-t border-slate-100 bg-slate-50">
                        {{ $campaigns->links() }}
                    </div>
                @endif
            </div>

            <!-- Create Campaign Form -->
            <div id="create-campaign-form" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8 hover:shadow-md transition-shadow duration-300">
                <div class="px-8 py-6 border-b border-slate-100">
                    <h3 class="text-lg font-medium text-slate-800">Create a New Campaign</h3>
                </div>
                <div class="p-8">
                    <form action="{{ route('admin.campaigns.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1 md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Campaign Name</label>
                                <input type="text" name="name" id="name" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="e.g., Summer Sale 2026">
                            </div>
                            
                            <div class="col-span-1 md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                <textarea name="description" id="description" rows="3" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" placeholder="Brief details about the campaign..."></textarea>
                            </div>

                            <div>
                                <label for="target_url" class="block text-sm font-medium text-slate-700 mb-1">Target URL</label>
                                <input type="url" name="target_url" id="target_url" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="https://example.com/landing-page">
                            </div>

                            <div>
                                <label for="commission_amount" class="block text-sm font-medium text-slate-700 mb-1">Commission Amount ($)</label>
                                <input type="number" step="0.01" min="0" name="commission_amount" id="commission_amount" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="50.00">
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
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8 hover:shadow-md transition-shadow duration-300">
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <h3 class="text-lg font-medium text-slate-800">Recent Clicks (Live Analytics)</h3>
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-72">
                        <input type="text" name="click_search" value="{{ $clickSearch }}" placeholder="Search clicks by user/campaign/IP..." class="w-full text-sm rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm">
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">Affiliate</th>
                                <th class="px-8 py-4 font-medium">Campaign</th>
                                <th class="px-8 py-4 font-medium">Metadata & IP</th>
                                <th class="px-8 py-4 font-medium text-right">Time</th>
                                <th class="px-8 py-4 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentClicks as $click)
                                <tr class="hover:bg-slate-50 transition-colors {{ $click->is_suspicious ? 'bg-red-50/30' : '' }}">
                                    <td class="px-8 py-5">
                                        <div class="font-medium text-slate-900">{{ $click->affiliateLink->user->name }}</div>
                                        <div class="text-sm text-slate-500 mt-1 font-mono text-xs bg-slate-100 inline-block px-2 py-0.5 rounded">{{ $click->affiliateLink->unique_code }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-slate-900 font-medium">{{ $click->affiliateLink->campaign->name }}</div>
                                        @if($click->is_suspicious)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100 mt-1">
                                                <svg class="w-3 h-3 text-rose-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                Flagged Spam
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100 mt-1">
                                                Verified Click
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                            {{ $click->browser }} ({{ $click->device }})
                                        </span>
                                        <div class="text-xs text-slate-400 mt-1.5 font-mono">IP: {{ $click->ip_address }}</div>
                                    </td>
                                    <td class="px-8 py-5 text-slate-500 text-sm text-right whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($click->clicked_at)->diffForHumans() }}
                                    </td>
                                    <td class="px-8 py-5 text-right whitespace-nowrap text-sm font-medium">
                                        <form action="{{ route('admin.clicks.destroy', $click->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this click log? This action cannot be undone.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors focus:outline-none">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">No click records match your search query.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($recentClicks->hasPages())
                    <div class="px-8 py-4 border-t border-slate-100 bg-slate-50">
                        {{ $recentClicks->links() }}
                    </div>
                @endif
            </div>

            <!-- Registered Users Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-8 hover:shadow-md transition-shadow duration-300">
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <h3 class="text-lg font-medium text-slate-800">Registered Users</h3>
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="w-full md:w-72">
                        <input type="text" name="user_search" value="{{ $userSearch }}" placeholder="Search users by name/email..." class="w-full text-sm rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm">
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                <th class="px-8 py-4 font-medium">User</th>
                                <th class="px-8 py-4 font-medium">Email & Joined</th>
                                <th class="px-8 py-4 font-medium">Status</th>
                                <th class="px-8 py-4 font-medium">Unblock Appeal</th>
                                <th class="px-8 py-4 font-medium text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50 transition-colors {{ $user->is_blocked ? 'bg-amber-50/20' : '' }}">
                                    <td class="px-8 py-5">
                                        <div class="font-semibold text-slate-900">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">Role: <span class="capitalize font-semibold text-slate-600">{{ $user->role }}</span></div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="text-slate-700 text-sm">{{ $user->email }}</div>
                                        <div class="text-xs text-slate-400 mt-1">Joined: {{ $user->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-8 py-5">
                                        @if($user->is_blocked)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                                Blocked
                                            </span>
                                            @if($user->block_reason)
                                                <div class="text-xs text-slate-500 mt-1 max-w-xs truncate" title="{{ $user->block_reason }}">Reason: {{ $user->block_reason }}</div>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5">
                                        @if($user->unblock_request)
                                            <div class="bg-indigo-50/70 border border-indigo-100 rounded-xl p-3 max-w-xs md:max-w-sm">
                                                <div class="flex items-center gap-1.5 text-indigo-700 text-xs font-bold uppercase tracking-wider mb-1.5">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                    Appeal Message:
                                                </div>
                                                <p class="text-slate-700 text-xs leading-relaxed font-medium italic">"{{ $user->unblock_request }}"</p>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">None</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right whitespace-nowrap text-sm font-medium">
                                        @if($user->is_blocked)
                                            <form action="{{ route('admin.users.unblock', $user->id) }}" method="POST" class="inline-block mr-2">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700 transition-colors shadow-sm">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                                    Unblock
                                                </button>
                                            </form>
                                        @else
                                            <button type="button"
                                                    @click="openBlock({{ json_encode([
                                                        'id' => $user->id,
                                                        'name' => $user->name,
                                                    ]) }})"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-800 text-white hover:bg-slate-900 transition-colors mr-2 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                                Block
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user account? This will also remove all generated affiliate links and click logs associated with them. This action is irreversible.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors focus:outline-none">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-50 mb-4">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">No registered users match your search query.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                    <div class="px-8 py-4 border-t border-slate-100 bg-slate-50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

            <!-- Edit Campaign Modal -->
            <div x-show="editOpen" 
                 class="fixed inset-0 z-50 overflow-y-auto" 
                 x-cloak
                 style="display: none;">
                <!-- Backdrop -->
                <div x-show="editOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="editOpen = false"
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

                <!-- Modal Content Wrapper -->
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="editOpen" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl border border-slate-100 transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        
                        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <h3 class="text-lg font-semibold text-slate-800">Edit Campaign</h3>
                            <button @click="editOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <form :action="'/admin/campaigns/' + editId" method="POST" class="p-6 space-y-6">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="edit_name" class="block text-sm font-medium text-slate-700 mb-1">Campaign Name</label>
                                <input type="text" name="name" id="edit_name" x-model="editName" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="e.g., Summer Sale 2026">
                            </div>

                            <div>
                                <label for="edit_description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                <textarea name="description" id="edit_description" rows="3" x-model="editDesc" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" placeholder="Brief details about the campaign..."></textarea>
                            </div>

                            <div>
                                <label for="edit_target_url" class="block text-sm font-medium text-slate-700 mb-1">Target URL</label>
                                <input type="url" name="target_url" id="edit_target_url" x-model="editUrl" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="https://example.com/landing-page">
                            </div>

                            <div>
                                <label for="edit_commission_amount" class="block text-sm font-medium text-slate-700 mb-1">Commission Amount ($)</label>
                                <input type="number" step="0.01" min="0" name="commission_amount" id="edit_commission_amount" x-model="editCommission" class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" required placeholder="50.00">
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                                <button type="button" @click="editOpen = false" class="px-5 py-2.5 bg-white text-slate-700 font-medium rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                                    Cancel
                                </button>
                                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition-colors shadow-sm flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Block User Modal -->
            <div x-show="blockOpen" 
                 class="fixed inset-0 z-50 overflow-y-auto" 
                 x-cloak
                 style="display: none;">
                <!-- Backdrop -->
                <div x-show="blockOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="blockOpen = false"
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

                <!-- Modal Content Wrapper -->
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="blockOpen" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl border border-slate-100 transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        
                        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <h3 class="text-lg font-semibold text-slate-800">
                                Block User: <span x-text="blockUserName" class="text-indigo-600 font-bold"></span>
                            </h3>
                            <button @click="blockOpen = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <form :action="'/admin/users/' + blockUserId + '/block'" method="POST" class="p-6 space-y-6">
                            @csrf

                            <div>
                                <label for="block_reason" class="block text-sm font-medium text-slate-700 mb-1">Reason for Blocking</label>
                                <textarea name="block_reason" id="block_reason" rows="4" x-model="blockReason" required class="w-full rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm text-sm" placeholder="Explain the reason for restricting this account (e.g., Guide violations, spamming clicks)..."></textarea>
                                <p class="text-xs text-slate-400 mt-1.5">This message will be shown to the user on their blocked login screen.</p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                                <button type="button" @click="blockOpen = false" class="px-5 py-2.5 bg-white text-slate-700 font-medium rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors text-sm">
                                    Cancel
                                </button>
                                <button type="submit" class="px-5 py-2.5 bg-red-600 text-white font-medium rounded-xl hover:bg-red-700 transition-colors shadow-sm flex items-center gap-1.5 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                    Restrict Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ApexCharts Configurations -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Line Chart: Clicks Traffic Trend
            var trafficOptions = {
                chart: {
                    type: 'area',
                    height: 250,
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                colors: ['#6366f1'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [0, 100]
                    }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                series: [{
                    name: 'Clicks',
                    data: @json($trafficCounts)
                }],
                xaxis: {
                    categories: @json($trafficDates),
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) { return Math.round(val); }
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                }
            };
            var trafficChart = new ApexCharts(document.querySelector("#traffic-chart"), trafficOptions);
            trafficChart.render();

            // Donut Chart: Device Breakdown
            var deviceOptions = {
                chart: {
                    type: 'donut',
                    height: 250
                },
                labels: @json($deviceLabels),
                series: @json($deviceCounts),
                colors: ['#6366f1', '#10b981', '#f59e0b'],
                legend: { position: 'bottom' },
                dataLabels: { enabled: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total Clicks',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce(function(a, b) {
                                            return a + b;
                                        }, 0);
                                    }
                                }
                            }
                        }
                    }
                }
            };
            var deviceChart = new ApexCharts(document.querySelector("#device-chart"), deviceOptions);
            deviceChart.render();
        });
    </script>
</x-app-layout>
