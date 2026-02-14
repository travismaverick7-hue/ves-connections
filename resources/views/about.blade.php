<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - VES Connections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">

    <style>
        /* Prevents Alpine.js from showing the menu for a split second on page load */
        [x-cloak] { display: none !important; }

        body { font-family: 'Inter', sans-serif; }
        .about-content { font-family: 'Plus Jakarta Sans', sans-serif; }

        h1, h2, h3, .font-outfit {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.02em;
        }

        .mesh-gradient-bg {
            background-color: #0f172a;
            background-image:
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 40%),
                radial-gradient(at 100% 100%, hsla(190,49%,30%,1) 0, transparent 40%),
                radial-gradient(at 50% 50%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-attachment: fixed;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Matches the dropdown effect from other pages */
        .glass-nav-dropdown {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .glass-footer {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }
        .social-footer-icon {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .social-footer-icon:hover {
            transform: translateY(-3px);
            filter: brightness(1.2);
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

        <div class="w-full border-t border-white/10 pt-6">
            <p class="text-center text-xs text-slate-500 uppercase tracking-[0.2em] mb-4 font-bold">Quick Connect</p>
            <div class="flex justify-center gap-6">
                <a href="https://wa.me/254793757451" class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center border border-white/10 text-orange-500">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.483 8.413-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.308 1.655zm6.24-3.586c1.549.922 3.227 1.408 4.937 1.409 5.454 0 9.893-4.439 9.895-9.895.001-2.646-1.03-5.132-2.903-7.005-1.873-1.873-4.359-2.903-7.004-2.903-5.456 0-9.892 4.438-9.895 9.895-.001 1.83.5 3.608 1.447 5.162l-.951 3.473 3.573-.936zm9.599-6.401c-.263-.131-1.551-.766-1.792-.853-.241-.087-.417-.131-.592.131-.175.263-.679.853-.832 1.029-.154.175-.306.197-.569.066-.263-.131-1.11-.409-2.114-1.305-.783-.698-1.312-1.561-1.465-1.824-.154-.263-.016-.405.116-.536.118-.118.263-.306.394-.459.131-.153.175-.263.263-.438.088-.175.044-.328-.022-.459-.066-.131-.592-1.424-.811-1.949-.214-.51-.429-.441-.592-.45l-.505-.009c-.175 0-.459.066-.699.328-.241.263-.92.898-.92 2.191s.941 2.539 1.072 2.714c.131.175 1.853 2.83 4.489 3.968.627.272 1.116.435 1.498.556.63.199 1.202.171 1.654.105.504-.074 1.551-.634 1.77-1.246.219-.613.219-1.138.154-1.246-.066-.109-.241-.175-.504-.306z"/></svg>
                </a>
            </div>
        </div>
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

    <main class="max-w-7xl mx-auto px-6 pt-32 pb-24 about-content">

        <div class="text-center mb-20">
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter mb-4 uppercase">
                WE ARE <span class="text-orange-500">VES CONNECTIONS</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-400 font-light max-w-2xl mx-auto leading-relaxed">
                Nairobi's premier destination for high-end mobile technology, located at the heart of Roysambu.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start mb-24">

            <div class="lg:col-span-5 sticky top-32">
                <div class="glass-panel p-2 rounded-[2.5rem] overflow-hidden border-r-4 border-orange-500/30">
                    <div class="h-[300px] bg-slate-900/50 rounded-[2.2rem] flex flex-col items-center justify-center relative group">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                        <span class="text-orange-500/10 text-8xl font-black font-outfit uppercase tracking-tighter">VES</span>
                        <p class="text-orange-500 font-bold tracking-[0.3em] text-[10px] uppercase mt-2">Authentic Tech</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-px w-12 bg-orange-500"></div>
                    <h2 class="text-3xl font-black uppercase tracking-tight">Our <span class="text-orange-500">Story</span></h2>
                </div>

                <div class="space-y-6 text-slate-400 text-base leading-relaxed">
                    <p class="first-letter:text-5xl first-letter:font-black first-letter:text-orange-500 first-letter:mr-3 first-letter:float-left">
                        <span class="text-white font-bold">VES Connections Limited</span> is your trusted one-stop technology and digital service hub, dedicated to providing quality products and reliable solutions to individuals and businesses.
                    </p>

                    <p>
                        We specialize in the sale of <span class="text-white">new and refurbished smartphones</span>, genuine phone accessories, and professional phone repair services carried out by skilled technicians.
                    </p>

                    <div class="bg-white/5 border-l-2 border-orange-500 p-6 rounded-r-2xl my-8">
                        <p class="italic text-slate-300">
                            Beyond devices, we offer essential cyber services including KRA registration, tax returns filing, business registration, and other eCitizen solutions, making everyday digital processes easier for our clients.
                        </p>
                    </div>

                    <p>
                        We also provide fast and affordable printing, photocopying, and document services. At <span class="text-orange-500 font-semibold">VES Connections</span>, we combine technology, convenience, and customer-focused service to meet all your tech and digital needs under one roof.
                    </p>
                </div>
            </div>
        </div>
        <div class="mt-24 mb-32">
    <div class="flex items-center gap-4 mb-12">
        <div class="h-px w-12 bg-orange-500"></div>
        <h2 class="text-3xl font-black uppercase tracking-tight">Why Choose <span class="text-orange-500">Us</span></h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass-panel p-8 rounded-[2rem] hover:bg-orange-500/5 transition-all duration-500 group border-b-4 border-transparent hover:border-orange-500">
            <div class="w-12 h-12 bg-orange-500/10 rounded-2xl flex items-center justify-center mb-6 text-orange-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-xl font-black uppercase mb-3">Premium Devices</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Top-tier new and refurbished smartphones with guaranteed authenticity.</p>
        </div>

        <div class="glass-panel p-8 rounded-[2rem] hover:bg-blue-500/5 transition-all duration-500 group border-b-4 border-transparent hover:border-blue-500">
            <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-6 text-blue-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-xl font-black uppercase mb-3">Cyber Hub</h3>
            <p class="text-sm text-slate-500 leading-relaxed">KRA, eCitizen, and business registration services handled by experts.</p>
        </div>

        <div class="glass-panel p-8 rounded-[2rem] hover:bg-green-500/5 transition-all duration-500 group border-b-4 border-transparent hover:border-green-500">
            <div class="w-12 h-12 bg-green-500/10 rounded-2xl flex items-center justify-center mb-6 text-green-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-black uppercase mb-3">Tech Repairs</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Professional hardware and software solutions for all mobile devices.</p>
        </div>

        <div class="glass-panel p-8 rounded-[2rem] hover:bg-orange-500/5 transition-all duration-500 group border-b-4 border-transparent hover:border-orange-500">
            <div class="w-12 h-12 bg-orange-500/10 rounded-2xl flex items-center justify-center mb-6 text-orange-500 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 012-2H5a2 2 0 012 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
            </div>
            <h3 class="text-xl font-black uppercase mb-3">Express Print</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Fast, high-quality photocopying and document processing services.</p>
        </div>
    </div>
</div>
    </main>

    <footer class="relative mt-20 pt-16 pb-10 overflow-hidden glass-footer">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2/3 h-px bg-gradient-to-r from-transparent via-orange-500/40 to-transparent"></div>

    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">

            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center shadow-lg shadow-orange-500/20">
                        <span class="text-white font-black italic">V</span>
                    </div>
                    <span class="text-xl font-black tracking-tighter uppercase font-outfit text-white">VES<span class="text-orange-500">CONNECTIONS</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Premium tech destination at the heart of Roysambu. We bridge the gap between quality gadgets and affordability.
                </p>

                <div class="flex gap-3">
                    <a href="https://wa.me/254793757451" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center social-footer-icon hover:bg-[#25D366]">
                        <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>

            <div class="lg:pl-10">
                <h4 class="text-white font-bold uppercase text-[10px] tracking-[0.2em] mb-6">Explore</h4>
                <ul class="space-y-4 text-slate-400 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-orange-500 transition-colors">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-orange-500 transition-colors">Catalog</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-orange-500 transition-colors">Services</a></li>
                </ul>
            </div>

            <div>
                <div class="bg-white/[0.03] backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-2xl">
                    <h4 class="text-white font-bold uppercase text-[10px] tracking-[0.2em] mb-4 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                        Shop Hours
                    </h4>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Mon - Fri</span>
                            <span class="text-white font-medium">7am - 8pm</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-white/5">
                            <span class="text-slate-400">Sat</span>
                            <span class="text-white font-medium">7am - 5pm</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold uppercase text-[10px] tracking-[0.2em] mb-6">Location</h4>
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center shrink-0 border border-white/10">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="text-xs">
                        <p class="text-white font-bold mb-1">Jewel Complex, Roysambu</p>
                        <p class="text-slate-400">Nairobi, Kenya</p>
                        <a href="https://maps.google.com" target="_blank" class="text-orange-500 font-bold mt-2 inline-block">GET DIRECTIONS</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/5 pt-8 text-center">
            <p class="text-slate-500 text-[9px] uppercase tracking-[0.3em] font-medium">
                © 2026 VES Connections Ltd. All Rights Reserved.
            </p>
        </div>
    </div>
</footer>

</body>
</html>
