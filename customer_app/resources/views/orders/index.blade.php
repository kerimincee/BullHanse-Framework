@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-12">
    <div>
        <h1 class="text-3xl font-black text-zinc-900 tracking-tight">Sipariş Geçmişi</h1>
        <p class="text-zinc-500 mt-2 font-medium">Geçmiş taleplerinizi ve dosyalarınızı inceleyin.</p>
    </div>
    <a href="{{ route('orders.create') }}" class="inline-flex items-center px-5 py-3 bg-zinc-900 text-white text-xs font-black uppercase tracking-widest rounded-xl shadow-md hover:bg-black transition-all group">
        <svg class="mr-2 h-4 w-4 transform group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Yeni Sipariş
    </a>
</div>

<div class="bg-white border zinc-border rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50/50 border-b zinc-border">
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Ürün / Talep</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Satıcı</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">Durum</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">Dosya</th>
                </tr>
            </thead>
            <tbody class="divide-y zinc-border">
                @foreach($orders as $order)
                <tr class="group hover:bg-zinc-50/30 transition-all">
                    <td class="px-6 py-5">
                        <div class="text-sm font-bold text-zinc-900">{{ $order->product->name ?? 'Genel Talep' }}</div>
                        <div class="text-[10px] text-zinc-400 mt-0.5 font-bold uppercase tracking-tighter">REF: #BS-{{ $order->id }}</div>
                    </td>
                    <td class="px-6 py-5">
                        <span class="text-xs font-bold text-zinc-600">{{ $order->product->seller->name ?? 'BullHanse Merkez' }}</span>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex justify-center">
                            @if($order->status == 'pending')
                                <span class="px-2 py-0.5 bg-zinc-100 text-zinc-500 rounded text-[10px] font-black uppercase tracking-widest border border-zinc-200">Beklemede</span>
                            @else
                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded text-[10px] font-black uppercase tracking-widest border border-indigo-100">{{ ucfirst($order->status) }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('orders.download', $order) }}" target="_blank" class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-zinc-400 hover:text-zinc-900 transition-colors">
                            PDF İndir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($orders->isEmpty())
<div class="text-center py-32 bg-white border zinc-border rounded-xl shadow-sm mt-6">
    <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Henüz bir siparişiniz yok</h3>
</div>
@endif
@endsection
