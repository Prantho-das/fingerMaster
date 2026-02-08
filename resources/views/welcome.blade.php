<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FingerMaster - Precision Practice Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .hero-gradient {
            background: radial-gradient(circle at 0% 0%, rgba(14, 165, 233, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 100% 100%, rgba(14, 165, 233, 0.05) 0%, transparent 50%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(23, 23, 23, 0.7);
            border: 1px solid rgba(63, 63, 70, 0.3);
        }
    </style>
</head>
<body class="antialiased bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 hero-gradient min-h-screen">
    <header class="sticky top-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 group">
                <div class="bg-sky-600 p-2 rounded-xl group-hover:scale-110 transition-transform">
                    <x-app-logo-icon class="size-6 text-white" />
                </div>
                <span class="text-xl font-bold tracking-tight">FingerMaster</span>
            </a>
            
            <nav class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-sky-600 transition-colors">Features</a>
                <a href="#" class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-sky-600 transition-colors">Solutions</a>
                <a href="#" class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-sky-600 transition-colors">Pricing</a>
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <flux:button variant="primary" href="{{ route('dashboard') }}" class="shadow-lg shadow-sky-500/20">Dashboard</flux:button>
                @else
                    <flux:button variant="ghost" href="{{ route('login') }}">Log in</flux:button>
                    @if (Route::has('register'))
                        <flux:button variant="primary" href="{{ route('register') }}" class="shadow-lg shadow-sky-500/20">Get Started</flux:button>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="overflow-hidden">
        {{-- Hero Section --}}
        <section class="max-w-7xl mx-auto px-6 pt-24 pb-32">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="relative z-10">
                    <flux:badge color="blue" variant="solid" class="mb-8 px-4 py-1 rounded-full text-xs font-semibold tracking-wider uppercase">Next Generation Practice CRM</flux:badge>
                    <h1 class="text-5xl lg:text-7xl font-bold leading-[1.05] mb-8 tracking-tight">
                        Precision care, <br>
                        <span class="text-sky-600">simplified scaling.</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-zinc-600 dark:text-zinc-400 mb-12 leading-relaxed max-w-xl">
                        FingerMaster provides a modern workspace for medical professionals. Manage patient flow, records, and prescriptions with an intuitive, high-performance interface.
                    </p>
                    <div class="flex flex-wrap gap-5">
                        <flux:button variant="primary" class="h-14 px-8 text-base">Start 14-day Free Trial</flux:button>
                        <flux:button variant="ghost" class="h-14 px-8 text-base" icon="play">Watch the walkthrough</flux:button>
                    </div>
                    
                    <div class="mt-16 flex items-center gap-10">
                        <div class="flex -space-x-3">
                            <img class="size-10 rounded-full border-2 border-white dark:border-zinc-950" src="https://ui-avatars.com/api/?name=John+Doe&background=0ea5e9&color=fff" alt="">
                            <img class="size-10 rounded-full border-2 border-white dark:border-zinc-950" src="https://ui-avatars.com/api/?name=Jane+Smith&background=8b5cf6&color=fff" alt="">
                            <img class="size-10 rounded-full border-2 border-white dark:border-zinc-950" src="https://ui-avatars.com/api/?name=Alex+Lee&background=10b981&color=fff" alt="">
                            <div class="size-10 rounded-full border-2 border-white dark:border-zinc-950 bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-xs font-bold text-zinc-500">+12</div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 mb-1">
                                <flux:icon name="star" class="size-4" />
                                <flux:icon name="star" class="size-4" />
                                <flux:icon name="star" class="size-4" />
                                <flux:icon name="star" class="size-4" />
                                <flux:icon name="star" class="size-4" />
                            </div>
                            <span class="text-sm font-medium text-zinc-500">Trusted by 2,000+ clinicians</span>
                        </div>
                    </div>
                </div>
                
                <div class="relative lg:-mr-32">
                    <div class="absolute -inset-10 bg-sky-500/20 blur-[120px] rounded-full animate-pulse"></div>
                    <div class="relative group">
                        <div class="absolute -inset-px bg-gradient-to-tr from-sky-500 to-indigo-500 rounded-3xl opacity-20 group-hover:opacity-40 transition-opacity"></div>
                        <img src="/hero.png" alt="Medical Dashboard" class="relative rounded-3xl shadow-[0_32px_64px_-16px_rgba(0,0,0,0.15)] dark:shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)] border border-white/10 w-full transform group-hover:-translate-y-2 transition-transform duration-500">
                    </div>
                </div>
            </div>
        </section>

        {{-- Features Grid --}}
        <section class="max-w-7xl mx-auto px-6 py-32 border-t border-zinc-200 dark:border-zinc-800">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl font-bold mb-6 tracking-tight">Everything you need to run a modern clinic.</h2>
                <p class="text-zinc-600 dark:text-zinc-400 text-lg">Powerful tools designed for the clinical environment, ensuring data integrity and provider efficiency.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-900 rounded-3xl border border-transparent hover:border-sky-500/30 transition-all shadow-sm">
                    <div class="size-14 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center mb-8 shadow-sm text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <flux:icon name="shield-check" class="size-7" />
                    </div>
                    <h3 class="text-xl font-bold mb-4">Uncompromising Security</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed text-sm">
                        Military-grade encryption for patient records. Full HIPAA and GDPR compliance out of the box.
                    </p>
                </div>
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-900 rounded-3xl border border-transparent hover:border-sky-500/30 transition-all shadow-sm">
                    <div class="size-14 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center mb-8 shadow-sm text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <flux:icon name="bolt" class="size-7" />
                    </div>
                    <h3 class="text-xl font-bold mb-4">Lightning Fast Workflows</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed text-sm">
                        Zero lag interface optimized for high-volume practices. Get more done in less time.
                    </p>
                </div>
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-900 rounded-3xl border border-transparent hover:border-sky-500/30 transition-all shadow-sm">
                    <div class="size-14 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center mb-8 shadow-sm text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                        <flux:icon name="chart-bar" class="size-7" />
                    </div>
                    <h3 class="text-xl font-bold mb-4">Clinical Insights</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed text-sm">
                        Automated reporting and data visualization tools to monitor patient outcomes and practice health.
                    </p>
                </div>
            </div>
        </section>

        {{-- CTA Section --}}
        <section class="max-w-7xl mx-auto px-6 mb-32">
            <div class="relative rounded-[2.5rem] bg-zinc-900 dark:bg-sky-950 overflow-hidden px-10 py-20 text-center">
                <div class="absolute inset-0 bg-gradient-to-br from-sky-500/20 to-transparent"></div>
                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="text-4xl font-bold text-white mb-6">Ready to elevate your practice?</h2>
                    <p class="text-zinc-400 mb-10 text-lg">Join thousands of healthcare providers who trust FingerMaster for their daily operations.</p>
                    <div class="flex justify-center gap-4">
                        <flux:button variant="primary" class="h-14 px-10 shadow-xl shadow-sky-500/40">Get started for free</flux:button>
                        <flux:button variant="ghost" class="h-14 px-10 text-zinc-300 hover:text-white">Contact sales</flux:button>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <footer class="bg-zinc-50 dark:bg-zinc-900 py-20 border-t border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-sky-600 p-1.5 rounded-lg">
                            <x-app-logo-icon class="size-5 text-white" />
                        </div>
                        <span class="text-lg font-bold tracking-tight">FingerMaster</span>
                    </div>
                    <p class="text-zinc-500 max-w-xs leading-relaxed">
                        Modernizing patient care through precision management tools and secure data infrastructure.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold mb-6 italic uppercase text-xs tracking-widest text-zinc-400">Product</h4>
                    <ul class="space-y-4 text-sm font-medium text-zinc-500">
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Integrations</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Security</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6 italic uppercase text-xs tracking-widest text-zinc-400">Company</h4>
                    <ul class="space-y-4 text-sm font-medium text-zinc-500">
                        <li><a href="#" class="hover:text-sky-600 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Contact</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-sky-600 transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-zinc-200 dark:border-zinc-800 flex flex-col md:flex-row justify-between items-center gap-6">
                <span class="text-zinc-500 text-sm italic font-medium">&copy; {{ date('Y') }} FingerMaster. Made for modern medicine.</span>
                <div class="flex gap-6">
                    <a href="#" class="text-zinc-400 hover:text-sky-600 transition-colors"><flux:icon name="twitter" class="size-5" /></a>
                    <a href="#" class="text-zinc-400 hover:text-sky-600 transition-colors"><flux:icon name="linkedin" class="size-5" /></a>
                    <a href="#" class="text-zinc-400 hover:text-sky-600 transition-colors"><flux:icon name="github" class="size-5" /></a>
                </div>
            </div>
        </div>
    </footer>

    @fluxScripts
</body>
</html>
