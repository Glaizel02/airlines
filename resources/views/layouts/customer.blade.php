<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>@yield('title')</title>
 <script src="https://cdn.tailwindcss.com"></script>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
 <script src="https://unpkg.com/@phosphor-icons/web"></script>
 <script>
 tailwind.config = {
 theme: {
 extend: {
 fontFamily: { sans: ['Inter', 'sans-serif'] },
 colors: {
 primary: '#e11d48',
 primaryLight: '#fff1f2',
 sidebarText: '#64748b',
 }
 }
 }
 }
 </script>
 <link rel="stylesheet" href="{{ asset('assets/css/customer-layout.css') }}?v=26">
 @stack('styles')
</head>
<body class="bg-[#f5f3ff] h-screen w-full flex overflow-hidden text-slate-800">
 <aside class="w-[260px] bg-white border-r border-slate-100 flex flex-col h-full shrink-0 relative z-20 lg:translate-x-0 transition-transform duration-300" id="sidebar">
 <div class="px-8 py-8 flex items-center gap-3">
 <img src="{{ asset('assets/images/logo.png') }}" alt="SkyNest" class="w-9 h-9 object-contain rounded-xl">
 <span class="text-xl font-bold tracking-tight">SkyNest</span>
 </div>
 <div class="flex-1 overflow-y-auto px-4 flex flex-col gap-6">
 <div>
 <p class="px-4 text-xs font-semibold text-slate-400 mb-3 uppercase tracking-wider">Main</p>
 <nav class="flex flex-col gap-1">
 <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.dashboard') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-squares-four text-xl"></i>
 Overview
 </a>
 <a href="{{ route('customer.flights') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.flights') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-magnifying-glass text-xl"></i>
 Search flights
 </a>
 <a href="{{ route('customer.bookings') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.bookings') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-calendar-blank text-xl"></i>
 My bookings
 </a>
 <a href="{{ route('customer.boarding-passes') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.boarding-passes') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-ticket text-xl"></i>
 Boarding passes
 </a>
 <a href="{{ route('customer.seat-selection') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.seat-selection') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-armchair text-xl"></i>
 Seat selection
 </a>
 </nav>
 </div>
 <div>
 <p class="px-4 text-xs font-semibold text-slate-400 mb-3 uppercase tracking-wider">Services</p>
 <nav class="flex flex-col gap-1">
 <a href="{{ route('customer.addons') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.addons') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-package text-xl"></i>
 Add-ons
 </a>
 <a href="{{ route('customer.payments') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium transition-colors {{ request()->routeIs('customer.payments') ? 'bg-primary text-white' : 'text-sidebarText hover:bg-slate-50' }}">
 <i class="ph ph-wallet text-xl"></i>
 Payment history
 </a>
 </nav>
 </div>
 </div>
 <div class="p-4 mt-auto">
 <form action="{{ route('logout') }}" method="POST">
 @csrf
 <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-2xl font-medium transition-colors">
 <i class="ph ph-sign-out text-xl"></i>
 Log out
 </button>
 </form>
 </div>
 </aside>
 <main class="flex-1 flex flex-col h-full relative overflow-hidden">
 <div class="px-4 pt-3 shrink-0 relative z-[60]">
 @php
 $navUserId = Session::get('user_id');
 $navUser = $navUserId ? \Illuminate\Support\Facades\DB::table('users')->where('id', $navUserId)->first() : null;
 $navName = $navUser ? trim(($navUser->first_name ?? '') . ' ' . ($navUser->last_name ?? '')) : 'Guest';
 @endphp
 <header class="h-20 flex items-center justify-between px-8 bg-[#1e293b] rounded-2xl">
 <div class="flex items-center gap-4">
 <button class="lg:hidden w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white" id="menuToggle">
 <i class="ph ph-list text-xl"></i>
 </button>
 @hasSection('topbar-title')
 <h2 class="text-base font-semibold text-white hidden md:block">@yield('topbar-title')</h2>
 @else
 <div class="relative w-80 hidden md:block">
 <i class="ph ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
 <input type="text" placeholder="Search" class="w-full pl-12 pr-4 py-3 bg-white/10 rounded-2xl text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/30">
 </div>
 @endif
 </div>
 <div class="flex items-center gap-5">
 <div class="relative" id="notifWrapper">
 <button class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:text-primary transition-colors relative" id="notifToggle">
 <i class="ph ph-bell text-xl"></i>
 <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-[#1e293b]" id="notifDot"></span>
 </button>
 <div class="hidden absolute top-[calc(100%+8px)] right-0 w-[300px] bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-slate-100 z-[999]" id="notifDropdown">
 <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
 <h4 class="text-xs font-semibold text-slate-800">Notifications</h4>
 <button class="text-[11px] text-primary font-medium hover:underline" id="notifClear">Clear All</button>
 </div>
 <div class="max-h-[250px] overflow-y-auto" id="notifList">
 <div class="flex flex-col items-center gap-2 py-8 text-slate-300">
 <i class="ph ph-bell-slash text-2xl"></i>
 <p class="text-[11px]">No notifications</p>
 </div>
 </div>
 </div>
 </div>
 <div class="relative" id="profileWrapper">
 <div class="flex items-center gap-3 pl-2 cursor-pointer" id="profileToggle">
 <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center overflow-hidden">
 <i class="ph-fill ph-user text-lg text-white"></i>
 </div>
 <div class="hidden md:block">
 <p class="text-sm font-semibold text-white" id="navUserName">{{ $navName }}</p>
 <p class="text-xs text-slate-400">Customer</p>
 </div>
 </div>
 <div class="hidden absolute top-[calc(100%+8px)] right-0 w-[180px] bg-white rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-slate-100 py-1.5 px-1.5 z-[999]" id="profileDropdown">
 <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] text-slate-600 hover:bg-slate-50 font-medium transition-colors">
 <i class="ph ph-user-circle text-base"></i> Profile
 </a>

 <div class="h-px bg-slate-100 my-1"></div>
 <form action="{{ route('logout') }}" method="POST">
 @csrf
 
 </form>
 </div>
 </div>
 </div>
 </header>
 </div>
 <div class="flex-1 overflow-y-auto px-8 pb-10 relative z-10 scroll-smooth">
 @yield('content')
 </div>
 </main>
 <div class="fixed inset-0 bg-black/40 z-10 hidden" id="sidebarOverlay"></div>
 <script src="{{ asset('assets/js/customer-layout.js') }}?v=26"></script>
 @stack('scripts')
</body>
</html>