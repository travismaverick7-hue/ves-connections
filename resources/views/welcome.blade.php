<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VES Connections - Premium Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Outfit:wght@300;600;800;900&display=swap" rel="stylesheet">
    <style>
        /* Professional Tech Typography */
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-outfit { font-family: 'Outfit', sans-serif; letter-spacing: -0.02em; }

        .mesh-gradient-bg {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 40%),
                radial-gradient(at 100% 0%, hsla(225,39%,30%,1) 0, transparent 40%),
                radial-gradient(at 50% 50%, hsla(339,49%,30%,1) 0, transparent 50%),
                radial-gradient(at 0% 100%, hsla(190,49%,30%,1) 0, transparent 40%),
                radial-gradient(at 100% 100%, hsla(253,16%,7%,1) 0, transparent 40%);
            background-attachment: fixed;
        }

        .glass-nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-text-gradient {
            background: linear-gradient(to right, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-pop {
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-100%); } }
        @keyframes marquee2 { 0% { transform: translateX(100%); } 100% { transform: translateX(0%); } }
        .animate-marquee { animation: marquee 25s linear infinite; }
        .animate-marquee2 { animation: marquee2 25s linear infinite; }
    </style>
</head>
<body class="mesh-gradient-bg text-white">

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

        <div class="flex items-center gap-4 md:hidden">
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white focus:outline-none">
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
         class="md:hidden absolute left-0 right-0 top-full bg-slate-900/95 backdrop-blur-xl border-b border-white/10 py-8 px-6 space-y-6 flex flex-col items-center shadow-2xl">

        <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="text-lg font-bold uppercase tracking-widest {{ request()->routeIs('home') ? 'text-orange-500' : 'text-white' }}">Home</a>
        <a href="{{ route('shop') }}" @click="mobileMenuOpen = false" class="text-lg font-bold uppercase tracking-widest {{ request()->routeIs('shop') ? 'text-orange-500' : 'text-white' }}">Shop</a>
        <a href="{{ route('services') }}" @click="mobileMenuOpen = false" class="text-lg font-bold uppercase tracking-widest {{ request()->routeIs('services') ? 'text-orange-500' : 'text-white' }}">Services</a>
        <a href="{{ route('about') }}" @click="mobileMenuOpen = false" class="text-lg font-bold uppercase tracking-widest {{ request()->routeIs('about') ? 'text-orange-500' : 'text-white' }}">About</a>
        <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="text-lg font-bold uppercase tracking-widest {{ request()->routeIs('contact') ? 'text-orange-500' : 'text-white' }}">Contact</a>

        <div class="pt-4 w-full">
            <a href="https://wa.me/254793757451" class="block w-full text-center bg-white/5 border border-white/10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest">
                WhatsApp Support
            </a>
        </div>
    </div>
