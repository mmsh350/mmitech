@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <header class="bg-white py-14 border-b border-gray-100">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center bg-linear-to-b from-yellow-50 to-white rounded-2xl p-12">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                Find the Perfect <span class="text-yellow-600 underline">Solar Setup</span> <br> for Your Home
            </h1>
            <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-2xl mx-auto font-medium">
                Tired of power outages? Get an instant recommendation for the right inverter, panels, and batteries based on
                your needs.
            </p>
            <a href="#calculator"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-4 px-8 rounded-full transition duration-300 inline-flex items-center gap-2">
                Get Started
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M13 5l7 7-7 7M5 12h14"></path>
                </svg>
            </a>
        </div>
    </header>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-900 uppercase tracking-tighter">Solar Journey in 3 Steps
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div
                class="bg-white p-10 rounded-2xl border border-gray-100 text-center transition-all duration-300 group hover:border-yellow-200">
                <div
                    class="w-16 h-16 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-2xl mx-auto mb-8 transition-transform group-hover:scale-110">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black mb-4 text-yellow-600 uppercase tracking-wide">Input Details</h3>
                <p class="text-gray-500 leading-relaxed font-medium">Tell us about your home and the devices you plan to
                    power with sunshine.</p>
            </div>

            <!-- Step 2 -->
            <div
                class="bg-white p-10 rounded-2xl border border-gray-100 text-center transition-all duration-300 group hover:border-yellow-200">
                <div
                    class="w-16 h-16 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-2xl mx-auto mb-8 transition-transform group-hover:scale-110">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black mb-4 text-yellow-600 uppercase tracking-wide">Get Analysis</h3>
                <p class="text-gray-500 leading-relaxed font-medium">Our system calculates the exact capacity and components
                    you need instantly.</p>
            </div>

            <!-- Step 3 -->
            <div
                class="bg-white p-10 rounded-2xl border border-gray-100 text-center transition-all duration-300 group hover:border-yellow-200">
                <div
                    class="w-16 h-16 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-2xl mx-auto mb-8 transition-transform group-hover:scale-110">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black mb-4 text-yellow-600 uppercase tracking-wide">Expert Quote</h3>
                <p class="text-gray-500 leading-relaxed font-medium">Review your recommendation and request a callback from
                    our solar experts.</p>
            </div>
        </div>
    </section>

    <!-- Calculator Wizard -->
    <section id="calculator" class="py-16 bg-white border-y border-gray-100" x-data="solarCalculator()">
        <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">
            <!-- Progress Stepper -->
            <div class="mb-12 relative">
                <!-- Trace Line -->
                <div class="absolute top-[21px] left-0 w-full h-1 bg-gray-100 rounded-full">
                    <div class="h-full bg-linear-to-r from-yellow-400 to-yellow-600 transition-all duration-700 rounded-full"
                        :style="'width: ' + ((step - 1) / 4 * 100) + '%'"></div>
                </div>

                <!-- Stepper Points -->
                <div class="relative flex justify-between">
                    <template x-for="i in 5">
                        <div class="flex flex-col items-center">
                            <!-- Circle -->
                            <div class="w-11 h-11 rounded-full flex items-center justify-center border-4 transition-all duration-500 z-10"
                                :class="{
                                    'bg-yellow-500 border-yellow-200 text-white shadow-lg shadow-yellow-200': step >= i,
                                    'bg-white border-gray-100 text-gray-300': step < i
                                }">
                                <span class="font-black text-sm" x-text="i"></span>
                            </div>
                            <!-- Label -->
                            <span class="mt-3 text-[10px] font-black uppercase tracking-widest text-gray-400"
                                :class="step === i ? 'text-yellow-600 translate-y-[-2px]' : ''"
                                x-text="['Home', 'Devices', 'Usage', 'Budget', 'Calc'][i-1]"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Wizard Container -->
            <div class="bg-white rounded-2xl p-8 md:p-12 border border-gray-100">

                <!-- Step 1: Home Type -->
                <div x-show="step === 1" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-12">
                    <h3 class="text-2xl font-bold mb-8 text-center text-gray-900">Select Your Home Type</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                        <template x-for="home in homeTypes" :key="home.id">
                            <button @click="selectedHome = home.id"
                                :class="selectedHome === home.id ? 'ring-4 ring-yellow-500 scale-[1.02]' :
                                    'hover:scale-[1.02] border-gray-100'"
                                class="relative h-72 w-full rounded-2xl overflow-hidden transition-all duration-300 shadow-lg group border-2">
                                <img :src="home.image" :alt="home.name"
                                    class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition duration-300">
                                </div>
                                <div class="absolute inset-0 bg-linear-to-t from-black via-black/50 to-transparent">
                                </div>
                                <!-- Selection indicator -->
                                <div x-show="selectedHome === home.id"
                                    class="absolute top-4 right-4 bg-yellow-500 text-white rounded-full p-1 shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3"
                                        viewBox="0 0 24 24">
                                        <path d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <!-- Text -->
                                <div class="absolute bottom-6 left-6 text-left z-10">
                                    <p class="text-white font-black text-2xl leading-tight drop-shadow-lg"
                                        x-text="home.name"></p>
                                    <p class="text-white/60 text-xs font-bold uppercase tracking-widest mt-1">Solar
                                        Recommended</p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Step 2: Devices Selection -->
                <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-12">
                    <h3 class="text-2xl font-bold mb-8 text-center text-gray-900">What devices will you power?</h3>
                    <div class="space-y-4">
                        <template x-for="device in devices" :key="device.id">
                            <div
                                class="flex items-center justify-between p-6 bg-gray-50 rounded-2xl border border-transparent hover:border-yellow-400 hover:bg-white transition-all duration-300 group">
                                <div class="flex items-center gap-6">
                                    <div class="w-16 h-16 rounded-xl flex items-center justify-center transition group-hover:scale-110"
                                        :class="{
                                            'text-purple-600 bg-purple-50': device.color === 'purple',
                                            'text-blue-600 bg-blue-50': device.color === 'blue',
                                            'text-cyan-600 bg-cyan-50': device.color === 'cyan',
                                            'text-indigo-600 bg-indigo-50': device.color === 'indigo',
                                            'text-amber-600 bg-amber-50': device.color === 'amber',
                                            'text-slate-600 bg-slate-50': device.color === 'slate'
                                        }"
                                        x-html="device.icon">
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-gray-900 text-lg" x-text="device.name"></h4>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest"
                                            x-text="device.watt + 'W per unit'"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <button @click="if(device.qty > 0) device.qty--"
                                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-all font-bold text-xl shadow-sm">-</button>
                                    <span class="font-extrabold text-2xl w-8 text-center" x-text="device.qty"></span>
                                    <button @click="device.qty++"
                                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-green-50 hover:text-green-500 hover:border-green-200 transition-all font-bold text-xl shadow-sm">+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Step 3: Usage -->
                <div x-show="step === 3" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-12">
                    <h3 class="text-2xl font-bold mb-2 text-center">Average Daily Usage</h3>
                    <p class="text-center text-gray-500 mb-12">How many hours do you plan to run these devices daily?</p>
                    <div class="px-8">
                        <div class="flex justify-between font-bold text-yellow-600 mb-4 items-end">
                            <span class="text-sm">1 Hour</span>
                            <span class="text-4xl" x-text="usageHours"></span>
                            <span class="text-sm">24 Hours</span>
                        </div>
                        <input type="range" min="1" max="24" x-model="usageHours"
                            class="w-full h-3 bg-gray-100 rounded-lg appearance-none cursor-pointer accent-yellow-500">
                    </div>
                </div>

                <!-- Step 4: Budget -->
                <div x-show="step === 4" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-12">
                    <h3 class="text-2xl font-bold mb-8 text-center">Set Your Budget (Optional)</h3>
                    <div class="max-w-xs mx-auto text-center">
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">₦</span>
                            <input type="number" x-model="budget" placeholder="0.00"
                                class="w-full p-4 pl-10 border-2 border-gray-100 rounded-2xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 transition outline-none text-xl font-bold">
                        </div>
                        <p class="mt-4 text-sm text-gray-400">Leave blank if you want us to recommend the best fit
                            regardless of price.</p>
                    </div>
                </div>

                <!-- Step 5: Result Page -->
                <div x-show="step === 5" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-12">
                    <div x-show="!results" class="text-center py-12">
                        <div
                            class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-yellow-500 border-t-transparent mb-4">
                        </div>
                        <p class="text-gray-500 font-bold">Calculating your energy needs...</p>
                    </div>

                    <div x-show="results && !showLeadForm">
                        <h3 class="text-2xl font-bold mb-2 text-center text-green-600">Your Recommendation</h3>
                        <p class="text-center text-gray-500 mb-8">Ready to power your home! Here is our expert estimate:
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                            <div class="p-6 bg-blue-50 rounded-2xl border border-blue-100">
                                <h5 class="text-blue-500 text-xs font-bold uppercase tracking-widest mb-2">Total Load</h5>
                                <div class="text-2xl font-extrabold flex items-center justify-between">
                                    <span x-text="(results?.total_load || 0) + ' W'"></span>
                                    <svg class="w-8 h-8 opacity-20" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M11 21h-1l1-7H7.5c-.58 0-.57-.32-.38-.66.19-.34.05-.08.07-.12C8.48 10.94 10.42 7.54 13 3h1l-1 7h3.5c.49 0 .56.33.47.51l-.07.15C12.96 17.47 11 21 11 21z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="p-6 bg-purple-50 rounded-2xl border border-purple-100">
                                <h5 class="text-purple-500 text-xs font-bold uppercase tracking-widest mb-2">Daily
                                    Consumption</h5>
                                <div class="text-2xl font-extrabold flex items-center justify-between">
                                    <span x-text="(results?.daily_consumption || 0) + ' Wh'"></span>
                                    <svg class="w-8 h-8 opacity-20" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 20c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8m0-18C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2m.5 11h-1V7h1v6m0 4h-1v-2h1v2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm text-center">
                                <div class="mb-4 text-blue-500 flex justify-center">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                                    </svg>
                                </div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Inverter</p>
                                <p class="text-lg font-extrabold" x-text="results?.recommended_inverter || ''"></p>
                            </div>
                            <div class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm text-center">
                                <div class="mb-4 text-yellow-500 flex justify-center">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M22 6L2 6" />
                                        <path d="M6 18L6 6" />
                                        <path d="M10 18L10 6" />
                                        <path d="M14 18L14 6" />
                                        <path d="M18 18L18 6" />
                                        <path d="M2 12L22 12" />
                                        <path d="M2 18L22 18" />
                                    </svg>
                                </div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Panels (400W)</p>
                                <p class="text-lg font-extrabold" x-text="(results?.solar_panels || 0) + ' units'"></p>
                            </div>
                            <div class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm text-center">
                                <div class="mb-4 text-green-500 flex justify-center">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <rect width="14" height="18" x="5" y="4" rx="2" ry="2" />
                                        <path d="M9 2h6M12 4v0" />
                                    </svg>
                                </div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Batteries (200Ah)</p>
                                <p class="text-lg font-extrabold" x-text="(results?.battery || 0) + ' units'"></p>
                            </div>
                        </div>

                        <div class="bg-yellow-500 p-8 rounded-2xl text-white text-center mb-8">
                            <p class="text-xs uppercase font-bold opacity-80 mb-2">Estimated Setup Cost</p>
                            <p class="text-4xl font-extrabold"
                                x-text="'₦' + new Intl.NumberFormat().format(results?.estimated_cost || 0)"></p>
                        </div>

                        <div class="flex flex-col gap-4">
                            <button @click="showLeadForm = true"
                                class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 rounded-2xl shadow-lg transition duration-300">
                                Request Installation Callback
                            </button>
                            <button @click="step = 1; results = null;"
                                class="text-sm font-bold text-gray-400 hover:text-gray-600">
                                Start Over
                            </button>
                        </div>
                    </div>

                    <!-- Lead Form -->
                    <div x-show="showLeadForm" x-cloak x-transition>
                        <h3 class="text-2xl font-bold mb-2 text-center">Almost There!</h3>
                        <p class="text-center text-gray-500 mb-8">How can our technicians reach you?</p>

                        <form @submit.prevent="submitLead" class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                                <input type="text" x-model="lead.name" required
                                    class="w-full p-4 border border-gray-200 rounded-2xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number</label>
                                    <input type="tel" x-model="lead.phone" required
                                        class="w-full p-4 border border-gray-200 rounded-2xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">City/State</label>
                                    <input type="text" x-model="lead.location" required
                                        class="w-full p-4 border border-gray-200 rounded-2xl focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 outline-none transition">
                                </div>
                            </div>
                            <button type="submit" :disabled="isSubmitting"
                                class="w-full bg-yellow-500 hover:bg-yellow-600 disabled:bg-gray-300 text-white font-bold py-4 rounded-2xl shadow-lg transition duration-300">
                                <span x-show="!isSubmitting">Submit Request</span>
                                <span x-show="isSubmitting">Sending...</span>
                            </button>
                        </form>
                    </div>

                    <!-- Success State -->
                    <div x-show="isSuccess" x-cloak class="text-center py-8">
                        <div
                            class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="3"
                                viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-3xl font-extrabold text-gray-900 mb-3">Request Received!</h3>
                        <p class="text-gray-500 mb-8">Our solar consultant will contact you within 24 hours.</p>

                        <a :href="'https://wa.me/234800SOLAR01?text=Hello, I just finished a solar calculation and I am interested in an installation. My name is ' +
                        lead.name"
                            target="_blank"
                            class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-8 rounded-full shadow-lg transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.933 3.659 1.422 5.635 1.423h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-12 flex justify-between items-center" x-show="step < 5">
                    <button @click="step--" x-show="step > 1"
                        class="font-bold text-gray-400 hover:text-gray-600 px-6 py-2 transition">
                        Back
                    </button>
                    <div x-show="step === 1 && !selectedHome"></div> <!-- Spacer -->
                    <button @click="goToNextStep()" :disabled="step === 1 && !selectedHome"
                        class="ml-auto bg-black hover:bg-gray-800 disabled:bg-gray-200 text-white font-bold py-3 px-10 rounded-2xl shadow-lg transition duration-300">
                        Next
                    </button>
    </section>
    <section class="py-24 bg-gray-50/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-5xl font-black text-center mb-16 text-gray-900 uppercase tracking-tighter italic">
                Why Choose Solar?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Benefit 1 -->
                <div
                    class="bg-white p-10 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-xl mb-6 transition-transform group-hover:rotate-12">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-black text-yellow-600 uppercase mb-4 tracking-tight">Save Money</h4>
                    <p class="text-gray-500 font-medium leading-relaxed">Slash your monthly electricity bills by
                        generating your own sustainable power from the sun.</p>
                </div>

                <!-- Benefit 2 -->
                <div
                    class="bg-white p-10 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-xl mb-6 transition-transform group-hover:rotate-12">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-black text-yellow-600 uppercase mb-4 tracking-tight">Uninterrupted</h4>
                    <p class="text-gray-500 font-medium leading-relaxed">No more blackouts or load shedding. Enjoy
                        reliable 24/7 energy for your home and appliances.</p>
                </div>

                <!-- Benefit 3 -->
                <div
                    class="bg-white p-10 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 group">
                    <div
                        class="w-14 h-14 bg-yellow-50 text-yellow-600 flex items-center justify-center rounded-xl mb-6 transition-transform group-hover:rotate-12">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h4 class="text-xl font-black text-yellow-600 uppercase mb-4 tracking-tight">Eco-friendly</h4>
                    <p class="text-gray-500 font-medium leading-relaxed">Go green and reduce your carbon footprint with
                        clean, renewable energy that protects our planet.</p>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function solarCalculator() {
                return {
                    step: 1,
                    selectedHome: '',
                    homeTypes: [{
                            id: 'room',
                            name: 'Single Room (BQ)',
                            image: '/images/abuja_bq.png'
                        },
                        {
                            id: '1br',
                            name: '1 Bed Terrace',
                            image: '/images/abuja_terrace.png'
                        },
                        {
                            id: '2br',
                            name: '2 Bed Duplex',
                            image: '/images/abuja_duplex.png'
                        },
                        {
                            id: '3br',
                            name: '3 Bed Mansion',
                            image: '/images/abuja_mansion.png'
                        }
                    ],
                    devices: [{
                            id: 'tv',
                            name: 'TV',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><rect width=\"20\" height=\"15\" x=\"2\" y=\"3\" rx=\"2\"/><path d=\"M12 18v3M9 21h6\"/><path opacity=\"0.4\" d=\"M7 8h10\"/></svg>',
                            color: 'purple',
                            watt: 100,
                            qty: 0
                        },
                        {
                            id: 'fan',
                            name: 'Fan',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><circle cx=\"12\" cy=\"12\" r=\"2\"/><path d=\"M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83\"/></svg>',
                            color: 'blue',
                            watt: 75,
                            qty: 0
                        },
                        {
                            id: 'ac',
                            name: 'AC',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><rect width=\"20\" height=\"8\" x=\"2\" y=\"4\" rx=\"2\"/><path d=\"M2 12h20M7 16l-2-2M12 16l-2-2M17 16l-2-2\"/></svg>',
                            color: 'cyan',
                            watt: 1500,
                            qty: 0
                        },
                        {
                            id: 'fridge',
                            name: 'Fridge',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><rect width=\"14\" height=\"20\" x=\"5\" y=\"2\" rx=\"2\"/><path d=\"M5 10h14M9 14v4M9 6v2\"/></svg>',
                            color: 'indigo',
                            watt: 200,
                            qty: 0
                        },
                        {
                            id: 'lights',
                            name: 'Lights',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><path d=\"M9 18h6M10 22h4M12 2v2M4.93 4.93l1.41 1.41M2 12h2M19.07 4.93l-1.41 1.41M22 12h-2M12 6a6 6 0 00-6 6c0 3.31 2.69 6 6 6s6-2.69 6-6a6 6 0 00-6-6z\"/></svg>',
                            color: 'amber',
                            watt: 10,
                            qty: 0
                        },
                        {
                            id: 'laptop',
                            name: 'Laptop',
                            icon: '<svg class=\"w-8 h-8 opacity-80\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" viewBox=\"0 0 24 24\"><rect width=\"18\" height=\"12\" x=\"3\" y=\"4\" rx=\"2\"/><path d=\"M2 20h20M20 20l-1-4M4 20l1-4\"/></svg>',
                            color: 'slate',
                            watt: 65,
                            qty: 0
                        }
                    ],
                    usageHours: 8,
                    budget: '',
                    results: null,
                    showLeadForm: false,
                    isSubmitting: false,
                    isSuccess: false,
                    lead: {
                        name: '',
                        phone: '',
                        location: ''
                    },

                    goToNextStep() {
                        if (this.step < 4) {
                            this.step++;
                        } else if (this.step === 4) {
                            this.step = 5;
                            this.calculateResults();
                        }
                    },

                    async calculateResults() {
                        const activeDevices = this.devices.filter(d => d.qty > 0);

                        try {
                            const response = await fetch('{{ route('solar.calculate') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    devices: activeDevices,
                                    hours: this.usageHours
                                })
                            });

                            this.results = await response.json();
                        } catch (error) {
                            console.error('Calculation failed', error);
                            alert('Something went wrong during calculation.');
                            this.step = 4;
                        }
                    },

                    async submitLead() {
                        console.log("Submitting lead data...", this.lead);
                        this.isSubmitting = true;

                        try {
                            const response = await fetch('{{ route('solar.request') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    ...this.lead,
                                    devices: this.devices.filter(d => d.qty > 0),
                                    total_load: this.results?.total_load || 0,
                                    daily_consumption: this.results?.daily_consumption || 0,
                                    recommended_inverter: this.results?.recommended_inverter || '',
                                    solar_panels: this.results?.solar_panels || 0,
                                    battery: this.results?.battery || 0,
                                    estimated_cost: this.results?.estimated_cost || 0
                                })
                            });

                            if (response.ok) {
                                this.showLeadForm = false;
                                this.isSuccess = true;
                            } else {
                                let message = 'Submission failed';
                                try {
                                    const data = await response.json();
                                    message = data.message || message;
                                } catch (e) {
                                    message = 'Error ' + response.status + ': Failed to process request.';
                                }
                                alert(message);
                            }
                        } catch (error) {
                            console.error('Submission failed', error);
                            alert('Something went wrong during submission: ' + error.message);
                        } finally {
                            this.isSubmitting = false;
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
