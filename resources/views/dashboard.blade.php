<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl tracking-tight bg-gradient-to-r from-slate-100 via-slate-300 to-indigo-200 bg-clip-text text-transparent">
            {{ __('HelpDesk Overview Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Quick Stat Widgets Banner -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Open Tickets -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between transition hover:border-slate-700/80">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Open & New</p>
                        <p class="text-3xl font-black text-slate-100 mt-2">{{ $stats['open'] + $stats['new'] }}</p>
                    </div>
                    <div class="p-3 bg-indigo-500/10 border border-indigo-500/20 rounded-xl text-indigo-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                </div>

                <!-- In Progress -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between transition hover:border-slate-700/80">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">In Progress</p>
                        <p class="text-3xl font-black text-slate-100 mt-2">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="p-3 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Resolved -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between transition hover:border-slate-700/80">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Resolved</p>
                        <p class="text-3xl font-black text-slate-100 mt-2">{{ $stats['resolved'] }}</p>
                    </div>
                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Total Managed -->
                <div class="bg-slate-900/60 backdrop-blur-md p-6 rounded-2xl border border-slate-800 shadow-xl flex items-center justify-between transition hover:border-slate-700/80">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Tickets</p>
                        <p class="text-3xl font-black text-slate-100 mt-2">{{ $stats['total'] }}</p>
                    </div>
                    <div class="p-3 bg-blue-500/10 border border-blue-500/20 rounded-xl text-blue-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Welcome Widget Banner -->
            <div class="relative overflow-hidden rounded-3xl p-8 bg-gradient-to-r from-indigo-950 via-slate-900 to-indigo-950 border border-indigo-500/20 shadow-2xl flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(120,119,198,0.18),rgba(255,255,255,0))]"></div>
                <div class="space-y-2 text-center md:text-left relative z-10">
                    <h3 class="text-2xl font-extrabold text-slate-100 tracking-tight">Welcome back, {{ Auth::user()->name }}!</h3>
                    <p class="text-slate-400 text-sm max-w-xl">You are logged in as a <span class="text-indigo-400 font-bold">{{ Auth::user()->roles->pluck('name')->first() }}</span>. Monitor, prioritize, and resolve helpdesk requests in one single place.</p>
                </div>
                <div class="flex space-x-3 relative z-10">
                    @can('create', App\Models\Ticket::class)
                        <a href="{{ route('tickets.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-650/30 transition text-sm">
                            Create a Ticket
                        </a>
                    @endcan
                    <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 bg-slate-800 text-slate-200 font-bold rounded-xl border border-slate-700 hover:bg-slate-700/80 transition text-sm">
                        View Tickets Hub
                    </a>
                </div>
            </div>

            <!-- Main Dashboard split layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Recent Tickets List Table (Colspan 2) -->
                <div class="lg:col-span-2 bg-slate-900/60 backdrop-blur-md rounded-2xl border border-slate-800 shadow-xl p-6 space-y-6">
                    <div class="flex justify-between items-center border-b border-slate-800 pb-4">
                        <h4 class="font-extrabold text-lg text-slate-100">Recent Helpdesk Activity</h4>
                        <a href="{{ route('tickets.index') }}" class="text-xs font-bold text-indigo-400 hover:text-indigo-300 transition uppercase tracking-wider">View All</a>
                    </div>
                    
                    @if($recentTickets->isEmpty())
                        <div class="text-center py-12">
                            <p class="text-slate-500 text-sm font-medium">No recent tickets activity reported.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-800">
                                <thead>
                                    <tr class="text-left text-xs font-bold text-slate-500 uppercase tracking-widest">
                                        <th class="pb-3">Ticket</th>
                                        <th class="pb-3">Priority</th>
                                        <th class="pb-3">Status</th>
                                        <th class="pb-3 text-right">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800/65">
                                    @foreach($recentTickets as $ticket)
                                        <tr class="group hover:bg-slate-800/20 transition">
                                            <td class="py-4">
                                                <span class="text-xs font-bold text-indigo-400">#{{ $ticket->ticket_number }}</span>
                                                <p class="text-sm font-bold text-slate-200 truncate max-w-xs mt-0.5 group-hover:text-slate-100 transition">{{ $ticket->subject }}</p>
                                            </td>
                                            <td class="py-4">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                                    {{ $ticket->priority }}
                                                </span>
                                            </td>
                                            <td class="py-4">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                                    {{ $ticket->status }}
                                                </span>
                                            </td>
                                            <td class="py-4 text-right">
                                                <a href="{{ route('tickets.show', $ticket->id) }}" class="text-xs font-bold text-indigo-400 hover:text-indigo-300 transition">Manage</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- System quick guide sidebar -->
                <div class="bg-slate-900/60 backdrop-blur-md rounded-2xl border border-slate-800 shadow-xl p-6 space-y-6">
                    <h4 class="font-extrabold text-lg text-slate-100 border-b border-slate-800 pb-4">Workspace Guide</h4>
                    
                    <div class="space-y-6 text-sm text-slate-400">
                        <div class="flex items-start space-x-3.5">
                            <span class="flex-shrink-0 w-6 h-6 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs">1</span>
                            <p class="leading-relaxed"><strong class="text-slate-200">Admin</strong> can create Categories and assign Support Agents to incoming customer tickets.</p>
                        </div>
                        <div class="flex items-start space-x-3.5">
                            <span class="flex-shrink-0 w-6 h-6 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs">2</span>
                            <p class="leading-relaxed"><strong class="text-slate-200">Support Agents</strong> update Ticket Status, priority, and append internal notes or public replies.</p>
                        </div>
                        <div class="flex items-start space-x-3.5">
                            <span class="flex-shrink-0 w-6 h-6 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs">3</span>
                            <p class="leading-relaxed"><strong class="text-slate-200">Customers</strong> submit tickets, view current progress history, and add responses directly.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
