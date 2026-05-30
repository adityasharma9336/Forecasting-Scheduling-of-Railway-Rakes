<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RailPulse AI' }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg-color: #f3f4f6;
            --card-bg: rgba(255, 255, 255, 0.85);
            --text-main: #111827;
            --text-muted: #6b7280;
            --accent: #2563eb;
            --accent-glow: rgba(37, 99, 235, 0.4);
            --bento-radius: 32px;
        }
        
        body.bento-landing {
            margin: 0; padding: 0;
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }
        .bento-landing h1, .bento-landing h2, .bento-landing h3, .bento-landing h4, .outfit { font-family: 'Outfit', sans-serif; }
        
        .mesh-bg {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -2; background-color: #f8fafc; overflow: hidden;
        }
        .mesh-blob {
            position: absolute; border-radius: 50%; filter: blur(120px); opacity: 0.6;
            animation: move-blobs 25s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }
        .blob-1 { width: 800px; height: 800px; background: #c7d2fe; top: -200px; left: -200px; }
        .blob-2 { width: 600px; height: 600px; background: #ddd6fe; bottom: -100px; right: -100px; animation-delay: -5s; }
        .blob-3 { width: 700px; height: 700px; background: #bfdbfe; top: 40%; left: 30%; animation-delay: -10s; }
        
        @keyframes move-blobs { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(100px, -150px) scale(1.2); } }

        .bento-container {
            max-width: 1400px; margin: 2rem auto 0 auto; padding: 2rem;
            display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 240px; gap: 1.5rem;
        }

        .bento-cell {
            background: var(--card-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6); border-radius: var(--bento-radius);
            padding: 2.5rem; box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05);
            display: flex; flex-direction: column;
            animation: bento-pop 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0; transform: translateY(40px) scale(0.95);
        }
        @keyframes bento-pop { to { opacity: 1; transform: translateY(0) scale(1); } }

        .top-nav {
            padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center;
            max-width: 1400px; margin: 0 auto; position: relative; z-index: 10;
        }
        .brand { font-size: 1.5rem; font-weight: 900; letter-spacing: -1px; text-decoration: none; color: #111827; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text-muted); font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #111827; }
        .cta-btn {
            background: #111827; color: #fff; text-decoration: none; padding: 1rem 2rem;
            border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; transition: 0.3s;
        }
        .cta-btn:hover { background: var(--accent); color: #fff; }
        .hero-title {
            font-size: clamp(2.5rem, 4vw, 3.5rem); font-weight: 900; line-height: 1.1;
            letter-spacing: -0.04em; margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #111827 0%, #4b5563 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .content-body p, .content-body li { font-size: 1.1rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 1rem; }
        .content-body h2 { font-family: 'Outfit'; font-size: 1.8rem; font-weight: 700; color: #111827; margin-top: 2.5rem; margin-bottom: 1rem; }
    </style>
</head>
<body class="bento-landing">
    <div class="mesh-bg">
        <div class="mesh-blob blob-1"></div><div class="mesh-blob blob-2"></div><div class="mesh-blob blob-3"></div>
    </div>
    
    <nav class="top-nav">
        <a href="/" class="brand outfit">RAIL<span style="color:var(--accent)">PULSE</span></a>
        <div class="nav-links d-none d-md-flex">
            <a href="{{ route('about') }}">Platform</a>
            <a href="/#features">Solutions</a>
            @auth
                <a href="{{ route('dashboard') }}" class="cta-btn" style="padding: 0.6rem 1.5rem;">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Sign In</a>
                <a href="{{ route('register') }}" class="cta-btn" style="padding: 0.6rem 1.5rem;">Get Started</a>
            @endauth
        </div>
    </nav>

    <main class="bento-container" style="display:block; max-width: 1000px; margin-top:4rem; margin-bottom: 4rem;">
        <div class="bento-cell content-body" style="opacity: 1; transform: none; animation: none; padding: 4rem;">
            {{ $slot }}
        </div>
    </main>

    <div style="text-align: center; padding: 3rem; color: var(--text-muted); font-size: 0.9rem;">
        <div style="margin-bottom: 1.5rem; display: flex; justify-content: center; gap: 2rem;">
            <a href="{{ route('about') }}" style="color: var(--text-muted); text-decoration: none; font-weight:500;">Platform</a>
            <a href="{{ route('privacy') }}" style="color: var(--text-muted); text-decoration: none; font-weight:500;">Privacy</a>
            <a href="{{ route('terms') }}" style="color: var(--text-muted); text-decoration: none; font-weight:500;">Terms & Conditions</a>
            <a href="{{ route('support') }}" style="color: var(--text-muted); text-decoration: none; font-weight:500;">Support</a>
        </div>
        &copy; 2026 RailPulse AI. Built for the modern railway.
    </div>
</body>
</html>
