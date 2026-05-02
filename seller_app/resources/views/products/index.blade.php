@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight italic">Envanter</h1>
        <p class="text-sm text-zinc-500 mt-1">Mağazanızdaki ürünleri yönetin ve stok takibi yapın.</p>
    </div>
    <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-zinc-900 text-white text-xs font-black uppercase tracking-widest rounded-lg shadow-sm hover:bg-black transition-all group">
        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Yeni Ürün Ekle
    </a>
</div>

<div class="bg-white border zinc-border rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50/50 border-b zinc-border">
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Ürün Detayı</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">Fiyat</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">Stok</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">İşlemler</th>
                </tr>
            </thead>
            <tbody class="divide-y zinc-border">
                @foreach($products as $product)
                <tr class="group hover:bg-zinc-50/50 transition-all">
                    <td class="px-6 py-5">
                        <div class="flex items-center">
                            <div class="h-10 w-10 flex-shrink-0 bg-zinc-100 rounded-lg flex items-center justify-center text-zinc-400 group-hover:bg-indigo-50 group-hover:text-indigo-500 transition-colors overflow-hidden">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V5"></path></svg>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-bold text-zinc-900">{{ $product->name }}</div>
                                <div class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest mt-0.5 italic">ID: #BH-{{ $product->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <span class="text-sm font-black text-zinc-900 tracking-tight italic">${{ number_format($product->price, 2) }}</span>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center justify-center">
                            @if($product->stock > 10)
                                <div class="h-1.5 w-1.5 rounded-full bg-emerald-500 mr-2"></div>
                            @elseif($product->stock > 0)
                                <div class="h-1.5 w-1.5 rounded-full bg-amber-500 mr-2"></div>
                            @else
                                <div class="h-1.5 w-1.5 rounded-full bg-red-500 mr-2"></div>
                            @endif
                            <span class="text-[10px] font-black text-zinc-600 uppercase tracking-widest">{{ $product->stock }} ADET</span>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="p-2 text-zinc-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
