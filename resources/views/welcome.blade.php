<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \Acelle\Model\Setting::get("site_name") }} - Premium Email Marketing SaaS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS / Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    animation: {
                        'float-slow': 'float 6s ease-in-out infinite',
                        'float-medium': 'float 4s ease-in-out infinite',
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                        blob: {
                            '0%': {
                                transform: 'translate(0px, 0px) scale(1)'
                            },
                            '33%': {
                                transform: 'translate(30px, -50px) scale(1.1)'
                            },
                            '66%': {
                                transform: 'translate(-20px, 20px) scale(0.9)'
                            },
                            '100%': {
                                transform: 'translate(0px, 0px) scale(1)'
                            },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-text {
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 50%, #a855f7 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
            background-size: 200% auto;
            transition: all 0.5s ease;
        }

        .btn-gradient:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 font-sans selection:bg-primary-100 selection:text-primary-900 overflow-x-hidden" x-data="{ atTop: true }" x-init="AOS.init({ once: true, offset: 50, duration: 800 });">



    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 transition-all duration-300" :class="atTop ? 'py-4 bg-transparent' : 'py-2 glass shadow-sm'" @scroll.window="atTop = (window.pageYOffset > 20 ? false : true)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center bg-white/50 backdrop-blur-md rounded-full px-6 py-3 border border-white/20 shadow-xl transition-all duration-300" :class="atTop ? 'bg-white/30' : 'bg-white/80'">
                <div class="flex items-center space-x-3">
                    <img src="{{ getSiteLogoUrl('dark') }}" alt="Logo" class="h-8 w-auto">
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-semibold text-slate-600 hover:text-primary-600 transition-colors">Features</a>
                    <a href="#pricing" class="text-sm font-semibold text-slate-600 hover:text-primary-600 transition-colors">Pricing</a>
                    <a href="#contact" class="text-sm font-semibold text-slate-600 hover:text-primary-600 transition-colors">Contact</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-6 py-2 text-sm font-bold text-white btn-gradient rounded-full">
                        Dashboard
                    </a>
                    @else
                    <a href="{{ url('/login') }}" class="text-sm font-semibold text-slate-700 hover:text-primary-600">Log in</a>
                    <a href="{{ url('/register') }}" class="inline-flex items-center justify-center px-6 py-2 text-sm font-bold text-white btn-gradient rounded-full">
                        Get Started
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-32 overflow-hidden z-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 pt-10">
            <span data-aos="fade-down" class="inline-block py-1 px-4 rounded-full bg-white border border-slate-200 shadow-sm text-primary-600 text-xs font-bold uppercase tracking-widest mb-8">
                🚀 Revolutionize Your Outreach
            </span>
            <h1 data-aos="fade-up" data-aos-delay="100" class="text-5xl md:text-7xl font-display font-extrabold tracking-tight text-slate-900 mb-8 leading-tight">
                Power Your Business with<br>
                <span class="gradient-text">Elite Email Marketing</span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="200" class="max-w-2xl mx-auto text-xl text-slate-600 mb-10 leading-relaxed">
                Experience the ultimate email marketing automation platform. Send beautiful campaigns, track conversions, and grow your audience with ease.
            </p>

            <div data-aos="fade-up" data-aos-delay="300" class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <a href="{{ url('/register') }}" class="group relative px-8 py-4 text-lg font-bold text-white rounded-full shadow-xl overflow-hidden bg-slate-900 transition-transform active:scale-95">
                    <span class="absolute inset-0 w-full h-full bg-gradient-to-br from-blue-600 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300 ease-out"></span>
                    <span class="relative flex items-center">
                        Start Free Trial
                        <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </span>
                </a>
                <a href="#how-it-works" class="px-8 py-4 text-lg font-bold text-slate-700 bg-white border border-slate-200 rounded-full hover:bg-slate-50 transition-all shadow-sm hover:shadow-md flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Watch Demo
                </a>
            </div>


        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-display font-extrabold text-slate-900 mb-4">Unmatched Capability</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">Everything you need to send, manage, and optimize your email campaigns in one powerful dashboard.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div data-aos="fade-up" data-aos-delay="0" class="p-8 rounded-[2rem] bg-white border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-primary-500/10 hover:-translate-y-2 transition-all duration-300 group overflow-hidden relative">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-100 rounded-full opacity-50 blur-2xl group-hover:bg-blue-200 transition-colors"></div>
                    <div class="w-20 h-20 rounded-2xl bg-white shadow-md flex items-center justify-center mb-6 group-hover:scale-110 transition-transform relative z-10 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1555421689-d68471e189f2?auto=format&fit=crop&q=80&w=200" alt="Instant Delivery" class="w-12 h-12 object-cover rounded-lg">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 relative z-10">Instant Delivery</h3>
                    <p class="text-slate-600 leading-relaxed relative z-10">Our high-performance infrastructure ensures your emails hit the inbox precisely when they should.</p>
                </div>

                <!-- Feature 2 -->
                <div data-aos="fade-up" data-aos-delay="100" class="p-8 rounded-[2rem] bg-white border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-2 transition-all duration-300 group overflow-hidden relative">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-100 rounded-full opacity-50 blur-2xl group-hover:bg-indigo-200 transition-colors"></div>
                    <div class="w-20 h-20 rounded-2xl bg-white shadow-md flex items-center justify-center mb-6 group-hover:scale-110 transition-transform relative z-10 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=200" alt="Deep Analytics" class="w-12 h-12 object-cover rounded-lg">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 relative z-10">Deep Analytics</h3>
                    <p class="text-slate-600 leading-relaxed relative z-10">Track opens, clicks, and conversions with surgical precision. Understand what works on a granular level.</p>
                </div>

                <!-- Feature 3 -->
                <div data-aos="fade-up" data-aos-delay="200" class="p-8 rounded-[2rem] bg-white border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-purple-500/10 hover:-translate-y-2 transition-all duration-300 group overflow-hidden relative">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-100 rounded-full opacity-50 blur-2xl group-hover:bg-purple-200 transition-colors"></div>
                    <div class="w-20 h-20 rounded-2xl bg-white shadow-md flex items-center justify-center mb-6 group-hover:scale-110 transition-transform relative z-10 transition-all duration-300">
                        <img src="https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&q=80&w=200" alt="Enterprise Security" class="w-12 h-12 object-cover rounded-lg">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 relative z-10">Enterprise Security</h3>
                    <p class="text-slate-600 leading-relaxed relative z-10">Bank-grade encryption and 2FA protect your subscriber data and intellectual property at every step.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-slate-50 relative overflow-hidden z-10" x-data="{ billing: 'month' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-primary-600 font-bold tracking-widest uppercase text-sm">Flexible Plans</span>
                <h2 class="text-3xl md:text-5xl font-display font-extrabold text-slate-900 mt-2 mb-6">Choose Your Growth Path</h2>

                <!-- Billing Toggle -->
                <div class="inline-flex bg-white p-1 rounded-full border border-slate-200 shadow-sm relative">
                    <button
                        @click="billing = 'month'"
                        class="px-6 py-2 rounded-full text-sm font-bold transition-all duration-300 relative z-10"
                        :class="billing === 'month' ? 'text-white' : 'text-slate-600 hover:text-slate-900'">
                        Monthly
                    </button>
                    <button
                        @click="billing = 'year'"
                        class="px-6 py-2 rounded-full text-sm font-bold transition-all duration-300 relative z-10"
                        :class="billing === 'year' ? 'text-white' : 'text-slate-600 hover:text-slate-900'">
                        Yearly
                    </button>

                    <!-- Gliding background -->
                    <div
                        class="absolute top-1 bottom-1 w-[50%] bg-slate-900 rounded-full transition-all duration-300 ease-out shadow-lg"
                        :class="billing === 'month' ? 'left-1' : 'left-[48%]'"></div>
                </div>
                <div class="mt-4">
                    <span class="inline-block bg-green-100 text-green-700 text-xs px-2 py-1 rounded-md font-bold tracking-wide animate-pulse">
                        Save 20% with Annual Billing
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                @foreach($plans as $plan)
                <div
                    x-show="billing === '{{ $plan->frequency_unit }}'"
                    x-cloak
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="relative rounded-[2.5rem] p-1 {{ $loop->index == 1 ? 'shadow-2xl shadow-primary-500/20 z-10 scale-105' : 'bg-transparent' }}"
                    data-aos="fade-up"
                    data-aos-delay="{{ $loop->index * 100 }}">

                    @if($loop->index == 1)
                    <div class="absolute inset-0 bg-gradient-to-b from-primary-500 via-purple-500 to-primary-600 rounded-[2.5rem]"></div>
                    @else
                    <div class="absolute inset-0 bg-white border border-slate-200 shadow-lg rounded-[2.5rem]"></div>
                    @endif

                    <div class="relative bg-white rounded-[2.4rem] h-full p-8 flex flex-col overflow-hidden {{ $loop->index == 1 ? 'm-[2px]' : '' }}">
                        @if($loop->index == 1)
                        <div class="absolute top-0 right-0 bg-primary-100 text-primary-700 text-xs font-bold px-4 py-2 rounded-bl-2xl">
                            MOST POPULAR
                        </div>
                        @endif

                        <div class="mb-6">
                            <h3 class="text-2xl font-display font-bold text-slate-900">{{ $plan->name }}</h3>
                            <p class="text-slate-500 text-sm mt-2 line-clamp-2 h-10">{{ $plan->description }}</p>
                        </div>

                        <div class="mb-8 flex items-baseline">
                            <span class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ \Acelle\Library\Tool::format_price($plan->price, $plan->currency->format) }}</span>
                            <span class="text-slate-500 ml-2 font-medium">/ {{ $plan->frequency_unit }}</span>
                        </div>

                        <ul class="space-y-4 mb-10 flex-grow">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
                                    <svg class="h-3.5 w-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="ml-3 text-slate-600 text-sm"><strong>{!! $plan->displayTotalQuota() !!}</strong> Emails</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
                                    <svg class="h-3.5 w-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="ml-3 text-slate-600 text-sm"><strong>{!! $plan->displayMaxSubscriber() !!}</strong> Subscribers</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
                                    <svg class="h-3.5 w-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="ml-3 text-slate-600 text-sm"><strong>{!! $plan->displayMaxCampaign() !!}</strong> Campaigns</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center mt-0.5">
                                    <svg class="h-3.5 w-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="ml-3 text-slate-600 text-sm">Priority Support</span>
                            </li>
                        </ul>

                        <a href="{{ url('/register?plan_uid=' . $plan->uid) }}"
                            class="block w-full text-center py-4 px-6 rounded-xl font-bold text-sm transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg
                           {{ $loop->index == 1 ? 'bg-slate-900 text-white hover:bg-slate-800' : 'bg-primary-50 text-primary-700 hover:bg-primary-100' }}">
                            {{ $plan->isFree() ? 'Get Started Free' : ($plan->hasTrial() ? 'Start Free Trial' : 'Subscribe Now') }}
                        </a>

                        @if ($plan->hasTrial())
                        <div class="mt-3 text-center">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">{{ $plan->getTrialPeriodTimePhrase() }} No-Risk Trial</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- If no plans match filter -->
            <div x-show="!$el.querySelectorAll('.grid > div[style*=\'display: block\'], .grid > div:not([style*=\'display\'])').length" style="display:none" class="text-center py-10">
                <p class="text-slate-500 italic">Please check back later for plans in this billing cycle.</p>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-32 bg-slate-900 text-white relative overflow-hidden z-10">
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-primary-900/50 to-transparent"></div>


        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-24" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-display font-extrabold mb-6">Simple yet Powerful</h2>
                <p class="text-lg text-slate-400 max-w-2xl mx-auto">Launch your first campaign in minutes with our streamlined 3-step process.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connectors for Desktop -->
                <div class="hidden md:block absolute top-[2.5rem] left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-slate-700 to-transparent -z-10"></div>

                <!-- Step 1 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-20 h-20 rounded-full bg-slate-800 border-4 border-slate-700 flex items-center justify-center text-3xl font-bold text-primary-400 mx-auto mb-8 relative z-10 shadow-lg shadow-black/50 group-hover:border-primary-500 group-hover:bg-slate-700 transition-all duration-300">
                        1
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-400 transition-colors">Connect List</h3>
                    <p class="text-slate-400 text-sm leading-relaxed px-4">Import subscribers instantly or create a new audience.</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 rounded-full bg-slate-800 border-4 border-slate-700 flex items-center justify-center text-3xl font-bold text-primary-400 mx-auto mb-8 relative z-10 shadow-lg shadow-black/50 group-hover:border-primary-500 group-hover:bg-slate-700 transition-all duration-300">
                        2
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-400 transition-colors">Design Email</h3>
                    <p class="text-slate-400 text-sm leading-relaxed px-4">Drag & drop your way to stunning, responsive layouts.</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-20 h-20 rounded-full bg-slate-800 border-4 border-slate-700 flex items-center justify-center text-3xl font-bold text-primary-400 mx-auto mb-8 relative z-10 shadow-lg shadow-black/50 group-hover:border-primary-500 group-hover:bg-slate-700 transition-all duration-300">
                        3
                    </div>
                    <h3 class="text-xl font-bold mb-3 group-hover:text-primary-400 transition-colors">Send & Grow</h3>
                    <p class="text-slate-400 text-sm leading-relaxed px-4">Launch campaign and watch the real-time analytics roll in.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-white z-10 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-display font-extrabold text-slate-900 mb-4">Common Questions</h2>
                <p class="text-slate-600">Everything you need to know about getting started.</p>
            </div>

            <div class="space-y-4" x-data="{ active: null }">
                <!-- FAQ Item 1 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white hover:border-primary-300 transition-colors duration-300" data-aos="fade-up" data-aos-delay="0">
                    <button @click="active = (active === 1 ? null : 1)" class="w-full flex items-center justify-between p-6 text-left font-bold text-slate-900">
                        <span>Is there a free trial available?</span>
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition-transform duration-300" :class="active === 1 ? 'rotate-180 bg-primary-100 text-primary-600' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>
                    <div x-show="active === 1" x-collapse x-cloak class="px-6 pb-6 pt-0 text-slate-600 leading-relaxed">
                        Yes! Most of our premium plans come with a generous free trial so you can experience all the features before committing. No credit card required to start.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white hover:border-primary-300 transition-colors duration-300" data-aos="fade-up" data-aos-delay="100">
                    <button @click="active = (active === 2 ? null : 2)" class="w-full flex items-center justify-between p-6 text-left font-bold text-slate-900">
                        <span>Can I cancel my subscription at any time?</span>
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition-transform duration-300" :class="active === 2 ? 'rotate-180 bg-primary-100 text-primary-600' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>
                    <div x-show="active === 2" x-collapse x-cloak class="px-6 pb-6 pt-0 text-slate-600 leading-relaxed">
                        Absolutely. We believe in our product, but if it's not the right fit for you, you can cancel your subscription directly from your dashboard with one click.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white hover:border-primary-300 transition-colors duration-300" data-aos="fade-up" data-aos-delay="200">
                    <button @click="active = (active === 3 ? null : 3)" class="w-full flex items-center justify-between p-6 text-left font-bold text-slate-900">
                        <span>Do you offer custom enterprise pricing?</span>
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition-transform duration-300" :class="active === 3 ? 'rotate-180 bg-primary-100 text-primary-600' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>
                    <div x-show="active === 3" x-collapse x-cloak class="px-6 pb-6 pt-0 text-slate-600 leading-relaxed">
                        Yes, for businesses sending large volumes, we offer tailored solutions, dedicated IP pools, and priority support. Contact our sales team for details.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-24 bg-slate-900 text-white relative overflow-hidden z-10"
        x-data="{ shown: false }"
        x-intersect="shown = true">
        <div class="absolute inset-0 bg-primary-600/10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
                <div data-aos="zoom-in" data-aos-delay="0">
                    <h4 class="text-4xl md:text-5xl font-display font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-200 to-white mb-2">99%</h4>
                    <p class="text-slate-400 font-semibold uppercase tracking-widest text-xs">Delivery Rate</p>
                </div>
                <div data-aos="zoom-in" data-aos-delay="100">
                    <h4 class="text-4xl md:text-5xl font-display font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-200 to-white mb-2">10k+</h4>
                    <p class="text-slate-400 font-semibold uppercase tracking-widest text-xs">Happy Users</p>
                </div>
                <div data-aos="zoom-in" data-aos-delay="200">
                    <h4 class="text-4xl md:text-5xl font-display font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-200 to-white mb-2">50M+</h4>
                    <p class="text-slate-400 font-semibold uppercase tracking-widest text-xs">Emails Sent</p>
                </div>
                <div data-aos="zoom-in" data-aos-delay="300">
                    <h4 class="text-4xl md:text-5xl font-display font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-200 to-white mb-2">24/7</h4>
                    <p class="text-slate-400 font-semibold uppercase tracking-widest text-xs">Expert Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-950 pt-24 pb-12 text-slate-400 border-t border-slate-900 z-10 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 lg:col-span-2">
                    <div class="flex items-center space-x-3 text-white mb-6">
                        <img src="{{ getSiteLogoUrl('dark') }}" alt="Logo" class="h-8 w-auto brightness-0 invert">
                    </div>
                    <p class="max-w-sm mb-8 leading-relaxed text-sm">The world's most advanced email marketing platform for creators and businesses. Build your empire one email at a time.</p>
                </div>

                <div>
                    <h5 class="text-white font-bold mb-6">Product</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#features" class="hover:text-primary-400 transition-colors">Features</a></li>
                        <li><a href="#pricing" class="hover:text-primary-400 transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Integrations</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Changelog</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="text-white font-bold mb-6">Legal</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">GDPR</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Abuse Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-900 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 text-xs font-medium uppercase tracking-wider text-slate-500">
                <p>&copy; {{ date('Y') }} {{ \Acelle\Model\Setting::get("site_name") }}. All rights reserved.</p>
                <div class="flex items-center space-x-6">
                    <a href="#" class="hover:text-white transition-colors"><svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg></a>
                    <a href="#" class="hover:text-white transition-colors"><svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2 16h-2v-6h2v6zm-1-6.891c-.607 0-1.1-.496-1.1-1.109 0-.612.492-1.109 1.1-1.109s1.1.497 1.1 1.109c0 .613-.492 1.109-1.1 1.109zm8 6.891h-1.998v-2.861c0-1.881-2.002-1.722-2.002 0v2.861h-2v-6h2v1.093c.872-1.616 4-1.736 4 1.548v3.359z" />
                        </svg></a>
                    <a href="#" class="hover:text-white transition-colors"><svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                        </svg></a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>