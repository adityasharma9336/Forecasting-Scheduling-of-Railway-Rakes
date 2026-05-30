<x-guest-layout>
    <style>
        :root {
            --dash-bg: #0a0f1c;
            --dash-panel: rgba(15, 23, 42, 0.85);
            --dash-border: rgba(255, 255, 255, 0.08);
            --dash-text: #f8fafc;
            --dash-muted: #94a3b8;
            --dash-accent: #3b82f6;
        }

        body {
            background-color: var(--dash-bg) !important;
            color: var(--dash-text) !important;
            overflow-x: hidden;
        }

        .glass-panel {
            background: var(--dash-panel);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--dash-border);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-control-dark {
            background-color: rgba(0, 0, 0, 0.2) !important;
            border: 1px solid var(--dash-border) !important;
            color: var(--dash-text) !important;
            border-radius: 0.75rem;
        }
        
        .form-control-dark:focus {
            background-color: rgba(0, 0, 0, 0.3) !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15) !important;
            border-color: var(--dash-accent) !important;
        }

        .form-floating > label {
            color: var(--dash-muted);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.7);
            transform: translateY(-2px);
        }

        .btn-google {
            background-color: rgba(255,255,255,0.05);
            color: white;
            border: 1px solid var(--dash-border);
            transition: all 0.2s;
            border-radius: 0.75rem;
        }
        
        .btn-google:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-2px);
            color: white;
        }
        
        .divider-text {
            position: relative;
            text-align: center;
            margin: 25px 0;
        }
        
        .divider-text::before, .divider-text::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background-color: var(--dash-border);
        }
        
        .divider-text::before { left: 0; }
        .divider-text::after { right: 0; }
        
        .blur-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
        }
    </style>

    <div class="row g-0 min-vh-100" style="background-color: var(--dash-bg);">
        <!-- Left Sidebar (Branding) -->
        <div class="col-lg-5 col-xl-6 d-none d-lg-block position-relative overflow-hidden">
            <div class="position-absolute w-100 h-100" style="background: url('https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=2000&auto=format&fit=crop') center/cover;"></div>
            <div class="position-absolute w-100 h-100" style="background: linear-gradient(135deg, rgba(10,15,28,0.9) 0%, rgba(59,130,246,0.5) 100%);"></div>
            <div class="position-absolute w-100 h-100" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            
            <div class="position-relative h-100 p-5 p-xl-5 d-flex flex-column justify-content-between text-white z-1">
                <div class="d-flex align-items-center fade-in-up">
                    <div class="bg-white rounded-pill p-2 me-3 d-flex align-items-center justify-content-center shadow-lg" style="width: 56px; height: 56px;">
                        <i class="bi bi-train-front-fill text-primary fs-3"></i>
                    </div>
                    <span class="fs-2 fw-bolder tracking-tighter" style="letter-spacing: -1px;">RAILFLEX</span>
                </div>
                
                <div class="fade-in-up delay-100">
                    <div class="badge bg-primary bg-opacity-25 text-info border border-primary border-opacity-25 rounded-pill px-3 py-2 mb-4 d-inline-flex align-items-center">
                        <span class="pulse-dot bg-info me-2" style="width: 8px; height: 8px;"></span> Live System
                    </div>
                    <h1 class="display-3 fw-bolder mb-4 text-white" style="line-height: 1.1;">The Future of<br><span class="text-info">Railway Logistics</span></h1>
                    <p class="fs-5 text-white-50 mb-5" style="max-width: 480px; line-height: 1.6;">A unified control center for Admins and Staff. Experience real-time tracking, intelligent routing, and seamless operations in one powerful portal.</p>
                    
                    <div class="d-flex gap-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-shield-check fs-4 text-success"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Bank-level Security</div>
                                <div class="small text-white-50">End-to-end encryption</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-lightning-charge fs-4 text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Real-time Sync</div>
                                <div class="small text-white-50">Live fleet tracking</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-white-50 small fade-in-up delay-200">
                    &copy; {{ date('Y') }} RailFlex Enterprise System. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right Sidebar (Form) -->
        <div class="col-12 col-lg-7 col-xl-6 d-flex align-items-center justify-content-center p-4 p-md-5 position-relative">
            <!-- Decorative blur circles for ambiance -->
            <div class="blur-circle" style="width: 400px; height: 400px; background: rgba(59, 130, 246, 0.15); top: -100px; right: -100px;"></div>
            <div class="blur-circle" style="width: 400px; height: 400px; background: rgba(236, 72, 153, 0.05); bottom: -100px; left: -100px;"></div>
            
            <div class="w-100 z-1" style="max-width: 460px;">
                <div class="text-center mb-5 d-lg-none fade-in-up">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-primary rounded-pill p-2 me-2 d-flex align-items-center justify-content-center shadow" style="width: 52px; height: 52px;">
                            <i class="bi bi-train-front-fill text-white fs-3"></i>
                        </div>
                        <span class="fs-2 fw-bold tracking-tighter text-white">RAILFLEX</span>
                    </div>
                    <p class="text-white-50">Unified Operations Portal</p>
                </div>

                <div class="mb-4 fade-in-up delay-100">
                    <h2 class="display-6 fw-bold text-white mb-2">Welcome Back</h2>
                    <p class="text-muted fs-5">Sign in to your account</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-success" :status="session('status')" />

                <div class="glass-panel p-4 p-md-5 fade-in-up delay-200">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <!-- Dual Role Hint -->
                        <div class="d-flex align-items-center p-3 mb-4 rounded-3" style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2);">
                            <i class="bi bi-person-check-fill text-primary fs-3 me-3"></i>
                            <div>
                                <div class="text-white fw-bold small">Admin & Staff Portal</div>
                                <div class="text-white-50" style="font-size: 0.8rem;">Login routes automatically based on role.</div>
                            </div>
                        </div>

                        <!-- Email / Phone -->
                        <div class="form-floating mb-4">
                            <input id="login" type="text" class="form-control form-control-dark @error('login') is-invalid @enderror" name="login" value="{{ old('login') }}" required autofocus placeholder="Email or Phone Number">
                            <label for="login"><i class="bi bi-person me-2 text-primary"></i>Email or Phone Number</label>
                            @error('login')
                                <div class="text-danger small mt-2 px-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-floating mb-4">
                            <input id="password" type="password" class="form-control form-control-dark @error('password') is-invalid @enderror" name="password" required placeholder="Password">
                            <label for="password"><i class="bi bi-shield-lock me-2 text-primary"></i>Password</label>
                            @error('password')
                                <div class="text-danger small mt-2 px-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-5 px-1">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input bg-dark border-secondary shadow-none" id="remember_me" name="remember" style="cursor: pointer;">
                                <label class="form-check-label small text-white-50 user-select-none" for="remember_me" style="cursor: pointer;">Remember me</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none small fw-bold text-primary transition-all hover-text-white" href="{{ route('password.request') }}">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-gradient py-3 fs-5 fw-bold rounded-pill d-flex align-items-center justify-content-center">
                                Sign In <i class="bi bi-arrow-right-short fs-3 ms-1"></i>
                            </button>
                        </div>

                        <div class="divider-text text-white-50 small">OR CONTINUE WITH</div>

                        <div class="d-grid gap-2 mb-4">
                            <a href="{{ route('auth.google') }}" class="btn btn-google py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/></svg>
                                Google
                            </a>
                        </div>

                        <div class="text-center pt-3 mt-4">
                            <span class="text-white-50">Don't have an account?</span>
                            <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none ms-1 border-bottom border-primary pb-1">Create an Account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
