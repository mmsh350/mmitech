@extends('layouts.admin')

@section('admin_content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">Leads Dashboard</h2>
        <p class="text-gray-500 font-medium tracking-tight">Manage solar setup requests from potential customers.</p>
    </div>
</div>

<!-- Leads Table Card -->
<div class="bg-white rounded-3xl shadow-xl shadow-gray-200 overflow-hidden border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Name</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Phone</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Location</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Load</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Created At</th>
                    <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($leads as $lead)
                    <tr class="hover:bg-gray-50/10 transition group">
                        <td class="px-8 py-6">
                            <div class="font-bold text-gray-900">{{ $lead->name }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="inline-flex py-1 px-3 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold border border-gray-200">{{ $lead->phone }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm text-gray-600 font-medium">{{ $lead->location }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="font-bold text-gray-800 text-sm">{{ $lead->total_load }} W</div>
                        </td>
                        <td class="px-8 py-6">
                            @if($lead->status === 'new')
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold tracking-tight">New Lead</span>
                            @elseif($lead->status === 'contacted')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold tracking-tight">Contacted</span>
                            @else
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold tracking-tight">Closed Deal</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="text-sm text-gray-400 font-medium">{{ $lead->created_at->format('M d, Y') }}</div>
                            <div class="text-[10px] text-gray-300 font-bold uppercase tracking-widest">{{ $lead->created_at->format('H:i A') }}</div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <a href="{{ route('admin.leads.show', $lead->id) }}" class="text-gray-400 hover:text-yellow-600 transition p-2 bg-gray-50 rounded-xl">
                                <span class="font-bold text-xs uppercase tracking-widest">View Details &rarr;</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-8 py-20 text-center text-gray-400 font-bold text-lg">
                           <div class="w-16 h-16 bg-gray-50 text-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                               <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                           </div>
                           No leads found yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($leads->hasPages())
        <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
            {{ $leads->links() }}
        </div>
    @endif
</div>
@endsection
