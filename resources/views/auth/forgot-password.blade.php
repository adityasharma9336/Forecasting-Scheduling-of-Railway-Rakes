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
            <div class="position-absolute w-100 h-100" style="background: url('https://images.unsplash.com/photo-1558235235-950e181e1145?q=80&w=2000&auto=format&fit=crop') center/cover;"></div>
            <div class="position-absolute w-100 h-100" style="background: linear-gradient(135deg, rgba(10,15,28,0.95) 0%, rgba(59,130,246,0.5) 100%);"></div>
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
                        <i class="bi bi-shield-lock-fill me-2"></i> Secure Recovery
                    </div>
                    <h1 class="display-3 fw-bolder mb-4 text-white" style="line-height: 1.1;">Account<br><span class="text-info">Recovery</span></h1>
                    <p class="fs-5 text-white-50 mb-5" style="max-width: 480px; line-height: 1.6;">Don't worry, it happens to everyone. Verify your identity securely and get back to managing your fleet.</p>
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
                            <i class="bi bi-shield-lock-fill text-white fs-3"></i>
                        </div>
                        <span class="fs-2 fw-bold tracking-tighter text-white">RAILFLEX</span>
                    </div>
                </div>

                <div class="mb-4 fade-in-up delay-100">
                    <h2 class="display-6 fw-bold text-white mb-2">Reset Password</h2>
                    <p class="text-muted fs-5">We'll send you recovery instructions</p>
                </div>

                <div class="glass-panel p-4 p-md-5 fade-in-up delay-200">
                    <div class="mb-4 text-white-50 small lh-lg" style="font-size: 0.95rem;">
                        Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4 text-success fw-bold" :status="session('status')" />

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-floating mb-4">
                            <input id="email" type="email" class="form-control form-control-dark @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="Email Address">
                            <label for="email"><i class="bi bi-envelope me-2 text-primary"></i>Email Address</label>
                            @error('email')
                                <div class="text-danger small mt-2 px-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-gradient py-3 fs-6 fw-bold rounded-pill d-flex align-items-center justify-content-center shadow">
                                Email Password Reset Link <i class="bi bi-envelope-check ms-2 fs-5"></i>
                            </button>
                        </div>

                        <div class="text-center pt-3 mt-4">
                            <span class="text-white-50">Remember your password?</span>
                            <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none ms-1 border-bottom border-primary pb-1">Return to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
