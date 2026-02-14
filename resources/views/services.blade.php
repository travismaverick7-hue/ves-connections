<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - VES Connections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-outfit { font-family: 'Outfit', sans-serif; }

        .mesh-gradient-bg {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 40%),
                radial-gradient(at 100% 0%, hsla(25,84%,45%,0.15) 0, transparent 40%),
                radial-gradient(at 50% 50%, hsla(210,40%,10%,1) 0, transparent 50%);
            background-attachment: fixed;
        }

        .glass-nav-dropdown {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .service-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .service-card:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(249, 115, 22, 0.5);
            transform: translateY(-10px);
        }
    </style>
</head>
<body class="mesh-gradient-bg text-white min-h-screen">

    <nav x-data="{ mobileMenuOpen: false }" class="bg-slate-900/80 backdrop-blur-lg sticky top-0 w-full z-50 border-b border-white/10 px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-black text-xl italic font-outfit">V</span>
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase font-outfit">VES<span class="text-orange-500">Connections</span></span>
            </a>

            <div class="hidden md:flex gap-8 font-semibold text-sm uppercase items-center">
                <a href="{{ route('home') }}" class="transition hover:text-orange-500 {{ request()->routeIs('home') ? 'text-orange-500' : 'text-white' }}">Home</a>
                <a href="{{ route('shop') }}" class="transition hover:text-orange-500 {{ request()->routeIs('shop') ? 'text-orange-500' : 'text-white' }}">Shop</a>
                <a href="{{ route('services') }}" class="transition hover:text-orange-500 {{ request()->routeIs('services') ? 'text-orange-500' : 'text-white' }}">Services</a>
                <a href="{{ route('about') }}" class="transition hover:text-orange-500 {{ request()->routeIs('about') ? 'text-orange-500' : 'text-white' }}">About</a>
                <a href="{{ route('contact') }}" class="transition hover:text-orange-500 {{ request()->routeIs('contact') ? 'text-orange-500' : 'text-white' }}">Contact</a>
            </div>

            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white focus:outline-none p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m4 6H4" />
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-10"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden absolute left-0 right-0 top-full glass-nav-dropdown border-b border-white/10 py-10 px-6 space-y-8 flex flex-col items-center shadow-2xl z-40">
            <a href="{{ route('home') }}" class="text-xl font-bold uppercase tracking-widest {{ request()->routeIs('home') ? 'text-orange-500' : 'text-white' }}">Home</a>
            <a href="{{ route('shop') }}" class="text-xl font-bold uppercase tracking-widest {{ request()->routeIs('shop') ? 'text-orange-500' : 'text-white' }}">Shop</a>
            <a href="{{ route('services') }}" class="text-xl font-bold uppercase tracking-widest {{ request()->routeIs('services') ? 'text-orange-500' : 'text-white' }}">Services</a>
            <a href="{{ route('about') }}" class="text-xl font-bold uppercase tracking-widest {{ request()->routeIs('about') ? 'text-orange-500' : 'text-white' }}">About</a>
            <a href="{{ route('contact') }}" class="text-xl font-bold uppercase tracking-widest {{ request()->routeIs('contact') ? 'text-orange-500' : 'text-white' }}">Contact</a>
        </div>
    </nav>

    @if(session('success'))
<div x-data="{ show: true }"
     x-show="show"
     x-init="setTimeout(() => show = false, 5000)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 -translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-4"
     class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-[90%] max-w-md">

    <div class="bg-slate-900/90 backdrop-blur-xl border border-orange-500/50 p-4 rounded-2xl shadow-2xl shadow-orange-500/20 flex items-center gap-4">
        <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <div class="flex-1">
            <p class="text-white font-bold text-sm uppercase tracking-tight">Success!</p>
            <p class="text-slate-400 text-xs">{{ session('success') }}</p>
        </div>

        <button @click="show = false" class="text-slate-500 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>
