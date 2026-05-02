@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight italic">Yeni Ürün Ekle</h1>
        <p class="text-sm text-zinc-500 mt-1 italic">BullHanse pazar yerinde yeni bir ilan oluşturun.</p>
    </div>

    <div class="bg-white border zinc-border rounded-xl shadow-sm p-8">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Ürün Adı</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-zinc-50 border zinc-border rounded-lg focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-medium outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Açıklama</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 bg-zinc-50 border zinc-border rounded-lg focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-medium outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Fiyat (₺)</label>
                    <input type="number" name="price" step="0.01" required class="w-full px-4 py-3 bg-zinc-50 border zinc-border rounded-lg focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-medium outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Stok Adedi</label>
                    <input type="number" name="stock" required class="w-full px-4 py-3 bg-zinc-50 border zinc-border rounded-lg focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-medium outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-400 uppercase tracking-widest mb-2">Ürün Fotoğrafı</label>
                <div id="dropzone" class="mt-1 flex justify-center px-6 pt-10 pb-10 border-2 border-zinc-200 border-dashed rounded-xl hover:border-zinc-900 transition-all cursor-pointer relative overflow-hidden bg-zinc-50/50">
                    <div id="uploadUI" class="space-y-2 text-center transition-all duration-300">
                        <svg class="mx-auto h-12 w-12 text-zinc-300 group-hover:text-zinc-900" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        <div class="flex text-sm text-zinc-600 justify-center">
                            <span class="font-bold text-zinc-900 hover:text-black italic">Bir fotoğraf yükleyin</span>
                        </div>
                        <p class="text-[10px] text-zinc-400 uppercase tracking-widest font-black italic">PNG, JPG Maks 2MB</p>
                    </div>

                    <!-- Image Preview -->
                    <div id="imagePreview" class="hidden absolute inset-0 w-full h-full">
                        <img id="previewImg" src="#" alt="Preview" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                            <span class="text-white text-[10px] font-black uppercase tracking-widest bg-zinc-900/50 px-3 py-1.5 rounded-lg backdrop-blur-sm">Değiştirmek için tıklayın</span>
                        </div>
                    </div>

                    <input type="file" id="photoInput" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-zinc-900 hover:bg-black text-white font-black uppercase tracking-widest py-5 rounded-xl shadow-md transition-all active:scale-[0.98]">
                    İlanı Oluştur
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const photoInput = document.getElementById('photoInput');
    const uploadUI = document.getElementById('uploadUI');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const dropzone = document.getElementById('dropzone');

    photoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                uploadUI.classList.add('hidden');
                imagePreview.classList.remove('hidden');
                dropzone.classList.remove('border-dashed');
                dropzone.classList.add('border-zinc-900');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
