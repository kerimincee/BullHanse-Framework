<!DOCTYPE html>
<html lang="tr" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BullHanse | {{ $title ?? 'Mağaza' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .zinc-border { border-color: rgba(228, 228, 231, 0.6); }
        .tab-active { color: #18181b; border-bottom: 2px solid #18181b; }
        #mobile-menu { transition: all 0.3s ease-in-out; max-height: 0; overflow: hidden; opacity: 0; }
        #mobile-menu.open { max-height: 300px; opacity: 1; padding: 1.5rem 0; }
    </style>
</head>
<body class="h-full">
    <nav class="bg-white border-b zinc-border sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-8">
                    <div class="flex items-center space-x-2">
                        <div class="w-7 h-7 bg-zinc-900 rounded flex items-center justify-center text-white font-black text-xs shadow-sm">B</div>
                        <span class="text-sm font-black text-zinc-900 tracking-tight uppercase">BullHanse</span>
                    </div>
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex space-x-6 h-16">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-1 pt-1 text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('products.*') ? 'tab-active' : 'text-zinc-400 hover:text-zinc-600' }}">
                            Pazar Yeri
                        </a>
                        <a href="{{ route('orders.index') }}" class="inline-flex items-center px-1 pt-1 text-xs font-bold uppercase tracking-widest transition-all {{ request()->routeIs('orders.*') ? 'tab-active' : 'text-zinc-400 hover:text-zinc-600' }}">
                            Sipariş Geçmişi
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-5">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-bold text-zinc-900 leading-tight">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-medium text-zinc-400 uppercase tracking-tighter">Premium Hesap</div>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button id="menu-toggle" class="md:hidden p-2 text-zinc-500 hover:bg-zinc-100 rounded-lg transition-all focus:outline-none">
                        <svg id="menu-icon" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="close-icon" class="h-6 w-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <form action="{{ route('logout') }}" method="POST" class="hidden md:block">
                        @csrf
                        <button type="submit" class="p-2 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Çıkış Yap">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Menu Container -->
            <div id="mobile-menu" class="md:hidden border-t zinc-border">
                <div class="flex flex-col space-y-4">
                    <a href="{{ route('products.index') }}" class="text-xs font-black uppercase tracking-widest {{ request()->routeIs('products.*') ? 'text-zinc-900' : 'text-zinc-400' }}">Pazar Yeri</a>
                    <a href="{{ route('orders.index') }}" class="text-xs font-black uppercase tracking-widest {{ request()->routeIs('orders.*') ? 'text-zinc-900' : 'text-zinc-400' }}">Sipariş Geçmişi</a>
                    <div class="pt-4 border-t zinc-border flex justify-between items-center">
                        <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-red-500">Çıkış Yap</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-12">
        <div class="max-w-6xl mx-auto px-6">
            @yield('content')
        </div>
    </main>

    <footer class="py-12 border-t zinc-border mt-auto">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
            <div>&copy; {{ date('Y') }} BullHanse Sistemleri</div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-zinc-600">Gizlilik</a>
                <a href="#" class="hover:text-zinc-600">Şartlar</a>
            </div>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>
</body>
</html>
