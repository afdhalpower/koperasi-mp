<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} - Koperasi Merah Putih</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8f6f1] text-[#241f1c] antialiased">
    @php
        $navItems = [
            ['route' => 'admin.members.index', 'label' => 'Anggota', 'code' => 'AG', 'group' => 'Operasional'],
            ['route' => 'admin.savings.index', 'label' => 'Simpanan', 'code' => 'SP', 'group' => 'Operasional'],
            ['route' => 'admin.loans.index', 'label' => 'Pinjaman', 'code' => 'PJ', 'group' => 'Operasional'],
            ['route' => 'admin.products.index', 'label' => 'Produk UMKM', 'code' => 'UM', 'group' => 'Operasional'],
            ['route' => 'admin.product-categories.index', 'label' => 'Kategori Produk', 'code' => 'KP', 'group' => 'Operasional'],
            ['route' => 'admin.transactions.index', 'label' => 'Transaksi', 'code' => 'TR', 'group' => 'Operasional'],
            ['route' => 'admin.reports.members', 'label' => 'Laporan', 'code' => 'LP', 'group' => 'Manajemen'],
            ['route' => 'admin.meetings.index', 'label' => 'Rapat', 'code' => 'RP', 'group' => 'Manajemen'],
            ['route' => 'admin.settings.index', 'label' => 'Pengaturan', 'code' => 'PG', 'group' => 'Manajemen'],
        ];

        $moduleGroups = [];
        foreach ($navItems as $item) {
            $moduleGroups[$item['group']][] = $item;
        }
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[18rem_1fr]">
        <aside class="border-b border-black/10 bg-[#241f1c] text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:border-b-0 lg:border-r">
            <div class="flex h-20 shrink-0 items-center justify-between px-5 lg:px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-lg bg-[#b7192b] text-lg font-extrabold">MP</span>
                    <span>
                        <span class="block text-sm font-extrabold uppercase leading-tight">Admin</span>
                        <span class="block text-sm font-extrabold uppercase leading-tight text-[#ffccd2]">Koperasi</span>
                    </span>
                </a>
            </div>

            <nav class="flex gap-2 overflow-x-auto px-5 pb-5 lg:flex-1 lg:flex-col lg:gap-6 lg:overflow-y-auto lg:px-4 lg:pb-6">
                <div class="lg:space-y-1">
                    <p class="mb-2 hidden px-3 text-[11px] font-extrabold uppercase text-white/35 lg:block">Utama</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex min-w-fit items-center gap-3 rounded-lg px-3 py-3 text-sm font-bold transition lg:w-full {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#241f1c] shadow-sm' : 'text-white/72 hover:bg-white/10 hover:text-white' }}">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-[#b7192b] text-white' : 'bg-white/10 text-white/70' }}">DB</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                @foreach ($moduleGroups as $group => $modules)
                    <div class="lg:space-y-1">
                        <p class="mb-2 hidden px-3 text-[11px] font-extrabold uppercase text-white/35 lg:block">{{ $group }}</p>
                        @foreach ($modules as $item)
                            @php($active = request()->routeIs($item['route']) || str_starts_with(request()->route()->getName() ?? '', implode('.', array_slice(explode('.', $item['route']), 0, -1)).'.'))
                            <a href="{{ route($item['route']) }}" class="flex min-w-fit items-center gap-3 rounded-lg px-3 py-3 text-sm font-bold transition lg:w-full {{ $active ? 'bg-white text-[#241f1c] shadow-sm' : 'text-white/72 hover:bg-white/10 hover:text-white' }}">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md text-xs font-extrabold {{ $active ? 'bg-[#b7192b] text-white' : 'bg-white/10 text-white/70' }}">{{ $item['code'] }}</span>
                                <span class="whitespace-nowrap">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="hidden border-t border-white/10 p-4 lg:block">
                <div class="rounded-lg bg-white/[0.08] p-4">
                    <p class="text-xs font-extrabold uppercase text-white/35">Admin aktif</p>
                    <p class="mt-1 truncate text-sm font-extrabold">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </aside>

        <div>
            <header class="sticky top-0 z-40 border-b border-black/10 bg-[#f8f6f1]/90 backdrop-blur-xl">
                <div class="flex h-20 items-center justify-between px-5 sm:px-8">
                    <div>
                        <p class="text-xs font-extrabold uppercase text-[#b7192b]">Panel admin</p>
                        <h1 class="text-xl font-extrabold">{{ $title ?? 'Dashboard' }}</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-sm font-bold text-[#655c55] sm:block">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="rounded-lg border border-black/15 bg-white px-4 py-2 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-5 py-8 sm:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

    <script>
        window.showToast = function(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            // Create toast element
            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto transform translate-y-4 opacity-0 transition-all duration-300 ease-out flex items-center gap-3 rounded-xl border p-4 shadow-xl max-w-sm w-full bg-white backdrop-blur-md';
            
            // Default styling is emerald (success)
            let borderClass = 'border-emerald-200 bg-emerald-50/95';
            let textClass = 'text-emerald-900';
            let iconClass = 'bg-emerald-500 text-white';
            let iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';

            if (type === 'error') {
                borderClass = 'border-rose-200 bg-rose-50/95';
                textClass = 'text-rose-900';
                iconClass = 'bg-rose-500 text-white';
                iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            } else if (type === 'warning') {
                borderClass = 'border-amber-200 bg-amber-50/95';
                textClass = 'text-amber-900';
                iconClass = 'bg-amber-500 text-white';
                iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            } else if (type === 'info') {
                borderClass = 'border-sky-200 bg-sky-50/95';
                textClass = 'text-sky-900';
                iconClass = 'bg-sky-500 text-white';
                iconSvg = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            }

            toast.className += ` ${borderClass} ${textClass}`;

            toast.innerHTML = `
                <div class="flex-shrink-0 grid h-8 w-8 place-items-center rounded-lg ${iconClass}">
                    ${iconSvg}
                </div>
                <div class="flex-1 text-xs font-extrabold leading-snug">${message}</div>
                <button class="text-gray-400 hover:text-gray-600 transition ml-2 focus:outline-none" onclick="this.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            `;

            container.appendChild(toast);

            // Trigger visual entry transition
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
                toast.classList.add('translate-y-0', 'opacity-100');
            });

            // Auto dismiss after 5s
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('-translate-y-4', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        };

        // Render Laravel flash session messages if they exist
        @if(session('success'))
            window.showToast("{{ session('success') }}", 'success');
        @endif

        @if(session('error'))
            window.showToast("{{ session('error') }}", 'error');
        @endif

        @if(session('warning'))
            window.showToast("{{ session('warning') }}", 'warning');
        @endif

        @if(session('info'))
            window.showToast("{{ session('info') }}", 'info');
        @endif

        @if(session('status'))
            window.showToast("{{ session('status') }}", 'success');
        @endif
    </script>
</body>
</html>
