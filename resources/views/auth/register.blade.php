@extends('layouts.app')

@section('title', 'Register')

@section('body')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5" style="background: var(--edu-primary); background-attachment: fixed;">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card border-0 shadow-lg" style="border-radius: 1.5rem; overflow: hidden; background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%); box-shadow: 0 25px 50px rgba(0,0,0,0.35), 0 0 0 1px rgba(255,255,255,.1) !important;">
                    <div class="card-body p-5" x-data="{ role: '{{ old('role', 'student') }}' }">
                        
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 64px; height: 64px; font-size: 1.9rem; background: var(--edu-primary) !important; box-shadow: 0 8px 20px rgba(var(--edu-primary-rgb), 0.25);">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <h3 class="fw-bold text-dark" style="letter-spacing: -0.03em;">Join EduSmart Today</h3>
                            <p class="text-muted small fw-medium">Create your account and start your journey</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                {{-- Name Input --}}
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label small fw-semibold text-secondary">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control bg-light border-0 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email Input --}}
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label small fw-semibold text-secondary">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-envelope"></i></span>
                                        <input type="email" class="form-control bg-light border-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@domain.com" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                {{-- Password Input --}}
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Min. 8 characters" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Confirm Password Input --}}
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control bg-light border-0" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.6rem 1rem;" required>
                                    </div>
                                </div>
                            </div>

                            {{-- Role Selection (dropdown/toggle) --}}
                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-secondary d-block">Register As</label>
                                <div class="d-flex gap-3">
                                    <label class="flex-fill border p-3 rounded-3 cursor-pointer d-flex align-items-center justify-content-between" :class="role === 'student' ? 'border-teal bg-teal-light-bg' : 'border-light bg-light'" style="transition: all 0.2s; border-width: 2px !important;">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-mortarboard fs-4" :class="role === 'student' ? 'text-teal' : 'text-secondary'"></i>
                                            <div>
                                                <div class="fw-bold small text-dark">Student</div>
                                                <div class="text-muted style-text-desc" style="font-size: 0.72rem;">Enroll in subjects & take quizzes</div>
                                            </div>
                                        </div>
                                        <input type="radio" name="role" value="student" x-model="role" class="form-check-input" required>
                                    </label>

                                    <label class="flex-fill border p-3 rounded-3 cursor-pointer d-flex align-items-center justify-content-between" :class="role === 'educator' ? 'border-indigo bg-indigo-light-bg' : 'border-light bg-light'" style="transition: all 0.2s; border-width: 2px !important;">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-workspace fs-4" :class="role === 'educator' ? 'text-indigo' : 'text-secondary'"></i>
                                            <div>
                                                <div class="fw-bold small text-dark">Educator</div>
                                                <div class="text-muted style-text-desc" style="font-size: 0.72rem;">Create quizzes & schedule classes</div>
                                            </div>
                                        </div>
                                        <input type="radio" name="role" value="educator" x-model="role" class="form-check-input" required>
                                    </label>
                                </div>
                            </div>

                            {{-- Conditional Student Grade Input --}}
                            <div class="mb-3" x-show="role === 'student'" x-transition x-cloak>
                                <label for="grade" class="form-label small fw-semibold text-secondary">Class / Grade</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-secondary" style="border-radius: 0.5rem 0 0 0.5rem;"><i class="bi bi-journal-text"></i></span>
                                    <input type="text" class="form-control bg-light border-0 @error('grade') is-invalid @enderror" id="grade" name="grade" value="{{ old('grade') }}" placeholder="e.g., 10th Grade, College Freshman" style="border-radius: 0 0.5rem 0.5rem 0; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                </div>
                                @error('grade')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Subjects Multi-Select --}}
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-semibold text-secondary mb-0">
                                        <span x-show="role === 'student'">Enrolled Subjects</span>
                                        <span x-show="role === 'educator'">Subjects You Teach</span>
                                    </label>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none small fw-semibold text-edu-indigo" onclick="toggleAllSubjects(true)">Select All</button>
                                        <span class="text-secondary small">|</span>
                                        <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none small fw-semibold text-secondary" onclick="toggleAllSubjects(false)">Deselect All</button>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    @forelse($subjects ?? [] as $subject)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="border p-2 rounded-2 bg-light d-flex align-items-center gap-2" style="font-size: 0.85rem; border-radius: 0.5rem !important;">
                                                <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" id="subject_{{ $subject->id }}" class="form-check-input" {{ is_array(old('subjects')) && in_array($subject->id, old('subjects')) ? 'checked' : '' }}>
                                                <label class="form-check-label text-dark flex-fill cursor-pointer" for="subject_{{ $subject->id }}">{{ $subject->name }}</label>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-muted small">No subjects available in database. Run migrations & seeders first.</div>
                                    @endforelse
                                </div>
                                @error('subjects')
                                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Register Button --}}
                            <button type="submit" class="btn btn-edu-primary w-100 py-2 fw-semibold mb-3">
                                Create Account
                            </button>

                            <div class="text-center mt-3">
                                <span class="small text-secondary fw-medium">Already have an account? </span>
                                <a href="{{ route('login') }}" class="small text-decoration-none fw-bold" style="color: var(--edu-indigo);">Sign In Instead</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .border-teal { border-color: var(--edu-teal) !important; }
    .bg-teal-light-bg { background-color: var(--edu-teal-light-bg) !important; }
    .text-teal { color: var(--edu-teal) !important; }
    .border-indigo { border-color: var(--edu-indigo) !important; }
    .bg-indigo-light-bg { background-color: var(--edu-indigo-light-bg) !important; }
    .text-indigo { color: var(--edu-indigo) !important; }
    label.flex-fill { transition: all var(--transition-fast); }
    label.flex-fill:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.08); }
    .input-group .form-control:focus { box-shadow: none; background: #fff !important; }
    .input-group .form-control { transition: all var(--transition-fast); }
</style>

<script>
    function toggleAllSubjects(select) {
        const checkboxes = document.querySelectorAll('input[name="subjects[]"]');
        checkboxes.forEach(cb => cb.checked = select);
    }
</script>
@endsection