</nav>
    <header class="relative pt-48 pb-32 overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-orange-400 text-xs font-bold uppercase tracking-widest mb-6 animate-bounce">
                    New Arrivals: Tecno Camon 30 Series
                </span>

                <h1 class="text-6xl md:text-8xl font-black leading-[1.1] tracking-tighter mb-8 hero-text-gradient text-pop">
                    THE FUTURE IS <br>
                    <span class="text-orange-500 italic">MOBILE.</span>
                </h1>

                <p class="text-xl md:text-2xl text-slate-400 font-light max-w-2xl mx-auto mb-12 leading-relaxed">
                    Premium gadgets, authentic quality, and the best deals.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('shop') }}" class="group bg-white text-slate-900 px-10 py-5 rounded-2xl font-black text-lg transition-all hover:bg-orange-500 hover:text-white flex items-center justify-center gap-2">
                        Browse Catalog
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a href="https://wa.me/254793757451" class="bg-white/5 hover:bg-white/10 border border-white/10 backdrop-blur-md px-10 py-5 rounded-2xl font-bold text-lg transition-all flex items-center justify-center gap-2">
                        WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </header>

    <section class="py-12 border-y border-white/5 bg-white/[0.02]">
        <div class="container mx-auto px-6 mb-8 text-center">
            <p class="text-xs font-bold tracking-[0.3em] text-slate-500 uppercase">Authorized Retailer & Partner</p>
        </div>
        <div class="relative flex overflow-x-hidden group">
            <div class="py-4 animate-marquee whitespace-nowrap flex items-center gap-12 md:gap-24">
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Apple</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Samsung</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Tecno</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Infinix</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Oppo</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Redmi</span>
                <span class="text-orange-500/30 text-2xl pr-12">•</span>
            </div>
            <div class="absolute top-0 py-4 animate-marquee2 whitespace-nowrap flex items-center gap-12 md:gap-24" aria-hidden="true">
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Apple</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Samsung</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Tecno</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Infinix</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Oppo</span>
                <span class="text-orange-500/30 text-2xl">•</span>
                <span class="text-3xl md:text-5xl font-black text-white/20 hover:text-orange-500 transition-colors uppercase tracking-tighter">Redmi</span>
                <span class="text-orange-500/30 text-2xl pr-12">•</span>
            </div>
        </div>
    </section>

    <section class="py-24 max-w-7xl mx-auto px-6">
    <div class="flex items-end justify-between mb-12">
        <div>
            <h2 class="text-4xl font-black tracking-tighter uppercase">Featured <span class="text-orange-500 italic font-light">Deals</span></h2>
            <p class="text-slate-400 text-sm mt-2">Handpicked quality devices at unbeatable prices.</p>
        </div>
        <a href="{{ route('shop') }}" class="hidden md:flex items-center gap-2 text-orange-500 font-bold text-xs uppercase tracking-[0.2em] hover:gap-4 transition-all">
            View Full Shop
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @foreach($featuredProducts as $product)
        <div class="glass-panel p-3 rounded-[1.5rem] group hover:-translate-y-1 transition-all duration-500 flex flex-col">
            <div class="aspect-square mb-4 bg-white/5 rounded-2xl overflow-hidden flex items-center justify-center p-4 relative">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="max-h-full max-w-full object-contain drop-shadow-xl group-hover:scale-110 transition-transform duration-500">

                <div class="absolute bottom-2 right-2 px-2 py-1 bg-slate-950/80 backdrop-blur-md rounded-lg border border-white/10">
                    <p class="text-[10px] font-black text-white"><span class="text-orange-500 text-[8px] mr-0.5">KES</span>{{ number_format($product->price) }}</p>
                </div>
            </div>

            <h3 class="text-sm font-bold mb-1 truncate text-white uppercase tracking-tight">{{ $product->name }}</h3>

            <div class="grid grid-cols-2 gap-2 mt-auto">
                <a href="{{ route('product.details', $product->id) }}"
                   class="text-center bg-white/5 hover:bg-white/10 border border-white/10 py-2 rounded-lg font-bold text-[9px] uppercase tracking-wider transition">
                     View
                </a>
                <a href="https://wa.me/254793757451?text=Interested%20in%20the%20{{ urlencode($product->name) }}"
                   class="text-center bg-green-500 hover:bg-green-600 py-2 rounded-lg font-bold text-[9px] uppercase tracking-wider transition text-white">
                     Buy
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-10 md:hidden text-center">
        <a href="{{ route('shop') }}" class="inline-block bg-white/5 border border-white/10 px-8 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest">
            Browse All Phones & Accessories
        </a>
    </div>
