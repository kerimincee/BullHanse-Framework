<!DOCTYPE html>
<html lang="tr" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stüdyo Girişi | BullHanse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-full flex items-center justify-center p-6 bg-zinc-900">
    <div class="max-w-md w-full">
        <div class="text-center mb-10">
            <div class="h-16 w-16 bg-white rounded-2xl flex items-center justify-center text-zinc-900 font-black text-3xl mx-auto mb-6 shadow-2xl transform rotate-3">B</div>
            <h1 class="text-3xl font-black text-white tracking-tight italic">BullHanse Studio</h1>
            <p class="text-zinc-400 mt-2 font-medium">Satıcı Paneline Hoş Geldiniz</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-10">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Kurumsal E-posta</label>
                    <input type="email" name="email" value="seller@example.com" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-bold outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">Şifre</label>
                    <input type="password" name="password" value="password" required class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl focus:ring-2 focus:ring-zinc-900 focus:bg-white transition-all text-sm font-bold outline-none">
                </div>
                
                @if($errors->any())
                    <div class="text-red-500 text-[10px] font-bold uppercase tracking-widest text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="w-full bg-zinc-900 hover:bg-black text-white text-xs font-black uppercase tracking-widest py-4 rounded-xl transition-all shadow-md active:scale-[0.98]">
                    Sisteme Giriş Yap
                </button>
            </form>
        </div>
        <p class="text-center text-[10px] font-bold text-zinc-500 uppercase tracking-widest mt-8 italic">&copy; {{ date('Y') }} BullHanse Studio Ltd.</p>
    </div>
</body>
</html>
