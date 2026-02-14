<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - VES Connections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Outfit:wght@300;600;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-black, .font-extrabold {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.02em;
        }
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
        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .group:hover .product-glow { opacity: 0.6; transform: scale(1.4); }
        .product-glow {
            position: absolute;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.4) 0%, transparent 70%);
            filter: blur(25px);
            opacity: 0;
            transition: all 0.5s ease;
            pointer-events: none;
            z-index: 0;
        }
        .glass-nav {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-pop {
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        .glass-footer {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        .footer-link {
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.6);
        }
        .footer-link:hover {
            color: #f97316;
            transform: translateX(5px);
        }
        html { scroll-behavior: smooth; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="mesh-gradient-bg text-white min-h-screen">

<div id="mobile-menu" class="fixed inset-0 z-[100] translate-x-full transition-transform duration-500 ease-in-out lg:hidden">
    <div class="absolute inset-0 bg-slate-950/90 backdrop-blur-2xl"></div>
    <div class="relative h-full w-full flex flex-col p-8">
        <button onclick="toggleMenu()" class="self-end p-2 text-white/50 hover:text-orange-500 transition-colors">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <nav class="mt-12 flex flex-col gap-8 text-center">
            <a href="{{ route('home') }}" class="text-4xl font-black italic tracking-tighter text-white hover:text-orange-500 transition">HOME</a>
            <a href="{{ route('shop') }}" class="text-4xl font-black italic tracking-tighter text-orange-500 transition">SHOP</a>
            <a href="{{ route('services') }}" class="text-4xl font-black italic tracking-tighter text-white hover:text-orange-500 transition">SERVICES</a>
            <a href="{{ route('about') }}" class="text-4xl font-black italic tracking-tighter text-white hover:text-orange-500 transition">ABOUT</a>
            <a href="{{ route('contact') }}" class="text-4xl font-black italic tracking-tighter text-white hover:text-orange-500 transition">CONTACT</a>
        </nav>
    </div>
</div>

<nav class="glass-nav fixed top-0 w-full z-50 px-6 py-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
            <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                <span class="text-white font-black text-xl italic font-outfit">V</span>
            </div>
            <span class="text-xl md:text-2xl font-black tracking-tighter uppercase font-outfit text-white">
                VES<span class="text-orange-500">CONNECTIONS</span>
            </span>
        </a>

        <div class="hidden lg:flex items-center gap-8 font-semibold tracking-wide text-xs uppercase">
             <a href="{{ route('home') }}" class="text-white hover:text-orange-500 transition">Home</a>
             <a href="{{ route('shop') }}" class="text-orange-500">Shop</a>
             <a href="{{ route('services') }}" class="text-white hover:text-orange-500 transition">Services</a>
             <a href="{{ route('about') }}" class="text-white hover:text-orange-500 transition">About</a>
             <a href="{{ route('contact') }}" class="text-white hover:text-orange-500 transition">Contact</a>
             <a href="https://wa.me/254793757451" class="bg-orange-500 px-6 py-2.5 rounded-full shadow-lg hover:scale-105 transition-all text-white">Order Now</a>
        </div>

        <button onclick="toggleMenu()" class="lg:hidden z-50 flex flex-col gap-1.5 items-end p-2 group">
            <div class="w-6 h-0.5 bg-white rounded-full group-hover:bg-orange-500 transition-colors"></div>
            <div class="w-4 h-0.5 bg-orange-500 rounded-full"></div>
            <div class="w-6 h-0.5 bg-white rounded-full group-hover:bg-orange-500 transition-colors"></div>
        </button>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 pt-32 pb-24">
    <div class="flex flex-col lg:flex-row gap-8">

        <aside class="lg:w-64 flex-shrink-0">
            <div class="glass-panel rounded-3xl p-6 sticky top-32">
                <h3 class="text-xs font-black uppercase tracking-widest text-orange-500 mb-6 italic">Categories</h3>
                <nav class="flex flex-col gap-2">

                    <a href="{{ route('shop') }}"
                       class="group flex items-center gap-3 p-3 rounded-xl transition-all {{ !request('category') ? 'bg-orange-500/20 border border-orange-500/30' : 'hover:bg-white/5 border border-transparent' }}">
                        <span class="text-sm font-bold {{ !request('category') ? 'text-white' : 'text-slate-400' }}">All Collections</span>
                    </a>

                    <a href="{{ route('shop', ['category' => 'Refurbished']) }}"
                       class="group flex items-center gap-3 p-3 rounded-xl transition-all {{ request('category') == 'Refurbished' ? 'bg-orange-500/20 border border-orange-500/30' : 'hover:bg-white/5 border border-transparent' }}">
                        <div class="w-8 h-8 rounded-lg bg-orange-500/10 flex items-center justify-center">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-sm font-bold {{ request('category') == 'Refurbished' ? 'text-white' : 'text-slate-400' }}">Smartphones</span>
                    </a>

                    <a href="{{ route('shop', ['category' => 'Accessories']) }}"
                       class="group flex items-center gap-3 p-3 rounded-xl transition-all {{ request('category') == 'Accessories' ? 'bg-blue-500/20 border border-blue-500/30' : 'hover:bg-white/5 border border-transparent' }}">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-4.514A9.01 9.01 0 0012 15c1.289 0 2.499-.27 3.591-.755"></path></svg>
                        </div>
                        <span class="text-sm font-bold {{ request('category') == 'Accessories' ? 'text-white' : 'text-slate-400' }}">Accessories</span>
                    </a>
                    <a href="{{ route('shop', ['category' => 'Spares']) }}"
                         class="group flex items-center justify-between p-3 rounded-xl transition-all {{ request('category') == 'Spares' ? 'bg-emerald-500/20 border border-emerald-500/30' : 'hover:bg-white/5 border border-transparent' }}">
                          <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="text-sm font-bold {{ request('category') == 'Spares' ? 'text-white' : 'text-slate-400' }}">Spares & Parts</span>
                          </div>
                          <span class="text-[10px] bg-white/10 px-2 py-1 rounded-md text-slate-400 font-bold">{{ $spareCount }}</span>
                    </a>
                </nav>
            </div>
        </aside>

        <div class="flex-grow">
            <div class="glass-panel p-3 rounded-3xl mb-12">
                <form action="{{ route('shop') }}" method="GET" class="flex flex-col lg:flex-row gap-3">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search model or accessory..."
                           class="flex-grow bg-white/5 border border-white/10 rounded-xl px-5 py-3 text-sm text-white focus:ring-1 focus:ring-orange-500 outline-none">

                    <select name="sort" onchange="this.form.submit()" class="bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-xs text-white outline-none">
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>

                    <button type="submit" class="bg-orange-500 px-8 py-3 rounded-xl font-bold text-sm hover:scale-105 transition">Search</button>
                </form>
            </div>

            @php
                // We split the results that the controller sent us
                $phones = $products->filter(fn($p) => str_contains(strtolower($p->category), 'refurbished'));
                $extras = $products->filter(fn($p) => str_contains(strtolower($p->category), 'accessor') || str_contains(strtolower($p->category), 'watch'));
            @endphp

            @if($products->count() > 0)

                @if($phones->count() > 0)
                <section class="mb-16">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-2xl font-black uppercase italic">Smartphones</h2>
                        <div class="h-px flex-grow bg-gradient-to-r from-orange-500/40 to-transparent"></div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($phones as $product)
                            <div class="glass-panel p-3 rounded-[1.5rem] group hover:-translate-y-2 flex flex-col">
                                <div class="aspect-square mb-4 bg-white/5 rounded-2xl overflow-hidden flex items-center justify-center p-4 relative">
                                    <div class="product-glow"></div>
                                    <img src="{{ asset('storage/' . $product->image) }}" class="max-h-full max-w-full object-contain z-10">
                                </div>
                                <h2 class="text-base font-bold mb-1 truncate">{{ $product->name }}</h2>
                                <p class="text-xl font-black mb-4"><span class="text-orange-500 text-[10px] mr-1">KES</span>{{ number_format($product->price) }}</p>
                                <a href="{{ route('product.details', $product->id) }}" class="text-center bg-white/5 border border-white/10 py-2 rounded-lg font-bold text-[10px] uppercase transition hover:bg-orange-500">Details</a>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif

                @if($extras->count() > 0)
                <section class="mb-16">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-2xl font-black uppercase italic text-blue-400">Accessories</h2>
                        <div class="h-px flex-grow bg-gradient-to-r from-blue-500/40 to-transparent"></div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($extras as $product)
                            <div class="glass-panel p-3 rounded-[1.5rem] group hover:-translate-y-2 flex flex-col">
                                <div class="aspect-square mb-4 bg-white/5 rounded-2xl overflow-hidden flex items-center justify-center p-4 relative">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="max-h-full max-w-full object-contain">
                                </div>
                                <h2 class="text-base font-bold mb-1 truncate">{{ $product->name }}</h2>
                                <p class="text-xl font-black mb-4"><span class="text-blue-500 text-[10px] mr-1">KES</span>{{ number_format($product->price) }}</p>
                                <a href="{{ route('product.details', $product->id) }}" class="text-center bg-white/5 border border-white/10 py-2 rounded-lg font-bold text-[10px] uppercase transition hover:bg-blue-500">Details</a>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif

            @else
                <div class="text-center py-24 glass-panel rounded-[3rem]">
                    <p class="text-5xl mb-6">🔍</p>
                    <h2 class="text-2xl font-black uppercase italic text-white">No items found matching your criteria</h2>
                    <a href="{{ route('shop') }}" class="inline-block mt-4 text-orange-500 font-bold underline">Clear all filters</a>
                </div>
            @endif

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</main>

<footer class="glass-footer pt-16 pb-8 mt-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-black text-xl italic font-outfit">V</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter uppercase font-outfit text-white">VES<span class="text-orange-500">CONNECTIONS</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Your premier destination for high-end smartphones and genuine accessories in Kenya.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-xs">Shop</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="{{ route('shop', ['category' => 'Refurbished']) }}" class="footer-link">Smartphones</a></li>
                    <li><a href="{{ route('shop', ['category' => 'Accessories']) }}" class="footer-link">Accessories</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-xs">Support</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="{{ route('about') }}" class="footer-link">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Contact</a></li>
                </ul>
            </div>
            <div class="glass-panel p-6 rounded-2xl border-orange-500/20">
                <h4 class="text-orange-500 font-bold mb-4 uppercase tracking-widest text-xs">Visit Us</h4>
                <p class="text-slate-300 text-sm mb-4">Jewel Complex, Roysambu<br>Nairobi, Kenya</p>
                <a href="tel:+254793757451" class="text-white font-bold text-sm block hover:text-orange-500 transition">+254 793 757 451</a>
            </div>
        </div>
        <div class="pt-8 border-t border-white/5 text-center">
            <p class="text-[10px] text-slate-500 uppercase tracking-[0.3em]">
                &copy; 2026 VES CONNECTIONS LTD. ALL RIGHTS RESERVED.
            </p>
        </div>
    </div>
</footer>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mobile-menu');
        const body = document.body;
        menu.classList.toggle('translate-x-full');
        menu.classList.toggle('translate-x-0');
        body.style.overflow = menu.classList.contains('translate-x-0') ? 'hidden' : 'auto';
    }
</script>
</body>
</html>
