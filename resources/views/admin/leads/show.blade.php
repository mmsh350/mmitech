@extends('layouts.admin')

@section('admin_content')
    <div class="mb-12 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.leads.index') }}"
                class="w-12 h-12 bg-white flex items-center justify-center rounded-2xl shadow-sm border border-gray-100 hover:text-yellow-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 12H5M12 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">Lead: {{ $lead->name }}</h2>
                <p class="text-gray-500 font-medium tracking-tight">Viewing full details for installation request.</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.leads.updateStatus', $lead->id) }}" method="POST"
                class="flex items-center gap-3">
                @csrf
                @method('PATCH')
                <div class="relative">
                    <select name="status" onchange="this.form.submit()"
                        class="appearance-none p-3 pr-3 bg-white border border-gray-200 rounded-2xl font-extrabold text-sm shadow-sm focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none transition cursor-pointer">
                        <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>Mark as New</option>
                        <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Mark as Contacted
                        </option>
                        <option value="closed" {{ $lead->status === 'closed' ? 'selected' : '' }}>Mark as Closed</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </form>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank"
                class="p-3 bg-green-500 hover:bg-green-600 text-white font-bold text-sm rounded-2xl shadow-lg transition duration-300">
                Open WhatsApp
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <!-- Main Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-8 bg-blue-600 rounded-3xl shadow-xl shadow-blue-200 text-white">
                    <h5 class="text-xs uppercase font-extrabold text-white/50 mb-4 tracking-widest">Total Load</h5>
                    <p class="text-3xl font-extrabold leading-tight">{{ $lead->total_load }} <span
                            class="text-sm font-bold opacity-80">Watts</span></p>
                </div>
                <div class="p-8 bg-purple-600 rounded-3xl shadow-xl shadow-purple-200 text-white">
                    <h5 class="text-xs uppercase font-extrabold text-white/50 mb-4 tracking-widest">Daily Energy</h5>
                    <p class="text-3xl font-extrabold leading-tight">{{ $lead->daily_consumption }} <span
                            class="text-sm font-bold opacity-80">Wh</span></p>
                </div>
                <div class="p-8 bg-yellow-500 rounded-3xl shadow-xl shadow-yellow-200 text-white">
                    <h5 class="text-xs uppercase font-extrabold text-white/50 mb-4 tracking-widest">Estimated cost</h5>
                    <p class="text-3xl font-extrabold leading-tight">
                        ₦{{ number_format((float) str_replace(['₦', ','], '', $lead->estimated_cost)) }}</p>
                </div>
            </div>

            <!-- Devices Card -->
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200 overflow-hidden border border-gray-100 p-8 md:p-12">
                <h3
                    class="text-2xl font-extrabold text-gray-900 mb-8 border-b border-gray-100 pb-4 flex items-center gap-3">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Device Breakdown
                </h3>
                <div class="space-y-4">
                    @foreach ($lead->devices as $device)
                        <div
                            class="flex items-center justify-between p-6 bg-gray-50 rounded-3xl border border-transparent hover:border-gray-200 transition">
                            <div class="flex items-center gap-6">
                                <span
                                    class="text-3xl w-16 h-16 bg-white flex items-center justify-center rounded-2xl shadow-sm border border-gray-100 text-yellow-500">{!! $device['icon'] ?? '⚡' !!}</span>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $device['name'] }}</h4>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                                        {{ $device['watt'] }} Watts per unit</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-1">Quantity</span>
                                <span class="text-2xl font-extrabold text-gray-900">x{{ $device['qty'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200 border border-gray-100 p-10">
                <h3 class="text-xl font-extrabold text-gray-900 mb-8 border-b border-gray-100 pb-4">Customer Info</h3>
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Phone Number</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $lead->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Location</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $lead->location }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Status</p>
                        <span
                            class="inline-flex py-1 px-4 bg-gray-100 text-gray-900 rounded-full text-xs font-bold tracking-tight uppercase border border-gray-200">{{ strtoupper($lead->status) }}</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Created Date</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $lead->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800 rounded-3xl p-10 text-white shadow-2xl">
                <h3 class="text-xl font-extrabold mb-8 border-b border-white/10 pb-4">System Recommendation</h3>
                <div class="space-y-8">
                    <div class="flex items-center gap-4">
                        <span class="w-10 h-10 bg-white/10 flex items-center justify-center rounded-xl text-yellow-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">Inverter size</p>
                            <p class="font-bold text-xl">{{ $lead->recommended_inverter }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="w-10 h-10 bg-white/10 flex items-center justify-center rounded-xl text-yellow-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="5"></circle>
                                <path
                                    d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M16.78 7.22l1.42-1.42">
                                </path>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">Solar Panels</p>
                            <p class="font-bold text-xl">{{ $lead->solar_panels }} Units (400W)</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="w-10 h-10 bg-white/10 flex items-center justify-center rounded-xl text-yellow-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <rect width="16" height="10" x="2" y="7" rx="2"></rect>
                                <path d="M22 11v2"></path>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">Battery setup</p>
                            <p class="font-bold text-xl">{{ $lead->battery }} Units (200Ah)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