@endif
    <main class="max-w-7xl mx-auto px-6 pt-24 pb-24">
        <div class="text-center mb-20">
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tighter mb-6">Expert <span class="text-orange-500">Solutions</span></h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-lg leading-relaxed">From the latest high-end smartphones to complex government cyber services, we provide the tech support you need.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="service-card p-10 rounded-[3rem] relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/10 rounded-full blur-3xl group-hover:bg-orange-500/20 transition-all"></div>
                <div class="text-orange-500 mb-8">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-4">Cyber Hub</h3>
                <ul class="space-y-3 text-slate-400 text-sm">
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> KRA Tax Returns & Registration</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Business & eCitizen Services</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Document Printing & Photocopying</li>
                </ul>
            </div>

            <div class="service-card p-10 rounded-[3rem] relative overflow-hidden group border-orange-500/20">
                <div class="text-orange-500 mb-8">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-4">Tech Repairs</h3>
                <ul class="space-y-3 text-slate-400 text-sm">
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> iPhone & Android Screen Repairs</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Battery & Hardware Replacement</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Software Updates & Unlocking</li>
                </ul>
            </div>

            <div class="service-card p-10 rounded-[3rem] relative overflow-hidden group">
                <div class="text-orange-500 mb-8">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-2xl font-black uppercase mb-4">Smartphones</h3>
                <ul class="space-y-3 text-slate-400 text-sm">
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> New & Refurbished iPhones</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> Genuine Samsung & Pixel Devices</li>
                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span> High-End Tech Accessories</li>
                </ul>
            </div>

        </div>
    </main>

    <section id="inquiry-form" class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-4xl md:text-5xl font-black uppercase tracking-tighter mb-6">
                Ready to <span class="text-orange-500">Get Started?</span>
            </h2>
            <p class="text-slate-400 text-lg mb-8 leading-relaxed">
                Select the services you are interested in, and our team at Jewel Complex will reach out with a quote or more information within 30 minutes.
            </p>

            <div class="space-y-4">
                <div class="flex items-center gap-4 text-sm font-bold uppercase tracking-widest text-slate-300">
                    <span class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500">1</span>
                    Choose your service category
                </div>
                <div class="flex items-center gap-4 text-sm font-bold uppercase tracking-widest text-slate-300">
                    <span class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500">2</span>
                    Tell us the specific issue or model
                </div>
                <div class="flex items-center gap-4 text-sm font-bold uppercase tracking-widest text-slate-300">
                    <span class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500">3</span>
                    Receive a priority response
                </div>
            </div>
        </div>

        <div class="glass-panel p-8 md:p-12 rounded-[3rem] border-orange-500/10 shadow-2xl shadow-orange-500/5">
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Your Name</label>
                        <input type="text" name="name" placeholder="John Doe" required
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Phone Number</label>
                        <input type="tel" name="phone" placeholder="07..." required
                               class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Service Required</label>
                    <select name="service" required
                            class="w-full bg-slate-900 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition text-white appearance-none cursor-pointer">
                        <option value="" disabled selected>Select a service...</option>
                        <optgroup label="Cyber & Document Services" class="bg-slate-900 text-orange-500">
                            <option value="kra_returns" class="text-white">KRA Tax Returns filing</option>
                            <option value="kra_registration" class="text-white">KRA PIN Registration</option>
                            <option value="ecitizen" class="text-white">eCitizen / Business Registration</option>
                            <option value="printing" class="text-white">Bulk Printing / Photocopying</option>
                        </optgroup>
                        <optgroup label="Tech & Repair Services" class="bg-slate-900 text-orange-500">
                            <option value="iphone_repair" class="text-white">iPhone Repair (Screen/Battery)</option>
                            <option value="android_repair" class="text-white">Android Repair</option>
                            <option value="software" class="text-white">Software Unlocking/Flashing</option>
                        </optgroup>
                        <optgroup label="Sales & Accessories" class="bg-slate-900 text-orange-500">
                            <option value="buy_iphone" class="text-white">Purchase iPhone (New/Refurbished)</option>
                            <option value="buy_android" class="text-white">Purchase Android Device</option>
                            <option value="accessories" class="text-white">Phone Accessories</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Specific Details</label>
                    <textarea name="message" rows="3" placeholder="e.g. My iPhone 13 needs a screen replacement..."
                              class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition text-white"></textarea>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-black py-5 rounded-2xl uppercase tracking-widest shadow-lg shadow-orange-500/20 transition transform active:scale-95">
                    Send Inquiry
                </button>
            </form>
        </div>
    </div>
</section>

    <footer class="relative mt-32 border-t border-white/5 bg-slate-950/60 backdrop-blur-2xl pt-20 pb-10">
    <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-orange-500/20 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 mb-20">

            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-black italic text-xl">V</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase font-outfit text-white">
                        VES<span class="text-orange-500">SERVICE</span>
                    </span>
                </div>
                <h4 class="text-white font-bold text-sm uppercase tracking-widest">Beyond Just Selling.</h4>
                <p class="text-slate-400 text-sm leading-relaxed">
                    We don't just provide devices; we ensure they stay in peak condition. From precision screen replacements to complex motherboard repairs, our technicians at Jewel Complex have you covered.
                </p>
            </div>

            <div class="glass-panel p-8 rounded-[2.5rem] border-orange-500/10 bg-white/[0.02]">
                <h4 class="text-orange-500 font-bold uppercase text-[10px] tracking-[0.3em] mb-6">Technical Desk Hours</h4>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between items-center group">
                        <span class="text-slate-500 group-hover:text-slate-300 transition-colors">Repair Intake</span>
                        <span class="text-white font-semibold">7:00 AM — 8:00 PM</span>
                    </div>
                    <div class="flex justify-between items-center group border-t border-white/5 pt-4">
                        <span class="text-slate-500 group-hover:text-slate-300 transition-colors">Express Support</span>
                        <span class="text-white font-semibold">Sat: 7:00 AM — 5:00 PM</span>
                    </div>
                    <div class="mt-6 p-3 bg-orange-500/10 rounded-xl text-center">
                        <p class="text-orange-500 text-[11px] font-bold uppercase tracking-tighter">Emergency Repairs? Message WhatsApp</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between">
                <div>
                    <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-4 text-pop">Service Hub</h4>
                    <p class="text-slate-400 text-sm mb-1">Jewel Complex, 2nd Floor</p>
                    <p class="text-slate-400 text-sm">Roysambu, Nairobi</p>
                </div>

                <div class="mt-8">
                    <a href="https://wa.me/254793757451?text=Hi, I need technical assistance with my device."
                       class="inline-flex items-center gap-3 bg-green-600/10 hover:bg-green-600/20 text-green-500 border border-green-500/20 px-6 py-4 rounded-2xl transition-all duration-300 group">
                        <span class="text-xs font-black uppercase tracking-widest">Get Tech Support</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
            <div class="text-slate-500 text-[10px] uppercase tracking-[0.4em]">
                © 2026 VES CONNECTIONS LTD • NAIROBI • KENYA
            </div>
            <div class="flex gap-6">
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-white text-[10px] uppercase tracking-widest transition">Back to Home</a>
                <a href="{{ route('shop') }}" class="text-slate-500 hover:text-white text-[10px] uppercase tracking-widest transition">Buy Devices</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
