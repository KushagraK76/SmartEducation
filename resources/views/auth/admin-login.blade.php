@extends('layouts.app')

@section('title', 'Admin Portal Login')

@section('body')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); background-attachment: fixed;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg" style="border-radius: 1.5rem; overflow: hidden; background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%); box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05) !important;">
                    <div class="card-body p-5">
                        
                        {{-- App Logo / Branding --}}
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-danger text-white rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.9rem; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%) !important; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <h3 class="fw-bold text-white mb-1" style="letter-spacing: -0.03em;">EduSmart Admin</h3>
                            <p class="text-secondary small fw-medium">Administration Portal</p>
                        </div>

                        {{-- Alert messages --}}
                        @if(session('error'))
                            <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: rgba(239, 68, 68, 0.15); color: #fca5a5;">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        @if(session('status'))
                            <div class="alert alert-success py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: rgba(16, 185, 129, 0.15); color: #a7f3d0;">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- Login Form --}}
                        <form method="POST" action="{{ route('admin.login.submit') }}">
                            @csrf

                            {{-- Email Input --}}
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-light">Admin Email</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 text-secondary" style="background: rgba(15, 23, 42, 0.6); border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-envelope text-indigo-300"></i></span>
                                    <input type="email" class="form-control border-0 text-white @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="admin@domain.com" style="background: rgba(15, 23, 42, 0.4); border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.65rem 1rem; transition: all var(--transition-fast);" required autofocus>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block small mt-1 text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password Input --}}
                            <div class="mb-3" x-data="{ show: false }">
                                <label for="password" class="form-label small fw-semibold text-light">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 text-secondary" style="background: rgba(15, 23, 42, 0.6); border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-lock"></i></span>
                                    <input :type="show ? 'text' : 'password'" class="form-control border-0 text-white @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" style="background: rgba(15, 23, 42, 0.4); border-radius: 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    <button class="btn border-0 text-secondary" type="button" @click="show = !show" style="background: rgba(15, 23, 42, 0.6); border-radius: 0 0.5rem 0.5rem 0;">
                                        <i class="bi text-indigo-300" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block small mt-1 text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remember Me --}}
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="background-color: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1);">
                                    <label class="form-check-label small text-secondary fw-medium" for="remember">Remember me</label>
                                </div>
                            </div>

                            {{-- Login Button --}}
                            <button type="submit" class="btn btn-primary w-100 py-2 border-0 fw-semibold text-white mb-3" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border-radius: 0.65rem; box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3); font-size: 0.95rem; transition: all var(--transition-smooth); letter-spacing: 0.02em;">
                                Authenticate Securely
                            </button>

                            {{-- Regular Portal Link --}}
                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold text-indigo-300 hover:text-white transition-colors">
                                    <i class="bi bi-arrow-left me-1"></i> Return to User Portal
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Premium Input Styling */
    .form-control:focus {
        background: rgba(15, 23, 42, 0.6) !important;
        color: #fff !important;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.5) !important;
        border-color: transparent !important;
    }
    .form-check-input:checked {
        background-color: #6366f1 !important;
        border-color: #6366f1 !important;
    }
</style>
@endsection
