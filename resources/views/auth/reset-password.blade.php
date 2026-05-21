@extends('layouts.app')

@section('title', 'Reset Password')

@section('body')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: var(--edu-primary);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg" style="border-radius: 1rem; overflow: hidden; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-body p-5">

                        {{-- App Logo / Branding --}}
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 60px; height: 60px; font-size: 1.8rem; background: var(--edu-primary) !important;">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Set New Password</h3>
                            <p class="text-muted small">Enter your new password below</p>
                        </div>

                        {{-- Alert messages --}}
                        @if(session('status'))
                            <div class="alert alert-success py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: #D1FAE5; color: #065F46;">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="border-radius: 0.5rem; background: #FEE2E2; color: #991B1B;">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Reset Password Form --}}
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf

                            {{-- Hidden Token --}}
                            <input type="hidden" name="token" value="{{ $token }}">

                            {{-- Email Input --}}
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $email) }}" placeholder="name@domain.com" required autofocus>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div class="mb-3" x-data="{ show: false }">
                                <label for="password" class="form-label small fw-semibold text-secondary">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-lock"></i></span>
                                    <input :type="show ? 'text' : 'password'" class="form-control bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter new password" required>
                                    <button class="btn btn-light border-0 text-secondary" type="button" @click="show = !show">
                                        <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password --}}
                            <div class="mb-4" x-data="{ show: false }">
                                <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary"><i class="bi bi-lock-fill"></i></span>
                                    <input :type="show ? 'text' : 'password'" class="form-control bg-light border-0" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password" required>
                                    <button class="btn btn-light border-0 text-secondary" type="button" @click="show = !show">
                                        <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit" class="btn btn-primary w-100 py-2 border-0 fw-semibold text-white mb-3" style="background: var(--edu-primary); border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(var(--edu-primary-rgb), 0.25);">
                                Reset Password
                            </button>

                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold" style="color: var(--edu-primary);"><i class="bi bi-arrow-left me-1"></i> Back to Login</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
