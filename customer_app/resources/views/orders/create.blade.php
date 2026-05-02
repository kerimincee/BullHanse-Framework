@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-12 text-center">
        <h1 class="text-3xl font-black text-zinc-900 tracking-tight">Yeni Sipariş Gönder</h1>
        <p class="text-zinc-500 mt-2 font-medium">Yeni bir talep oluşturmak için PDF dosyanızı yükleyin.</p>
    </div>

    <div class="bg-white border zinc-border rounded-2xl shadow-sm overflow-hidden p-8">
        <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10" id="orderForm">
            @csrf
            
            <div>
                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-4">Proje Şartnamesi (PDF)</label>
                <div class="relative group">
                    <div id="dropzone" class="bg-zinc-50 border-2 border-dashed border-zinc-200 rounded-xl p-16 flex flex-col items-center justify-center group-hover:border-indigo-400 group-hover:bg-indigo-50/30 transition-all cursor-pointer">
                        <div id="uploadIcon" class="transition-all duration-300">
                            <svg class="h-12 w-12 text-zinc-300 mb-4 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        
                        <div id="successIcon" class="hidden scale-0 transition-all duration-300">
                            <svg class="h-12 w-12 text-emerald-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>

                        <p id="statusText" class="text-sm font-bold text-zinc-600 group-hover:text-indigo-600 transition-colors text-center">PDF Dosyasını Sürükleyin veya Tıklayın</p>
                        <p id="fileName" class="hidden text-xs font-black text-indigo-600 mt-2 uppercase tracking-widest"></p>
                        <p id="instructions" class="text-[10px] text-zinc-400 mt-2 uppercase tracking-tighter font-bold">Sadece PDF • Maksimum 10MB</p>
                        
                        <input type="file" id="fileInput" name="pdf" accept="application/pdf" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>
                @error('pdf')
                    <p class="mt-2 text-[10px] font-bold text-red-500 uppercase tracking-widest">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-zinc-900 hover:bg-black text-white text-xs font-black uppercase tracking-widest py-5 rounded-xl transition-all shadow-md active:scale-[0.98]">
                Satıcıya Gönder
            </button>
        </form>
    </div>
</div>

<script>
    const fileInput = document.getElementById('fileInput');
    const dropzone = document.getElementById('dropzone');
    const statusText = document.getElementById('statusText');
    const fileNameDisplay = document.getElementById('fileName');
    const instructions = document.getElementById('instructions');
    const uploadIcon = document.getElementById('uploadIcon');
    const successIcon = document.getElementById('successIcon');

    fileInput.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            
            // UI Güncelleme
            dropzone.classList.remove('bg-zinc-50', 'border-zinc-200');
            dropzone.classList.add('bg-emerald-50/50', 'border-emerald-400');
            
            uploadIcon.classList.add('hidden');
            successIcon.classList.remove('hidden');
            setTimeout(() => successIcon.classList.add('scale-100'), 10);
            
            statusText.innerText = 'PDF Başarıyla Seçildi!';
            statusText.classList.remove('text-zinc-600');
            statusText.classList.add('text-emerald-600');
            
            fileNameDisplay.innerText = fileName;
            fileNameDisplay.classList.remove('hidden');
            
            instructions.innerText = 'Değiştirmek için tekrar tıklayın';
        }
    });
</script>
@endsection
