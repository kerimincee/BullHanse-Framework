@extends('layouts.app')

@section('content')
<div class="mb-12">
    <h1 class="text-3xl font-black text-zinc-900 tracking-tight italic">Müşteri Talepleri</h1>
    <p class="text-zinc-500 mt-2 font-medium">Gelen şartnameleri ve müşteri iletişim bilgilerini inceleyin.</p>
</div>

<div class="bg-white border zinc-border rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50/50 border-b zinc-border">
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Müşteri Adı</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest">Telefon</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-center">Durum</th>
                    <th class="px-6 py-4 text-[10px] font-black text-zinc-400 uppercase tracking-widest text-right">Belgeler</th>
                </tr>
            </thead>
            <tbody class="divide-y zinc-border">
                @foreach($orders as $order)
                <tr class="group hover:bg-zinc-50/30 transition-all">
                    <td class="px-6 py-5">
                        <div class="flex items-center space-x-3">
                            <div class="h-8 w-8 rounded-lg bg-zinc-900 flex items-center justify-center text-[10px] font-black text-white italic">
                                {{ strtoupper(substr($order->customer->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-zinc-900">{{ $order->customer->name }}</div>
                                <div class="text-[10px] text-zinc-400 font-bold uppercase tracking-tighter italic">{{ $order->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5">
                        <div class="flex items-center space-x-2 text-zinc-600">
                            <svg class="h-3.5 w-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span class="text-xs font-bold">{{ $order->customer->phone ?? 'Belirtilmedi' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <span class="px-2 py-0.5 bg-zinc-100 text-zinc-500 rounded text-[10px] font-black uppercase tracking-widest border border-zinc-200">Beklemede</span>
                    </td>
                    <td class="px-6 py-5 text-right">
                        <a href="{{ route('orders.download', $order) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-zinc-900 text-white text-[10px] font-black uppercase tracking-widest rounded-lg shadow-sm hover:bg-black transition-all group">
                            <svg class="h-3.5 w-3.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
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
    <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-widest italic">Şu an bir talep bulunmuyor</h3>
</div>
@endif
@endsection
