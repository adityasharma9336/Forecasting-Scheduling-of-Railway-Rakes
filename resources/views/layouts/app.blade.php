<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'RailVision AI') }}</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-fixed-dim": "var(--primary-fixed-dim)",
                        "surface-bright": "var(--surface-bright)",
                        "secondary-fixed": "var(--secondary-fixed)",
                        "surface-container-highest": "var(--surface-container-highest)",
                        "on-tertiary-fixed-variant": "var(--on-tertiary-fixed-variant)",
                        "surface": "var(--surface)",
                        "on-primary-fixed-variant": "var(--on-primary-fixed-variant)",
                        "outline-variant": "var(--outline-variant)",
                        "on-tertiary": "var(--on-tertiary)",
                        "on-surface": "var(--on-surface)",
                        "inverse-surface": "var(--inverse-surface)",
                        "secondary-fixed-dim": "var(--secondary-fixed-dim)",
                        "outline": "var(--outline)",
                        "error-container": "var(--error-container)",
                        "on-primary": "var(--on-primary)",
                        "surface-tint": "var(--surface-tint)",
                        "on-error": "var(--on-error)",
                        "secondary-container": "var(--secondary-container)",
                        "tertiary-fixed-dim": "var(--tertiary-fixed-dim)",
                        "on-tertiary-container": "var(--on-tertiary-container)",
                        "on-primary-fixed": "var(--on-primary-fixed)",
                        "inverse-primary": "var(--inverse-primary)",
                        "on-secondary-container": "var(--on-secondary-container)",
                        "surface-variant": "var(--surface-variant)",
                        "surface-container": "var(--surface-container)",
                        "on-secondary": "var(--on-secondary)",
                        "tertiary": "var(--tertiary)",
                        "on-primary-container": "var(--on-primary-container)",
                        "on-secondary-fixed": "var(--on-secondary-fixed)",
                        "surface-dim": "var(--surface-dim)",
                        "error": "var(--error)",
                        "surface-container-lowest": "var(--surface-container-lowest)",
                        "surface-container-high": "var(--surface-container-high)",
                        "tertiary-fixed": "var(--tertiary-fixed)",
                        "on-surface-variant": "var(--on-surface-variant)",
                        "on-tertiary-fixed": "var(--on-tertiary-fixed)",
                        "background": "var(--background)",
                        "secondary": "var(--secondary)",
                        "primary": "var(--primary)",
                        "inverse-on-surface": "var(--inverse-on-surface)",
                        "tertiary-container": "var(--tertiary-container)",
                        "on-secondary-fixed-variant": "var(--on-secondary-fixed-variant)",
                        "on-error-container": "var(--on-error-container)",
                        "on-background": "var(--on-background)",
                        "surface-container-low": "var(--surface-container-low)",
                        "primary-fixed": "var(--primary-fixed)",
                        "primary-container": "var(--primary-container)"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "md": "16px",
                        "sm": "12px",
                        "lg": "24px",
                        "xl": "32px",
                        "base": "4px",
                        "xs": "8px",
                        "gutter": "16px",
                        "container-margin": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Sora"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Sora"],
                        "headline-lg-mobile": ["Sora"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Sora"],
                        "label-sm": ["Inter"],
                        "display-lg": ["Sora"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "body-sm": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "headline-lg-mobile": ["28px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "label-md": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-sm": ["20px", {"lineHeight": "1.4", "fontWeight": "500"}],
                        "label-sm": ["11px", {"lineHeight": "1", "fontWeight": "500"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary-fixed-dim: #005ac2;
            --surface-bright: #f9f9ff;
            --secondary-fixed: #006874;
            --surface-container-highest: #e1e2ec;
            --on-tertiary-fixed-variant: #ffb786;
            --surface: #f9f9ff;
            --on-primary-fixed-variant: #d8e2ff;
            --outline-variant: #c2c6d6;
            --on-tertiary: #ffffff;
            --on-surface: #191b23;
            --inverse-surface: #2e3038;
            --secondary-fixed-dim: #004e5c;
            --outline: #727782;
            --error-container: #ffdad6;
            --on-primary: #ffffff;
            --surface-tint: #005ac2;
            --on-error: #ffffff;
            --secondary-container: #acedff;
            --tertiary-fixed-dim: #723600;
            --on-tertiary-container: #ffccaa;
            --on-primary-fixed: #d8e2ff;
            --inverse-primary: #adc6ff;
            --on-secondary-container: #001f26;
            --surface-variant: #e1e2ec;
            --surface-container: #f0f0f7;
            --on-secondary: #ffffff;
            --tertiary: #a05000;
            --on-primary-container: #001a42;
            --on-secondary-fixed: #acedff;
            --surface-dim: #dadade;
            --error: #ba1a1a;
            --surface-container-lowest: #ffffff;
            --surface-container-high: #ebebed;
            --tertiary-fixed: #ffb786;
            --on-surface-variant: #424754;
            --on-tertiary-fixed: #ffccaa;
            --background: #f9f9ff;
            --secondary: #006874;
            --primary: #005ac2;
            --inverse-on-surface: #f0f0f7;
            --tertiary-container: #ffb786;
            --on-secondary-fixed-variant: #acedff;
            --on-error-container: #410002;
            --on-background: #191b23;
            --surface-container-low: #f3f3f9;
            --primary-fixed: #005ac2;
            --primary-container: #d8e2ff;
        }

        .dark {
            --primary-fixed-dim: #adc6ff;
            --surface-bright: #363941;
            --secondary-fixed: #acedff;
            --surface-container-highest: #32353c;
            --on-tertiary-fixed-variant: #723600;
            --surface: #10131a;
            --on-primary-fixed-variant: #004395;
            --outline-variant: #424754;
            --on-tertiary: #502400;
            --on-surface: #e1e2ec;
            --inverse-surface: #e1e2ec;
            --secondary-fixed-dim: #4cd7f6;
            --outline: #8c909f;
            --error-container: #93000a;
            --on-primary: #002e6a;
            --surface-tint: #adc6ff;
            --on-error: #690005;
            --secondary-container: #03b5d3;
            --tertiary-fixed-dim: #ffb786;
            --on-tertiary-container: #461f00;
            --on-primary-fixed: #001a42;
            --inverse-primary: #005ac2;
            --on-secondary-container: #00424e;
            --surface-variant: #32353c;
            --surface-container: #1d2027;
            --on-secondary: #003640;
            --tertiary: #ffb786;
            --on-primary-container: #00285d;
            --on-secondary-fixed: #001f26;
            --surface-dim: #10131a;
            --error: #ffb4ab;
            --surface-container-lowest: #0b0e15;
            --surface-container-high: #272a31;
            --tertiary-fixed: #ffdcc6;
            --on-surface-variant: #c2c6d6;
            --on-tertiary-fixed: #311400;
            --background: #10131a;
            --secondary: #4cd7f6;
            --primary: #adc6ff;
            --inverse-on-surface: #2e3038;
            --tertiary-container: #df7412;
            --on-secondary-fixed-variant: #004e5c;
            --on-error-container: #ffdad6;
            --on-background: #e1e2ec;
            --surface-container-low: #191b23;
            --primary-fixed: #d8e2ff;
            --primary-container: #4d8eff;
        }

        /* ── Glass Panel: light & dark aware ── */
        .glass-panel {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07);
            transition: transform 0.25s cubic-bezier(0.4,0,0.2,1),
                        box-shadow 0.25s cubic-bezier(0.4,0,0.2,1),
                        border-color 0.25s ease;
        }
        .glass-panel:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(0, 90, 194, 0.15);
            border-color: rgba(0, 90, 194, 0.25);
        }
        .dark .glass-panel {
            background: rgba(25, 27, 35, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        }
        .dark .glass-panel:hover {
            box-shadow: 0 16px 40px rgba(173, 198, 255, 0.18);
            border-color: rgba(173, 198, 255, 0.25);
        }

        /* ── Sidebar nav link hover ── */
        aside a, aside button {
            position: relative;
            overflow: hidden;
        }
        aside a::after, aside button.nav-hover-indicator::after {
            content: '';
            position: absolute;
            inset: 0;
            background: currentColor;
            opacity: 0;
            border-radius: inherit;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }
        aside a:hover::after { opacity: 0.07; }
        aside a:hover {
            transform: translateX(4px);
            transition: transform 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        /* ── Top nav link hover ── */
        header nav a {
            position: relative;
            transition: color 0.2s ease;
        }
        header nav a:not(.border-b-2):hover {
            transform: translateY(-1px);
            transition: transform 0.2s ease, color 0.2s ease;
        }
        header nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.25s cubic-bezier(0.4,0,0.2,1);
        }
        header nav a:not(.border-b-2):hover::after {
            transform: scaleX(1);
        }

        /* ── Header icon buttons hover ── */
        header button.material-symbols-outlined {
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        header button.material-symbols-outlined:hover {
            transform: scale(1.15);
            color: var(--primary) !important;
        }

        .glow-cyan { text-shadow: 0 0 10px rgba(76, 215, 246, 0.5); }
        .glow-primary { box-shadow: inset 0 0 15px rgba(173, 198, 255, 0.2); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c2c6d6; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #32353c; }
        .animate-pulse-subtle { animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }
    </style>
    
    <!-- Scripts & Styles via Vite for things that still depend on it -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface selection:bg-primary-container selection:text-on-primary-container custom-scrollbar antialiased">
    
    <!-- TopNavBar Shell -->
    <header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl border-b border-outline-variant/30 flex justify-between items-center h-16 px-gutter shadow-sm">
        <div class="flex items-center gap-8">
            <h1 class="font-headline-sm text-headline-sm font-bold text-primary tracking-tight">RailVision AI</h1>
            <div class="hidden md:flex relative group">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input class="bg-surface-container-high border-none rounded-full py-2 pl-10 pr-4 w-64 font-body-sm focus:ring-1 focus:ring-primary transition-all text-on-surface placeholder:text-on-surface-variant" placeholder="Search system assets..." type="text"/>
            </div>
        </div>
        <nav class="hidden md:flex gap-6 items-center">
            <a class="text-primary font-bold border-b-2 border-primary font-body-md text-body-md transition-colors h-16 flex items-center" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="text-on-surface-variant hover:bg-surface-container-highest font-body-md text-body-md px-2 h-16 flex items-center transition-colors" href="{{ route('tracking.index') }}">Operations</a>
            <a class="text-on-surface-variant hover:bg-surface-container-highest font-body-md text-body-md px-2 h-16 flex items-center transition-colors" href="{{ route('forecasting.index') }}">Forecasting</a>
        </nav>
        <div class="flex items-center gap-4">
            <button id="toggle-notifications" class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-highest p-2 rounded-full active:scale-95 transition-all border-0 bg-transparent cursor-pointer">notifications</button>
            <button id="toggle-contrast" class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-highest p-2 rounded-full active:scale-95 transition-all border-0 bg-transparent cursor-pointer">contrast</button>
            <button id="toggle-sensors" class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-highest p-2 rounded-full active:scale-95 transition-all border-0 bg-transparent cursor-pointer">sensors</button>
            <div class="h-8 w-8 rounded-full overflow-hidden border border-outline-variant group relative cursor-pointer" onclick="document.getElementById('userMenu').classList.toggle('hidden')">
                <img alt="Administrator profile" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=18181b&color=3b82f6&rounded=true" class="w-full h-full object-cover"/>
                <div id="userMenu" class="hidden absolute top-10 right-0 bg-surface-container border border-outline-variant rounded-lg shadow-lg w-48 py-2 z-50">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-on-surface text-sm hover:bg-surface-container-highest">Profile Settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-error text-sm hover:bg-error/10">Sign Out</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- SideNavBar Shell -->
    <aside class="fixed left-0 top-0 h-full w-[240px] z-40 bg-surface-container-low border-r border-outline-variant/20 flex flex-col pt-20 pb-4 hidden md:flex">
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="h-2 w-2 rounded-full bg-secondary animate-pulse"></div>
                <span class="font-label-md text-label-md text-secondary uppercase tracking-widest">Control Center</span>
            </div>
            <p class="font-label-sm text-label-sm text-on-surface-variant">Active Ops: 24/7</p>
        </div>
        
        <div class="flex-1 overflow-y-auto custom-scrollbar px-2 space-y-1">
            <a class="{{ request()->routeIs('dashboard') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a class="{{ request()->routeIs('forecasting.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('forecasting.index') }}">
                <span class="material-symbols-outlined">trending_up</span> Forecasting
            </a>
            <a class="{{ request()->routeIs('scheduling.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('scheduling.index') }}">
                <span class="material-symbols-outlined">calendar_today</span> Scheduling
            </a>
            <a class="{{ request()->routeIs('rakes.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('rakes.index') }}">
                <span class="material-symbols-outlined">train</span> Rakes
            </a>
            <a class="{{ request()->routeIs('stations.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('stations.index') }}">
                <span class="material-symbols-outlined">business</span> Stations
            </a>
            <a class="{{ request()->routeIs('tracking.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('tracking.index') }}">
                <span class="material-symbols-outlined">location_on</span> Live Tracking
            </a>
            <a class="{{ request()->routeIs('analytics.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('analytics.index') }}">
                <span class="material-symbols-outlined">monitoring</span> Analytics
            </a>
            <a class="{{ request()->routeIs('notifications.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('notifications.index') }}">
                <span class="material-symbols-outlined">warning</span> Alerts
            </a>
            
            @if(Auth::user() && Auth::user()->isAdmin())
            <a class="{{ request()->routeIs('admin.users.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('admin.users.index') }}">
                <span class="material-symbols-outlined">group</span> Users
            </a>
            <a class="{{ request()->routeIs('settings.*') ? 'text-secondary border-l-4 border-secondary bg-secondary/10' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} flex items-center gap-3 px-4 py-3 font-label-md text-label-md transition-all duration-200" href="{{ route('settings.index') }}">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            @endif
        </div>
        
        <div class="mt-auto px-4 py-4 border-t border-outline-variant/10">
            <a href="{{ route('scheduling.index') }}" class="block text-center w-full py-3 bg-primary text-on-primary font-label-md text-label-md rounded-lg active:scale-95 transition-transform mb-4 no-underline">
                New Schedule
            </a>
            <div class="space-y-1">
                <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded transition-colors font-label-sm text-label-sm no-underline" href="#">
                    <span class="material-symbols-outlined text-[20px]">help</span> Help
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2 text-error hover:bg-error/10 rounded transition-colors font-label-sm text-label-sm border-0 bg-transparent">
                        <span class="material-symbols-outlined text-[20px]">logout</span> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Canvas -->
    <main class="md:ml-[240px] pt-16 min-h-screen px-container-margin py-lg bg-background">
        @if(session('error'))
            <div class="mb-4 bg-error-container text-on-error p-4 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined">warning</span> {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="mb-4 bg-tertiary-container/30 border border-tertiary text-tertiary p-4 rounded-lg flex items-center gap-3">
                <span class="material-symbols-outlined">check_circle</span> {{ session('success') }}
            </div>
        @endif
        
        {{ $slot }}
        
    </main>
    
    <!-- FAB for mobile -->
    <a href="{{ route('scheduling.index') }}" class="fixed bottom-6 right-6 md:hidden w-14 h-14 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center z-50 active:scale-95 transition-transform no-underline">
        <span class="material-symbols-outlined">add</span>
    </a>

    <script>
        // Simple Interaction logic
        document.querySelectorAll('.glass-panel').forEach(panel => {
            panel.addEventListener('mouseenter', () => {
                panel.style.borderColor = 'rgba(173, 198, 255, 0.3)';
            });
            panel.addEventListener('mouseleave', () => {
                panel.style.borderColor = 'rgba(255, 255, 255, 0.08)';
            });
        });

        // Toggle user menu anywhere click
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('userMenu');
            if (menu && !menu.parentElement.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Top Nav Interactivity Map
        const tContrast = document.getElementById('toggle-contrast');
        if(tContrast) {
            tContrast.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                
                // Emit custom event for other components (like maps) to listen to
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: isDark ? 'dark' : 'light' } }));
                
                tContrast.style.transform = "rotate(180deg)";
                setTimeout(() => tContrast.style.transform = "rotate(0deg)", 300);
            });
        }
        
        const tSensors = document.getElementById('toggle-sensors');
        if(tSensors) {
            tSensors.addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(err => {
                        console.log(`Error attempting to enable fullscreen: ${err.message} (${err.name})`);
                    });
                } else {
                    document.exitFullscreen();
                }
            });
        }

        const tNotifs = document.getElementById('toggle-notifications');
        if(tNotifs) {
            tNotifs.addEventListener('click', () => {
                if(typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'System Notifications',
                        html: '<ul style="text-align:left; padding-left:20px; font-size:14px;"><li style="color:var(--dash-error);margin-bottom:8px;">[CRITICAL] Track Conflict Platform 2</li><li style="margin-bottom:8px;">[INFO] Freight G-92 departed early</li><li>[SUCCESS] Auto-maintenance scheduled</li></ul>',
                        position: 'top-end',
                        showConfirmButton: false,
                        showCloseButton: true,
                        background: 'rgba(15, 23, 42, 0.95)',
                        color: 'white',
                        backdrop: false,
                        customClass: { popup: 'border border-outline-variant/30 rounded-xl shadow-2xl backdrop-blur-xl' }
                    });
                } else {
                    alert("System Notifications:\n- [CRITICAL] Track Conflict Platform 2\n- [INFO] Freight G-92 departed early\n- [SUCCESS] Auto-maintenance scheduled");
                }
            });
        }
    </script>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
