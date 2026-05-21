@extends('layouts.app')

@section('title', 'Login')

@section('body')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: var(--edu-primary); background-attachment: fixed;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg" style="border-radius: 1.5rem; overflow: hidden; background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%); box-shadow: 0 25px 50px rgba(0,0,0,0.35), 0 0 0 1px rgba(255,255,255,.1) !important;">
                    <div class="card-body p-5">
                        
                        {{-- App Logo / Branding --}}
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.9rem; background: var(--edu-primary) !important; box-shadow: 0 8px 20px rgba(var(--edu-primary-rgb), 0.25);">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <h3 class="fw-bold text-dark" style="letter-spacing: -0.03em;">Welcome to EduSmart</h3>
                            <p class="text-muted small fw-medium">Smart Education Web Platform</p>
                        </div>

                        {{-- Alert messages --}}
                        @if(session('error'))
                            <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: #FEE2E2; color: #991B1B;">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        @if(session('status'))
                            <div class="alert alert-success py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: #D1FAE5; color: #065F46;">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: #D1FAE5; color: #065F46;">
                                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                            </div>
                        @endif

                        {{-- Login Form --}}
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            {{-- Email Input --}}
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@domain.com" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.65rem 1rem; transition: all var(--transition-fast);" required autofocus>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password Input --}}
                            <div class="mb-3" x-data="{ show: false }">
                                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-lock"></i></span>
                                    <input :type="show ? 'text' : 'password'" class="form-control bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter your password" style="border-radius: 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    <button class="btn btn-light border-0 text-secondary" type="button" @click="show = !show" style="border-radius: 0 0.5rem 0.5rem 0;">
                                        <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remember Me --}}
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small text-secondary fw-medium" for="remember">Remember me</label>
                                </div>
                            </div>

                            {{-- Login Button --}}
                            <button type="submit" class="btn btn-primary w-100 py-2 border-0 fw-semibold text-white mb-3" style="background: var(--edu-primary); border-radius: 0.65rem; box-shadow: 0 8px 24px rgba(var(--edu-primary-rgb), 0.3), 0 2px 6px rgba(var(--edu-primary-rgb), 0.15); font-size: 0.95rem; transition: all var(--transition-smooth); letter-spacing: 0.02em;">
                                Sign In
                            </button>

                            {{-- Registration Link --}}
                            <div class="text-center mt-3">
                                <span class="small text-secondary fw-medium">Don't have an account? </span>
                                <a href="{{ route('register') }}" class="small text-decoration-none fw-bold" style="color: var(--edu-primary);">Create Account</a>
                            </div>

                            <hr class="my-4" style="border-top: 1px dashed rgba(0,0,0,0.15);">

                            {{-- Admin Login Link --}}
                            <div class="text-center">
                                <a href="{{ route('admin.login') }}" class="small text-decoration-none fw-semibold" style="color: var(--edu-indigo);"><i class="bi bi-shield-lock-fill me-1"></i>Are you an Admin? Sign In Here</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