</section>

    <footer class="relative mt-20 pt-20 pb-10 overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2/3 h-px bg-gradient-to-r from-transparent via-orange-500/50 to-transparent"></div>

    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 mb-16">

            <div class="lg:col-span-1">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <span class="text-white font-black italic">V</span>
                    </div>
                    <span class="text-xl font-black tracking-tighter uppercase font-outfit">VES<span class="text-orange-500">CONNECTIONS</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Your #1 trusted destination for the latest smartphones and gadgets. We specialize in quality refurbished devices at Jewel Complex, Roysambu.
                </p>

                <div class="flex gap-3">
                    <a href="https://facebook.com/VesConnections" target="_blank" class="w-9 h-9 rounded-lg bg-white/[0.03] border border-white/10 flex items-center justify-center hover:bg-[#1877F2] hover:border-[#1877F2] transition-all duration-300 group" title="Facebook">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>

                    <a href="https://www.instagram.com/vesconnectionsltd" target="_blank" class="w-9 h-9 rounded-lg bg-white/[0.03] border border-white/10 flex items-center justify-center hover:bg-gradient-to-tr hover:from-[#f9ce34] hover:via-[#ee2a7b] hover:to-[#6228d7] hover:border-transparent transition-all duration-300 group" title="Instagram">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.981 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>

                    <a href="https://x.com/VESCONNECTIONS1" target="_blank" class="w-9 h-9 rounded-lg bg-white/[0.03] border border-white/10 flex items-center justify-center hover:bg-black hover:border-white/20 transition-all duration-300 group" title="X">
                        <svg class="w-3.5 h-3.5 fill-white" viewBox="0 0 24 24"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>
                    </a>

                    <a href="https://wa.me/254793757451" target="_blank" class="w-9 h-9 rounded-lg bg-white/[0.03] border border-white/10 flex items-center justify-center hover:bg-[#25D366] hover:border-[#25D366] transition-all duration-300 group" title="WhatsApp">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-6">Navigation</h4>
                <ul class="space-y-4 text-slate-400 text-sm font-medium">
                    <li><a href="{{ route('home') }}" class="hover:text-orange-500 transition-colors">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-orange-500 transition-colors">Shop Catalog</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-orange-500 transition-colors">Our Story</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-orange-500 transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white/[0.03] backdrop-blur-xl border border-white/10 rounded-[2rem] p-6 shadow-2xl">
                    <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-6 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>
                        Shop Hours
                    </h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Mon - Fri</span>
                            <span class="text-white font-semibold">7:00 AM - 8:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400">Saturday</span>
                            <span class="text-white font-semibold">7:00 AM - 5:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-white/5">
                            <span class="text-slate-400">Sunday</span>
                            <span class="text-orange-500 font-bold uppercase text-[10px] tracking-widest">Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold uppercase text-xs tracking-[0.2em] mb-6">Location</h4>
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center shrink-0 border border-white/10">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="text-sm">
                        <p class="text-white font-bold mb-1">Jewel Complex, Roysambu</p>
                        <p class="text-slate-400">Thika Road, Nairobi, Kenya</p>
                        <a href="https://maps.google.com" target="_blank" class="text-orange-500 hover:underline mt-2 inline-block font-bold text-xs uppercase tracking-widest">View on Maps</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] text-slate-500 uppercase tracking-[0.3em] font-medium">
                 &copy; 2026 VES CONNECTIONS LTD. ALL RIGHTS RESERVED.
            </p>
             <div class="flex items-center gap-3 group cursor-pointer">
                 <span class="text-[9px] text-slate-600 uppercase tracking-widest">Developed by</span>
                     <a href="https://www.linkedin.com/in/anthony-maverick-7b45473b0/" target="_blank" class="flex items-center gap-2">
                     <svg class="w-3 h-3 fill-slate-600 group-hover:fill-orange-500 transition-colors duration-300" viewBox="0 0 24 24">
                         <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                     </svg>
                     <span class="text-[10px] text-orange-500/80 font-black uppercase tracking-tighter group-hover:text-orange-500 transition-colors duration-300">
                              Anthony Maverick
        </span>
    </a>

    <div class="w-1 h-1 bg-orange-500 rounded-full animate-pulse"></div>
</div>
</div>
    </div>
</footer>
</body>
</html>
