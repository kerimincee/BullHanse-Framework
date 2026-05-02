<!DOCTYPE html>
<html lang="tr" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-item-active { background-color: rgba(24, 24, 27, 0.05); color: #18181b; border-right: 3px solid #18181b; }
        .zinc-border { border-color: rgba(228, 228, 231, 0.6); }
        #mobile-nav { transition: transform 0.3s ease-in-out; }
    </style>
</head>
<body class="h-full flex flex-col lg:flex-row overflow-hidden">
    
    <!-- Mobile Header -->
    <header class="lg:hidden h-16 bg-white border-b zinc-border flex items-center justify-between px-6 sticky top-0 z-50">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-zinc-900 rounded-lg flex items-center justify-center text-white font-bold text-lg">B</div>
            <span class="text-sm font-bold text-zinc-900 tracking-tight uppercase">Studio</span>
        </div>
        <button id="mobile-menu-open" class="p-2 text-zinc-500">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </header>

    <!-- Sidebar (Desktop & Mobile Slide-over) -->
    <aside id="sidebar" class="fixed inset-0 z-50 lg:relative lg:flex lg:flex-shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="absolute inset-0 bg-zinc-900/40 lg:hidden" id="mobile-menu-close-overlay"></div>
        <div class="relative flex flex-col w-64 border-r zinc-border bg-white h-full">
            <div class="flex flex-col h-0 flex-1">
                <div class="flex items-center h-16 flex-shrink-0 px-6 border-b zinc-border justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-zinc-900 rounded-lg flex items-center justify-center text-white font-bold text-lg">B</div>
                        <span class="text-sm font-bold text-zinc-900 tracking-tight uppercase">BullHanse Studio</span>
                    </div>
                    <button id="mobile-menu-close" class="lg:hidden text-zinc-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex-1 flex flex-col overflow-y-auto pt-5 pb-4">
                    <nav class="mt-2 flex-1 px-3 space-y-1">
                        <a href="{{ route('products.index') }}" class="group flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('products.*') ? 'sidebar-item-active' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('products.*') ? 'text-zinc-900' : 'text-zinc-400 group-hover:text-zinc-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Envanter
                        </a>
                        <a href="{{ route('orders.index') }}" class="group flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('orders.*') ? 'sidebar-item-active' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('orders.*') ? 'text-zinc-900' : 'text-zinc-400 group-hover:text-zinc-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            Gelen Talepler
                        </a>
                    </nav>
                </div>
                <div class="flex-shrink-0 flex border-t zinc-border p-4">
                    <div class="flex-shrink-0 w-full group block">
                        <div class="flex items-center">
                            <div>
                                <div class="h-9 w-9 rounded-full bg-zinc-100 flex items-center justify-center text-zinc-600 font-bold border zinc-border">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-bold text-zinc-900 truncate">{{ auth()->user()->name }}</p>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-zinc-400 group-hover:text-red-500 transition-colors">Çıkış Yap</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden h-full">
        <header class="hidden lg:flex h-16 items-center justify-between px-8 bg-white border-b zinc-border">
            <div class="text-[10px] font-black text-zinc-400 tracking-widest uppercase">
                {{ request()->routeIs('products.*') ? 'Yönetim / Envanter' : 'Yönetim / Talepler' }}
            </div>
            <div class="flex items-center space-x-4">
                <button class="text-zinc-400 hover:text-zinc-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9"></path></svg>
                </button>
            </div>
        </header>

        <main class="flex-1 relative overflow-y-auto focus:outline-none py-8 bg-zinc-50/30 h-full">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const openBtn = document.getElementById('mobile-menu-open');
        const closeBtn = document.getElementById('mobile-menu-close');
        const overlay = document.getElementById('mobile-menu-close-overlay');

        function toggleMenu() {
            sidebar.classList.toggle('-translate-x-full');
        }

        openBtn.addEventListener('click', toggleMenu);
        closeBtn.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);
    </script>
</body>
</html>
