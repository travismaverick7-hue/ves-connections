<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - VES Connections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">

    <style>
        /* 1. The Essential "No-Flicker" Fix */
        [x-cloak] { display: none !important; }

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-outfit { font-family: 'Outfit', sans-serif; }

        .mesh-gradient-bg {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 40%),
                radial-gradient(at 100% 100%, hsla(190,49%,30%,1) 0, transparent 40%);
            background-attachment: fixed;
        }

        /* 2. The Glass Dropdown Styling */
        .glass-nav-dropdown {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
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

        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-10"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-10"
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

    <main class="max-w-7xl mx-auto px-6 pt-32 pb-24">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter">Get In <span class="text-orange-500">Touch</span></h1>
            <p class="text-slate-400 mt-4 max-w-xl mx-auto">Have a question about a device or need cyber services? Our team at Jewel Complex is ready to help.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="glass-panel p-8 rounded-[2.5rem]">
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Full Name</label>
                        <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2 ml-1">Message</label>
                        <textarea name="message" rows="4" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 focus:border-orange-500 outline-none transition"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-black py-5 rounded-2xl uppercase tracking-widest shadow-lg shadow-orange-500/20 transition transform active:scale-95">
                        Send Message
                    </button>
                </form>
            </div>

            <div class="space-y-6">
                <div class="glass-panel p-8 rounded-[2rem] flex items-start gap-6">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-xl flex items-center justify-center text-orange-500 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold uppercase tracking-tight text-lg mb-1">Our Location</h3>
                        <p class="text-slate-400">Jewel Complex, Ground Floor, Roysambu, Nairobi.</p>
                    </div>
                </div>
                <a href="https://wa.me/254793757451" class="glass-panel p-8 rounded-[2rem] flex items-center gap-6 hover:bg-white/10 transition group">
                    <div class="w-12 h-12 bg-green-500/10 rounded-xl flex items-center justify-center text-green-500 shrink-0 group-hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.025 3.204l-.671 2.451 2.51-.659c.906.521 1.914.796 2.903.797 3.18 0 5.765-2.586 5.767-5.767 0-3.18-2.585-5.792-5.766-5.792z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold uppercase tracking-tight text-lg mb-1">WhatsApp Us</h3>
                        <p class="text-slate-400">+254 793 757 451</p>
                    </div>
                </a>
            </div>
        </div>
    </main>

<section class="mt-20">
    <div class="glass-panel overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl relative group">
        <div class="absolute top-6 left-6 z-10">
            <div class="bg-slate-950/80 backdrop-blur-md border border-white/10 px-6 py-3 rounded-2xl">
                <p class="text-[10px] uppercase tracking-[0.2em] text-orange-500 font-bold mb-1">Our Location</p>
                <h3 class="text-white font-bold text-sm">Jewel Complex, Roysambu</h3>
            </div>
        </div>

        <div class="w-full h-[450px] grayscale-[0.8] contrast-[1.2] invert-[0.9] hue-rotate-[180deg] group-hover:grayscale-0 transition-all duration-700">
            <iframe
                width="100%"
                height="100%"
                frameborder="0"
                scrolling="no"
                marginheight="0"
                marginwidth="0"
                src="https://maps.google.com/maps?q=Jewel%20Complex%2C%20Roysambu%2C%20Nairobi&t=&z=15&ie=UTF8&iwloc=&output=embed">
            </iframe>
        </div>

        <div class="absolute bottom-6 right-6 z-10">
            <a href="https://maps.app.goo.gl/3A3D2D3E" target="_blank" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-lg shadow-orange-500/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                Open in Maps
            </a>
        </div>
    </div>
</section>

    <footer class="relative mt-32 border-t border-white/5 bg-slate-950/40 backdrop-blur-md pt-20 pb-10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 mb-16">

            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <span class="text-white font-black italic text-xl">V</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase font-outfit text-white">
                        VES<span class="text-orange-500">CONNECTIONS</span>
                    </span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                    Your trusted partner for premium refurbished devices and expert technical support in Nairobi. Quality you can feel, prices you can afford.
                </p>
                <div class="flex gap-4 pt-2">
                    </div>
            </div>

            <div class="bg-white/5 border border-white/10 p-8 rounded-[2rem] relative overflow-hidden group hover:border-orange-500/30 transition-all duration-500">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-500/10 rounded-full blur-3xl group-hover:bg-orange-500/20 transition-all"></div>

                <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Visit Our Shop
                </h4>

                <div class="space-y-4 text-sm font-medium">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Mon — Fri</span>
                        <span class="text-white">7:00 AM - 8:00 PM</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Saturday</span>
                        <span class="text-white">7:00 AM - 5:00 PM</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-white/5">
                        <span class="text-slate-400">Sunday</span>
                        <span class="text-orange-500 font-bold italic uppercase text-[10px] tracking-widest">Closed</span>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-4">Location</h4>
                    <p class="text-slate-400 text-sm">Jewel Complex, Roysambu</p>
                    <p class="text-slate-400 text-sm">Thika Road, Nairobi, Kenya</p>
                </div>
                <div>
                    <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-4">Quick Contact</h4>
                    <a href="https://wa.me/254793757451" class="group flex items-center gap-3 text-green-500 hover:text-green-400 transition-colors font-bold">
                        <span class="text-sm italic uppercase tracking-widest border-b border-green-500/30 group-hover:border-green-400">Message on WhatsApp</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-white/5 pt-10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-[10px] uppercase tracking-[0.3em] font-medium order-2 md:order-1">
                © 2026 VES Connections Ltd. All Rights Reserved.
            </p>
            <div class="flex gap-8 order-1 md:order-2">
                <a href="{{ route('shop') }}" class="text-slate-500 hover:text-orange-500 text-[10px] uppercase tracking-widest transition">Shop</a>
                <a href="{{ route('services') }}" class="text-slate-500 hover:text-orange-500 text-[10px] uppercase tracking-widest transition">Services</a>
                <a href="{{ route('contact') }}" class="text-slate-500 hover:text-orange-500 text-[10px] uppercase tracking-widest transition">Support</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
