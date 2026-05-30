<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'RailPulse AI') }} - Enterprise Logistics</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* CSS reset and foundations */
        :root {
            --bg-color: #f3f4f6; /* Very light gray */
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

        .bento-landing h1, .bento-landing h2, .bento-landing h3, .bento-landing h4, .outfit { 
            font-family: 'Outfit', sans-serif; 
        }
        
        /* Animated Mesh Background */
        .mesh-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -2;
            background-color: #f8fafc;
            overflow: hidden;
        }
        .mesh-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.6;
            animation: move-blobs 25s infinite alternate cubic-bezier(0.4, 0, 0.2, 1);
        }
        .blob-1 { width: 800px; height: 800px; background: #c7d2fe; top: -200px; left: -200px; }
        .blob-2 { width: 600px; height: 600px; background: #ddd6fe; bottom: -100px; right: -100px; animation-delay: -5s; }
        .blob-3 { width: 700px; height: 700px; background: #bfdbfe; top: 40%; left: 30%; animation-delay: -10s; }
        
        @keyframes move-blobs {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(100px, -150px) scale(1.2); }
        }

        /* Container & Grid */
        .bento-container {
            max-width: 1400px;
            margin: 2rem auto 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 240px;
            gap: 1.5rem;
        }

        @media (max-width: 1024px) {
            .bento-container { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .bento-container { grid-template-columns: 1fr; grid-auto-rows: min-content; margin-top: 5rem; }
            .bento-cell { grid-column: auto !important; grid-row: auto !important; min-height: 250px; }
        }

        /* Bento Cells */
        .bento-cell {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: var(--bento-radius);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            animation: bento-pop 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(40px) scale(0.95);
        }
        
        .bento-cell:hover {
            transform: translateY(-8px) scale(1.01) !important;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
            border-color: rgba(255,255,255,0.9);
        }

        .bento-content-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: var(--bento-radius);
            padding: 2.5rem;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .bento-content-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
            border-color: rgba(255,255,255,0.9);
        }

        /* Additional Section Styles */
        .timeline-step { display: flex; gap: 2rem; align-items: flex-start; margin-bottom: 3rem; position: relative; }
        .timeline-number {
            flex-shrink: 0; width: 60px; height: 60px; background: #111827; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; font-weight: 800; font-family: 'Outfit'; z-index: 2;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .pricing-card {
            background: var(--card-bg); border: 1px solid rgba(255,255,255,0.6); padding: 3rem 2rem;
            border-radius: var(--bento-radius); text-align: center; transition: 0.3s;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05); display: flex; flex-direction: column;
        }
        .pricing-card.premium {
            background: #111827; color: white; transform: scale(1.05); border-color: rgba(255,255,255,0.1);
        }
        .pricing-card:hover { transform: translateY(-10px); }
        .pricing-card.premium:hover { transform: scale(1.05) translateY(-10px); }
        .faq-item {
            background: var(--card-bg); border: 1px solid rgba(255,255,255,0.6); border-radius: 20px; 
            padding: 2rem; margin-bottom: 1rem; text-align: left;
        }

        @keyframes bento-pop {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Span Helpers */
        .col-span-2 { grid-column: span 2; }
        .col-span-3 { grid-column: span 3; }
        .col-span-4 { grid-column: span 4; }
        .row-span-2 { grid-row: span 2; }

        /* Typography inside Bento */
        .hero-title {
            font-size: clamp(3rem, 4.5vw, 4.5rem);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #111827 0%, #4b5563 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cta-btn {
            background: #111827;
            color: #fff;
            text-decoration: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(17, 24, 39, 0.2);
            width: fit-content;
        }
        .cta-btn:hover {
            transform: translateY(-2px);
            background: var(--accent);
            box-shadow: 0 15px 30px var(--accent-glow);
            color: #fff;
        }

        .cta-btn-outline {
            background: transparent;
            color: #111827;
            border: 2px solid rgba(17, 24, 39, 0.1);
            text-decoration: none;
            padding: 0.9rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
            gap: 0.5rem;
        }
        .cta-btn-outline:hover {
            border-color: #111827;
            background: rgba(17,24,39,0.02);
            color: #111827;
        }

        /* Specific Cell Content */
        .stat-huge {
            font-size: clamp(3.5rem, 5vw, 5rem);
            font-weight: 900;
            letter-spacing: -0.05em;
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }

        .train-image {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover;
            z-index: -1;
            transition: transform 0.6s ease;
        }
        .bento-cell:hover .train-image { transform: scale(1.05); }
        .train-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            z-index: 0;
        }

        /* Mini animations */
        .radar-box {
            position: relative;
            width: 120px; height: 120px;
            background: rgba(37, 99, 235, 0.1);
            border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            margin: auto;
        }
        .radar-box::before {
            content: '';
            position: absolute;
            width: 100%; height: 100%;
            border-radius: 50%;
            border: 2px solid var(--accent);
            animation: radar-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        .radar-box::after {
            content: '';
            position: absolute;
            width: 50%; height: 50%;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 20px var(--accent);
        }
        @keyframes radar-ping {
            75%, 100% { transform: scale(2); opacity: 0; }
        }

        .marquee {
            white-space: nowrap;
            overflow: hidden;
            display: flex; align-items: center;
            height: 100%;
        }
        .marquee-inner {
            display: flex; gap: 2rem;
            animation: marquee 20s linear infinite;
        }
        .marquee-inner h2 {
            font-size: 4rem; font-weight: 800; color: rgba(17,24,39,0.05); margin: 0;
            font-family: 'Outfit';
        }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Navigation */
        .top-nav {
            padding: 1.5rem 3rem;
            display: flex; justify-content: space-between; align-items: center;
            max-width: 1400px; margin: 0 auto;
            position: relative;
            z-index: 10;
        }
        .brand { font-size: 1.5rem; font-weight: 900; letter-spacing: -1px; text-decoration: none; color: #111827; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text-muted); font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #111827; }
    </style>
</head>
<body class="bento-landing">

    <!-- Mesh Background -->
    <div class="mesh-bg">
        <div class="mesh-blob blob-1"></div>
        <div class="mesh-blob blob-2"></div>
        <div class="mesh-blob blob-3"></div>
    </div>

    <!-- Nav -->
    <nav class="top-nav">
        <a href="/" class="brand outfit">RAIL<span style="color:var(--accent)">PULSE</span></a>
        <div class="nav-links d-none d-md-flex">
            <a href="#about">Platform</a>
            <a href="#features">Solutions</a>
            @auth
                <a href="{{ route('dashboard') }}" class="cta-btn" style="padding: 0.6rem 1.5rem;">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Sign In</a>
                <a href="{{ route('register') }}" class="cta-btn" style="padding: 0.6rem 1.5rem;">Get Started</a>
            @endauth
        </div>
    </nav>

    <!-- Bento Grid -->
    <main class="bento-container">
        
        <!-- Cell 1: Main Hero (Large) -->
        <div class="bento-cell col-span-2 row-span-2" style="animation-delay: 0.1s; justify-content: center;">
            <div style="background: rgba(37,99,235,0.1); color: var(--accent); padding: 0.4rem 1rem; border-radius: 2rem; width: fit-content; font-weight: 700; font-size: 0.75rem; margin-bottom: 2rem; letter-spacing: 1px;">
                <i class="bi bi-stars"></i> RAILWAY INTELLIGENCE V3.0
            </div>
            <h1 class="hero-title">Orchestrate<br>every rake, instantly.</h1>
            <p style="color: var(--text-muted); font-size: 1.25rem; max-width: 85%; line-height: 1.6; margin-bottom: 2.5rem;">
                The world's most advanced AI scheduling platform for heavy haul logistics. Eliminate delays before they happen.
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="{{ route('register') }}" class="cta-btn">Start Orchestrating <i class="bi bi-arrow-right"></i></a>
                <a href="#" class="cta-btn-outline"><i class="bi bi-play-circle"></i> View Simulation</a>
            </div>
        </div>

        <!-- Cell 2: Stunning Train Image -->
        <div class="bento-cell row-span-2" style="padding: 0; animation-delay: 0.2s;">
            <div class="train-overlay"></div>
            <img class="train-image" src="https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=1200&auto=format&fit=crop" alt="Train">
            <div style="position: absolute; bottom: 2.5rem; left: 2.5rem; z-index: 10; color: white;">
                <div style="font-size: 3rem; font-weight: 800; font-family: 'Outfit'; line-height: 1;">24/7</div>
                <div style="opacity: 0.9; font-weight: 500; letter-spacing: 1px;">Live Asset Tracking</div>
            </div>
        </div>

        <!-- Cell 3: Radar Animation -->
        <div class="bento-cell" style="animation-delay: 0.3s; justify-content: center; text-align: center;">
            <div class="radar-box mb-3"></div>
            <h3 class="outfit" style="font-weight: 800; font-size: 1.5rem; margin-top:1.5rem; margin-bottom: 0.5rem; color: #111827;">Neural Network</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0;">Scanning network for conflicts</p>
        </div>

        <!-- Cell 4: Uptime Stat -->
        <div class="bento-cell" style="animation-delay: 0.4s; justify-content: space-between;">
            <div style="color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">System Reliability</div>
            <div class="stat-huge outfit" style="color: var(--accent);">99.9<span style="font-size: 2.5rem;">%</span></div>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">SLA Guaranteed Uptime</p>
        </div>

        <!-- Cell 5: Marquee (Wide) -->
        <div class="bento-cell col-span-3" style="animation-delay: 0.5s; padding: 0;">
            <div class="marquee">
                <div class="marquee-inner">
                    <h2>FORECASTING • ALLOCATION • ROUTING • PREDICTIVE MAINTENANCE • SCHEDULING • FORECASTING • ALLOCATION • ROUTING •</h2>
                    <h2>FORECASTING • ALLOCATION • ROUTING • PREDICTIVE MAINTENANCE • SCHEDULING • FORECASTING • ALLOCATION • ROUTING •</h2>
                </div>
            </div>
        </div>

        <!-- Cell 6: Delay Reduction Stat -->
        <div class="bento-cell" style="animation-delay: 0.6s; background: var(--accent); color: white; justify-content: space-between;">
            <div style="opacity: 0.8; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Average Efficiency</div>
            <div class="stat-huge outfit" style="background: none; -webkit-text-fill-color: white; color: white !important;">-40<span style="font-size: 2.5rem;">%</span></div>
            <p style="opacity: 0.9; font-size: 0.95rem; margin: 0;">Reduction in transit delays</p>
        </div>
        
    </main>

    <!-- Added Scrollable Sections -->
    <section id="features" style="max-width: 1400px; margin: 5rem auto; padding: 0 2rem;">
        <div style="text-align: center; margin-bottom: 4rem;">
            <div style="background: rgba(37,99,235,0.1); color: var(--accent); padding: 0.4rem 1rem; border-radius: 2rem; width: fit-content; font-weight: 700; font-size: 0.75rem; margin: 0 auto 1.5rem auto; letter-spacing: 1px;">
                <i class="bi bi-box"></i> CORE MODULES
            </div>
            <h2 class="hero-title" style="font-size: clamp(2.5rem, 3vw, 3rem);">Powerful capabilities out of the box.</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="bento-content-card">
                <div style="width: 60px; height: 60px; background: rgba(37,99,235,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <i class="bi bi-diagram-3-fill fs-2" style="color: var(--accent);"></i>
                </div>
                <h3 class="outfit" style="font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: 1rem;">Dynamic Allocation</h3>
                <p style="color: var(--text-muted); line-height: 1.6; font-size: 1.05rem;">Automatically match available rakes to cargo demand in real-time, minimizing idle yard times and supercharging rolling stock utilization across all transit zones.</p>
            </div>
            <div class="bento-content-card">
                <div style="width: 60px; height: 60px; background: rgba(16,185,129,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <i class="bi bi-gpu-card fs-2 text-success"></i>
                </div>
                <h3 class="outfit" style="font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: 1rem;">Neural Forecasting</h3>
                <p style="color: var(--text-muted); line-height: 1.6; font-size: 1.05rem;">Powered by temporal-graphic neural networks that digest 10+ years of operational weather and maintenance data to predict bottlenecks days before they happen.</p>
            </div>
            <div class="bento-content-card">
                <div style="width: 60px; height: 60px; background: rgba(245,158,11,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <i class="bi bi-tools fs-2 text-warning"></i>
                </div>
                <h3 class="outfit" style="font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: 1rem;">Predictive Maintenance</h3>
                <p style="color: var(--text-muted); line-height: 1.6; font-size: 1.05rem;">Track structural strain on wagons and locomotives. Automatically generate maintenance routing slips before catastrophic mechanical failures halt tracking.</p>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section id="workflow" style="max-width: 1200px; margin: 8rem auto; padding: 0 2rem; display: flex; flex-wrap: wrap; gap: 4rem; justify-content: space-between; align-items: center;">
        <div style="flex: 1; min-width: 300px;">
            <div style="margin-bottom: 3rem;">
                <div style="background: rgba(16,185,129,0.1); color: #10b981; padding: 0.4rem 1rem; border-radius: 2rem; width: fit-content; font-weight: 700; font-size: 0.75rem; margin-bottom: 1.5rem; letter-spacing: 1px;">
                    <i class="bi bi-clock-history"></i> IMPLEMENTATION
                </div>
                <h2 class="hero-title" style="font-size: clamp(2rem, 3vw, 2.5rem);">Go live in weeks, not months.</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.7;">Our API-first architecture plugs directly into existing signaling protocols and ERPs.</p>
            </div>
            
            <div class="timeline-step">
                <div class="timeline-number">1</div>
                <div>
                    <h4 class="outfit" style="font-weight: 800; font-size: 1.4rem; color: #111827;">Connect Data Hub</h4>
                    <p style="color: var(--text-muted); font-size: 1.05rem;">Sync your rake inventory and transit manifest logs via secure webhook integrations.</p>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-number">2</div>
                <div>
                    <h4 class="outfit" style="font-weight: 800; font-size: 1.4rem; color: #111827;">Train Neural Model</h4>
                    <p style="color: var(--text-muted); font-size: 1.05rem;">RailPulse AI simulates millions of scheduling permutations to optimize your unique routes.</p>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-number">3</div>
                <div>
                    <h4 class="outfit" style="font-weight: 800; font-size: 1.4rem; color: #111827;">Autonomous Dispatch</h4>
                    <p style="color: var(--text-muted); font-size: 1.05rem;">System handles live allocation. Dispatchers just monitor and approve critical overrides.</p>
                </div>
            </div>
        </div>
        <div style="flex: 1; min-width: 300px; position: relative;">
            <div style="width: 100%; padding-bottom: 100%; border-radius: 50%; background: radial-gradient(circle, rgba(37,99,235,0.1) 0%, transparent 60%); position: absolute; z-index: -1;"></div>
            <img src="https://images.unsplash.com/photo-1541880407-7e6162aeb7a0?q=80&w=1200&auto=format&fit=crop" style="width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); transform: rotate(3deg); transition: 0.5s;" onmouseover="this.style.transform='rotate(0deg) scale(1.02)'" onmouseout="this.style.transform='rotate(3deg) scale(1)'" alt="Logistics Flow">
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" style="max-width: 1300px; margin: 8rem auto; padding: 0 2rem;">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h2 class="hero-title" style="font-size: clamp(2.5rem, 3vw, 3rem);">Transparent enterprise licensing.</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Scaling intelligently side-by-side with your logistical output.</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: center;">
            <div class="pricing-card">
                <h3 class="outfit" style="font-weight:800; font-size:1.5rem; margin-bottom:0.5rem; color:#111827;">Regional</h3>
                <p style="color:var(--text-muted); margin-bottom: 2rem;">For localized train grids.</p>
                <div style="font-size: 3rem; font-family:'Outfit'; font-weight:900; margin-bottom:0.5rem; color:var(--accent);">$4k<span style="font-size:1rem; color:var(--text-muted);">/mo</span></div>
                <ul style="list-style:none; padding:0; margin: 2rem 0; text-align: left; color: var(--text-main); font-size: 1.05rem; display:flex; flex-direction:column; gap:1rem;">
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Up to 50 active rakes</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> 24h predictive horizon</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Basic reporting API</li>
                </ul>
                <a href="{{ route('register') }}" class="cta-btn-outline" style="justify-content:center; margin-top: auto;">Get Regional</a>
            </div>
            
            <div class="pricing-card premium">
                <div style="background:var(--accent); color:white; font-size:0.75rem; font-weight:700; padding:0.3rem 1rem; border-radius:50px; width:fit-content; margin: -1.5rem auto 1.5rem auto; border: 1px solid rgba(255,255,255,0.2);">MOST POPULAR</div>
                <h3 class="outfit" style="font-weight:800; font-size:1.5rem; margin-bottom:0.5rem; color:white;">Continental</h3>
                <p style="color:#9ca3af; margin-bottom: 2rem;">For vast cross-border networks.</p>
                <div style="font-size: 3.5rem; font-family:'Outfit'; font-weight:900; margin-bottom:0.5rem;">$12k<span style="font-size:1rem; color:#9ca3af;">/mo</span></div>
                <ul style="list-style:none; padding:0; margin: 2rem 0; text-align: left; color: white; font-size: 1.05rem; display:flex; flex-direction:column; gap:1rem;">
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Uncapped tracking limits</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> AI Auto-Allocation Engine</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> 7-day weather forecasting</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> 24/7 dedicated dispatch support</li>
                </ul>
                <a href="{{ route('register') }}" class="cta-btn" style="background:white; color:#111827; justify-content:center; margin-top:auto;">Start Enterprise Trial</a>
            </div>

            <div class="pricing-card">
                <h3 class="outfit" style="font-weight:800; font-size:1.5rem; margin-bottom:0.5rem; color:#111827;">Sovereign</h3>
                <p style="color:var(--text-muted); margin-bottom: 2rem;">For national railway authorities.</p>
                <div style="font-size: 3rem; font-family:'Outfit'; font-weight:900; margin-bottom:0.5rem; color:#111827;">Custom</div>
                <ul style="list-style:none; padding:0; margin: 2rem 0; text-align: left; color: var(--text-main); font-size: 1.05rem; display:flex; flex-direction:column; gap:1rem;">
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> On-premise air-gapped hosting</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Neural model code access</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i> Custom ERP integrations</li>
                </ul>
                <a href="#" class="cta-btn-outline" style="justify-content:center; margin-top: auto;">Contact Sales</a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" style="max-width: 900px; margin: 8rem auto; padding: 0 2rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 class="hero-title" style="font-size: clamp(2rem, 3vw, 2.5rem);">Frequently Asked Questions.</h2>
        </div>
        <div>
            <div class="faq-item">
                <h4 class="outfit" style="font-size:1.2rem; font-weight:700; color:#111827;">How long does it take for the AI to understand our patterns?</h4>
                <p style="color:var(--text-muted); line-height: 1.6; margin-top:0.5rem; margin-bottom:0;">Once history data (usually 2+ years of run-logs) is uploaded, our temporal models complete their primary learning epoch in approximately 48 hours. Dispatchers see actionable recommendations immediately after.</p>
            </div>
            <div class="faq-item">
                <h4 class="outfit" style="font-size:1.2rem; font-weight:700; color:#111827;">Does it support inter-modal transit tracking?</h4>
                <p style="color:var(--text-muted); line-height: 1.6; margin-top:0.5rem; margin-bottom:0;">Yes. RailPulse AI supports multimodal handoffs (ship-to-rail and rail-to-truck) by standardizing transit nodes across the entire supply chain footprint.</p>
            </div>
            <div class="faq-item">
                <h4 class="outfit" style="font-size:1.2rem; font-weight:700; color:#111827;">Can we disable autonomous routing if there is a severe weather crisis?</h4>
                <p style="color:var(--text-muted); line-height: 1.6; margin-top:0.5rem; margin-bottom:0;">Absolutely. The system can be toggled via one button into "Advise-Only" mode where human operators hold 100% manual lock over all scheduling queues while still viewing ML projections.</p>
            </div>
        </div>
    </section>

    <section id="security" style="max-width: 1400px; margin: 8rem auto 5rem auto; padding: 0 2rem;">
        <div class="bento-content-card" style="background: #111827; border: 1px solid rgba(255,255,255,0.1); padding: 5rem 2rem; text-align: center; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50%; left: 50%; transform: translateX(-50%); width: 800px; height: 800px; background: radial-gradient(circle, rgba(37,99,235,0.15) 0%, transparent 70%); z-index: 0; pointer-events: none;"></div>
            
            <div style="position: relative; z-index: 1;">
                <h2 class="hero-title" style="color: white; background: none; -webkit-text-fill-color: white; font-size: clamp(2.5rem, 4vw, 3.5rem); margin-bottom: 1.5rem;">Enterprise-Grade Security</h2>
                <p style="color: #9ca3af; font-size: 1.25rem; max-width: 700px; margin: 0 auto 3rem auto; line-height: 1.7;">
                    Your physical and digital assets are shielded. We employ zero-trust cloud architecture, isolated tenant environments, and AES-256 data encryption at rest and in transit.
                </p>
                <div style="display: flex; gap: 3rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: #e5e7eb; font-weight: 600; font-size: 1.1rem;"><i class="bi bi-shield-fill-check text-success fs-3"></i> SOC 2 Type II</div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: #e5e7eb; font-weight: 600; font-size: 1.1rem;"><i class="bi bi-shield-fill-check text-success fs-3"></i> GDPR Compliant</div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; color: #e5e7eb; font-weight: 600; font-size: 1.1rem;"><i class="bi bi-shield-fill-check text-success fs-3"></i> ISO 27001 Hubs</div>
                </div>
                <a href="{{ route('register') }}" class="cta-btn" style="background: white; color: #111827;">Deploy to your network <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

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
