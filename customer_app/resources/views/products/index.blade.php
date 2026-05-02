@extends('layouts.app')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-black text-zinc-900 tracking-tight italic">Mağaza</h1>
    <p class="text-zinc-500 mt-2 font-medium">BullHanse ekosistemindeki seçkin ürünleri keşfedin.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
    @foreach($products as $product)
    <div class="group relative flex flex-col">
        <div class="h-48 bg-slate-100 relative overflow-hidden rounded-2xl mb-5 border zinc-border">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-violet-500/10 group-hover:scale-110 transition-transform duration-500"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                @else
                    <svg class="w-16 h-16 text-slate-300 group-hover:text-indigo-400 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                @endif
            </div>
            <div class="absolute bottom-4 left-4 right-4 text-center">
                <div class="w-full bg-zinc-900/5 backdrop-blur-sm text-zinc-900 text-[10px] font-black uppercase tracking-widest py-2.5 rounded-xl border zinc-border shadow-sm transform translate-y-12 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                    Stok: {{ $product->stock }} Adet
                </div>
            </div>
        </div>
        
        <div class="flex justify-between items-start px-1">
            <div>
                <h3 class="text-sm font-bold text-zinc-900 group-hover:text-indigo-600 transition-colors">{{ $product->name }}</h3>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-1">{{ $product->seller->name }}</p>
            </div>
            <div class="text-sm font-black text-zinc-900">${{ number_format($product->price, 2) }}</div>
        </div>
    </div>
    @endforeach
</div>
@endsection
