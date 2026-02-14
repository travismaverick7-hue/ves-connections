<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - VES Connections</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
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
        }
        .text-pop {
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 2px 5px rgba(0, 0, 0, 0.2);
        }
    </style>

    @section('meta')
         <meta property="og:title" content="{{ $product->name }} - KES {{ number_format($product->price) }}">
         <meta property="og:description" content="{{ Str::limit($product->description, 100) }}">
         <meta property="og:image" content="{{ asset('storage/' . $product->image) }}">
    @endsection


</head>
<body class="mesh-gradient-bg text-white min-h-screen">

    <nav class="bg-slate-900/80 backdrop-blur-lg sticky top-0 w-full z-50 border-b border-white/10">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center">
                    <span class="text-white font-black text-xl italic">V</span>
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase">VES<span class="text-orange-500">Connections</span></span>
            </a>
            <a href="/shop" class="text-sm font-bold text-slate-400 hover:text-orange-500 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                BACK TO SHOP
            </a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <div class="glass-panel rounded-[3rem] p-8 flex items-center justify-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="max-h-[500px] object-contain drop-shadow-[0_35px_60px_rgba(0,0,0,0.6)] group-hover:scale-105 transition-transform duration-700">
                @else
                    <p class="text-slate-500">Image coming soon</p>
                @endif
            </div>

            <div class="flex flex-col justify-center">
                <span class="inline-block px-4 py-1 rounded-full bg-orange-500/20 text-orange-500 text-xs font-black uppercase tracking-widest mb-4">
                    {{ $product->category }}
                </span>
                <h1 class="text-5xl md:text-6xl font-black tracking-tighter mb-4 leading-tight">
                    {{ $product->name }}
                </h1>

                <div class="flex items-center gap-4 mb-8">
                    <p class="text-4xl font-black text-white">
                        <span class="text-orange-500 text-lg font-medium mr-1">KES</span>{{ number_format($product->price) }}
                    </p>
                    <span class="text-green-500 font-bold bg-green-500/10 px-3 py-1 rounded-lg text-sm uppercase tracking-wide">
                        In Stock
                    </span>
                </div>

                <div class="glass-panel rounded-3xl p-6 mb-8">
                    <h3 class="font-bold text-slate-300 uppercase text-xs tracking-widest mb-3">Description</h3>
                    <p class="text-slate-400 leading-relaxed italic">
                        "{{ $product->description }}"
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="https://wa.me/254793757451?text=I'm%20interested%20in%20the%20{{ urlencode($product->name) }}"
                       target="_blank"
                       class="flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-green-500/20 transition-all hover:scale-[1.02] active:scale-95">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-4.752 7.408h-.016c-1.244 0-2.454-.335-3.511-.968l-.252-.15-2.61.685.697-2.545-.164-.26a8.182 8.182 0 01-1.255-4.39c0-4.524 3.684-8.207 8.21-8.207 2.193 0 4.256.853 5.805 2.404a8.15 8.15 0 012.404 5.806c0 4.525-3.685 8.207-8.21 8.207m8.81-12.09A11.45 11.45 0 0012.445 1.35C6.113 1.35.962 6.5.959 12.834c0 2.025.53 4.003 1.536 5.742L1.008 23l4.545-1.192a11.41 11.41 0 005.388 1.353h.005c6.33 0 11.481-5.15 11.484-11.486a11.403 11.403 0 00-3.612-8.151z"/></svg>
                        BUY ON WHATSAPP
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="glass-panel p-8 rounded-3xl">
                <div class="text-3xl mb-4">🛡️</div>
                <h4 class="font-bold mb-2">Original Product</h4>
                <p class="text-slate-400 text-sm">100% authentic device with valid manufacturer warranty.</p>
            </div>
            <div class="glass-panel p-8 rounded-3xl">
                <div class="text-3xl mb-4">📍</div>
                <h4 class="font-bold mb-2">Pick up at Roysambu</h4>
                <p class="text-slate-400 text-sm">Visit Jewel Complex to test the device before you pay.</p>
            </div>
            <div class="glass-panel p-8 rounded-3xl">
                <div class="text-3xl mb-4">🚚</div>
                <h4 class="font-bold mb-2">Swift Delivery</h4>
                <p class="text-slate-400 text-sm">Same-day delivery available within Nairobi environs.</p>
            </div>
        </div>
        <div class="mt-32">
            <div class="flex items-center gap-4 mb-12">
                <h2 class="text-3xl font-black tracking-tighter uppercase">You Might <span class="text-orange-500">Also Like</span></h2>
                <div class="flex-grow h-px bg-white/10"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedProducts as $related)
                <div class="glass-panel p-6 rounded-[2rem] group hover:-translate-y-2 transition-all duration-500">
                    <div class="h-48 mb-6 bg-white/5 rounded-2xl overflow-hidden flex items-center justify-center p-4">
                        <img src="{{ asset('storage/' . $related->image) }}"
                             alt="{{ $related->name }}"
                             class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500">
                    </div>

                    <h3 class="text-xl font-bold mb-1">{{ $related->name }}</h3>
                    <p class="text-orange-500 font-black mb-4">KES {{ number_format($related->price) }}</p>

                    <a href="{{ route('product.details', $related->id) }}"
                       class="block text-center bg-white/10 hover:bg-white/20 border border-white/10 py-3 rounded-xl font-bold text-xs transition uppercase tracking-widest">
                        View Product
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <footer class="py-12 text-center text-slate-500 border-t border-white/5">
        <p>© 2026 VES Connections Ltd. Jewel Complex, Roysambu.</p>
    </footer>

</body>
</html>
