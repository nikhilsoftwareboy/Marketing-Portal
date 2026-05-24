<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ auth()->user()->role === 'admin' ? __('Affiliate Ledger & System Payouts') : __('My Payment Dashboard') }}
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
                        Withdrawal Failed:
                    </div>
                    <ul class="list-disc list-inside text-sm ml-8">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 2-Column Financial Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- COLUMN 1: Wallet & Withdrawal Request Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 hover:shadow-md transition-shadow duration-300 lg:col-span-1">
                    <h4 class="text-md font-semibold text-slate-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        {{ auth()->user()->role === 'admin' ? 'System Payout Balances' : 'Wallet & Withdrawals' }}
                    </h4>
                    
                    <div class="mb-6 p-5 rounded-2xl {{ auth()->user()->role === 'admin' ? 'bg-indigo-50/50 border border-indigo-100/30' : 'bg-emerald-50/50 border border-emerald-100/50' }}">
                        <div class="text-xs text-slate-500 font-medium uppercase tracking-wider mb-1">
                            {{ auth()->user()->role === 'admin' ? 'Pending System Payouts' : 'Available Balance' }}
                        </div>
                        <div class="text-3xl font-extrabold text-slate-900">${{ number_format($walletBalance, 2) }}</div>
                        
                        @if(auth()->user()->role !== 'admin')
                            <div class="flex justify-between text-xs text-slate-500 mt-4 pt-4 border-t border-slate-200/50">
                                <div>Already Paid: <span class="font-semibold text-slate-800">${{ number_format($totalPaid, 2) }}</span></div>
                            </div>
                        @else
                            <div class="flex justify-between text-xs text-slate-500 mt-4 pt-4 border-t border-slate-200/50">
                                <div>Total System Paid: <span class="font-semibold text-slate-800">${{ number_format($totalPaid, 2) }}</span></div>
                            </div>
                        @endif
                    </div>

                    @if(auth()->user()->role !== 'admin')
                        <!-- Payout Request Form -->
                        <form action="{{ route('affiliate.payouts.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="amount" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Request Amount ($)</label>
                                <input type="number" step="0.01" min="10" max="{{ $walletBalance }}" name="amount" id="amount" required class="w-full text-sm rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" placeholder="Min $10.00">
                            </div>
                            <div>
                                <label for="payout_method" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Method</label>
                                <select name="payout_method" id="payout_method" required class="w-full text-sm rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm">
                                    <option value="PayPal">PayPal</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Stripe">Stripe</option>
                                </select>
                            </div>
                            <div>
                                <label for="notes" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Payout Account Info</label>
                                <textarea name="notes" id="notes" rows="3" required class="w-full text-xs rounded-xl border-slate-200 focus:indigo-500 focus:ring-indigo-500 transition-colors shadow-sm" placeholder="e.g. your paypal email or bank IBAN details"></textarea>
                            </div>
                            <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/10 flex items-center justify-center gap-1.5 focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Request Withdrawal
                            </button>
                        </form>
                    @else
                        <div class="text-xs text-slate-400 text-center py-12 border border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                            Administrators cannot submit payout withdrawal requests.
                        </div>
                    @endif
                </div>

                <!-- COLUMN 2: Payout Request History Ledger -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition-shadow duration-300 lg:col-span-2">
                    <div class="px-8 py-6 border-b border-slate-100">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            {{ auth()->user()->role === 'admin' ? 'Global Payout Ledger History' : 'Your Payout Requests History' }}
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-sm text-slate-500 uppercase tracking-wider">
                                    @if(auth()->user()->role === 'admin')
                                        <th class="px-8 py-4 font-medium">Affiliate</th>
                                    @endif
                                    <th class="px-8 py-4 font-medium">Amount</th>
                                    <th class="px-8 py-4 font-medium">Method</th>
                                    <th class="px-8 py-4 font-medium">Status</th>
                                    <th class="px-8 py-4 font-medium">Date</th>
                                    <th class="px-8 py-4 font-medium text-right">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($payoutsHistory as $payout)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        @if(auth()->user()->role === 'admin')
                                            <td class="px-8 py-5">
                                                <div class="font-medium text-slate-900">{{ $payout->user->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $payout->user->email }}</div>
                                            </td>
                                        @endif
                                        <td class="px-8 py-5 font-bold text-slate-800">${{ number_format($payout->amount, 2) }}</td>
                                        <td class="px-8 py-5">
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded">{{ $payout->payout_method }}</span>
                                        </td>
                                        <td class="px-8 py-5">
                                            @if($payout->status === 'approved')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                    Paid Out
                                                </span>
                                            @elseif($payout->status === 'rejected')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                                    Pending Review
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-slate-500 text-sm">
                                            {{ $payout->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-8 py-5 text-right text-xs text-slate-500 font-mono">
                                            {{ Str::limit($payout->notes, 45) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="px-8 py-12 text-center text-slate-400">
                                            No payout transaction history yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
