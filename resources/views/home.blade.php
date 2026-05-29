@extends('layouts.app')

@section('title', 'Welcome — Smart Education Platform')

@section('styles')
<style>
    /* ─── Landing Page Resets ─── */
    body { background: #060614; }

    /* ─── Animated Gradient Background ─── */
    .hero-section {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #0a0a2e 0%, #1E1B4B 40%, #312e81 70%, #1e1b4b 100%);
    }

    .hero-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 600px 600px at 20% 30%, rgba(99, 102, 241, 0.15), transparent),
            radial-gradient(ellipse 500px 500px at 80% 70%, rgba(139, 92, 246, 0.12), transparent),
            radial-gradient(ellipse 400px 400px at 50% 50%, rgba(67, 56, 202, 0.08), transparent);
        animation: heroPulse 8s ease-in-out infinite alternate;
    }

    /* Animated grid overlay */
    .hero-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(99, 102, 241, 0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.04) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black, transparent);
        -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black, transparent);
        pointer-events: none;
    }

    @keyframes heroPulse {
        0% { opacity: 0.6; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.05); }
    }

    /* Floating particles */
    .hero-particles {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .hero-particles span {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(165, 180, 252, 0.4);
        border-radius: 50%;
        animation: float-particle linear infinite;
    }

    @keyframes float-particle {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { transform: translateY(-10vh) scale(1); opacity: 0; }
    }

    /* ─── Navigation ─── */
    .landing-nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 1rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.4s cubic-bezier(.4,0,.2,1);
    }

    .landing-nav.scrolled {
        background: rgba(6, 6, 20, 0.85);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.15);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        padding: 0.65rem 2rem;
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
    }

    .nav-brand .brand-icon {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 0.65rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #fff;
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.35);
        transition: transform 0.3s;
    }

    .nav-brand:hover .brand-icon { transform: rotate(-8deg) scale(1.08); }

    .nav-brand h5 {
        color: #fff;
        font-weight: 800;
        margin: 0;
        font-size: 1.35rem;
        letter-spacing: -0.03em;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-right: 0.75rem;
    }

    .nav-links a {
        color: rgba(255,255,255,.65);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.88rem;
        padding: 0.4rem 0.85rem;
        border-radius: 0.5rem;
        transition: all 0.25s;
    }

    .nav-links a:hover {
        color: #fff;
        background: rgba(255,255,255,.08);
    }

    .btn-nav-signin {
        color: rgba(255,255,255,.88);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.55rem 1.35rem;
        border-radius: 0.6rem;
        border: 1.5px solid rgba(255,255,255,.18);
        transition: all 0.3s;
        background: transparent;
    }

    .btn-nav-signin:hover {
        background: rgba(255,255,255,.1);
        border-color: rgba(255,255,255,.35);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-nav-signup {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.55rem 1.5rem;
        border-radius: 0.6rem;
        border: none;
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
        transition: all 0.3s;
    }

    .btn-nav-signup:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(99, 102, 241, 0.5);
        color: #fff;
    }

    /* ─── Hero Content ─── */
    .hero-content {
        position: relative;
        z-index: 10;
        text-align: center;
        max-width: 780px;
        padding: 0 1.5rem;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1.1rem;
        border-radius: 999px;
        background: rgba(99, 102, 241, 0.15);
        border: 1px solid rgba(99, 102, 241, 0.25);
        color: #a5b4fc;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1.75rem;
        letter-spacing: 0.02em;
        animation: fadeInDown 0.8s ease-out;
    }

    .hero-badge i { font-size: 0.85rem; }

    .hero-title {
        font-size: clamp(2.4rem, 6vw, 3.8rem);
        font-weight: 800;
        color: #fff;
        line-height: 1.12;
        letter-spacing: -0.04em;
        margin-bottom: 1.25rem;
        animation: fadeInUp 0.8s ease-out 0.15s both;
    }

    .hero-title .gradient-text {
        background: linear-gradient(135deg, #818cf8, #c084fc, #a78bfa);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: rgba(203, 213, 225, 0.85);
        line-height: 1.7;
        max-width: 580px;
        margin: 0 auto 2.5rem;
        font-weight: 400;
        animation: fadeInUp 0.8s ease-out 0.3s both;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeInUp 0.8s ease-out 0.45s both;
    }

    .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #6366f1, #7c3aed);
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.05rem;
        padding: 0.85rem 2rem;
        border-radius: 0.75rem;
        border: none;
        box-shadow: 0 8px 28px rgba(99, 102, 241, 0.4), inset 0 1px 0 rgba(255,255,255,.15);
        transition: all 0.35s cubic-bezier(.4,0,.2,1);
    }

    .btn-hero-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 14px 40px rgba(99, 102, 241, 0.55), inset 0 1px 0 rgba(255,255,255,.2);
        color: #fff;
    }

    .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: rgba(255,255,255,.08);
        color: #e2e8f0;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.05rem;
        padding: 0.85rem 2rem;
        border-radius: 0.75rem;
        border: 1.5px solid rgba(255,255,255,.15);
        transition: all 0.35s cubic-bezier(.4,0,.2,1);
    }

    .btn-hero-secondary:hover {
        background: rgba(255,255,255,.14);
        border-color: rgba(255,255,255,.3);
        color: #fff;
        transform: translateY(-2px);
    }

    /* ─── Stats strip below hero ─── */
    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 4rem;
        animation: fadeInUp 0.8s ease-out 0.6s both;
    }

    .hero-stat {
        text-align: center;
    }

    .hero-stat .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.03em;
        line-height: 1;
    }

    .hero-stat .stat-label {
        font-size: 0.78rem;
        color: rgba(165, 180, 252, 0.7);
        font-weight: 500;
        margin-top: 0.35rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    /* ─── Features Section ─── */
    .features-section {
        background: #060614;
        padding: 6rem 0;
        position: relative;
    }

    .features-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.3), transparent);
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #818cf8;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 0.75rem;
    }

    .section-title {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: -0.03em;
        line-height: 1.2;
    }

    .section-subtitle {
        font-size: 1.05rem;
        color: rgba(148, 163, 184, 0.8);
        max-width: 540px;
        margin: 0.75rem auto 0;
        line-height: 1.7;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: 1.25rem;
        padding: 2rem;
        transition: all 0.4s cubic-bezier(.4,0,.2,1);
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--feature-color, #6366f1), transparent);
        opacity: 0;
        transition: opacity 0.4s;
    }

    .feature-card:hover {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(99, 102, 241, 0.25);
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(99, 102, 241, 0.12);
    }

    .feature-card:hover::before { opacity: 1; }

    .feature-icon {
        width: 56px;
        height: 56px;
        border-radius: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.25rem;
        transition: all 0.3s;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(-5deg);
    }

    .feature-card h4 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.65rem;
        letter-spacing: -0.02em;
    }

    .feature-card p {
        font-size: 0.9rem;
        color: rgba(148, 163, 184, 0.75);
        line-height: 1.65;
        margin: 0;
    }

    /* ─── Roles Section ─── */
    .roles-section {
        background: linear-gradient(180deg, #060614 0%, #0a0a2e 100%);
        padding: 6rem 0;
        position: relative;
    }

    .roles-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.2), transparent);
    }

    .role-card {
        background: rgba(255,255,255,.03);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: 1.5rem;
        padding: 2.5rem;
        text-align: center;
        transition: all 0.4s cubic-bezier(.4,0,.2,1);
        position: relative;
        overflow: hidden;
    }

    .role-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 1.5rem;
        background: linear-gradient(135deg, var(--role-glow, rgba(99,102,241,.06)), transparent);
        pointer-events: none;
    }

    .role-card:hover {
        transform: translateY(-8px);
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: 0 24px 60px rgba(99, 102, 241, 0.15);
    }

    .role-icon {
        width: 80px;
        height: 80px;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin: 0 auto 1.5rem;
        position: relative;
        z-index: 2;
    }

    .role-card h3 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
        position: relative;
        z-index: 2;
    }

    .role-card p {
        font-size: 0.92rem;
        color: rgba(148, 163, 184, 0.75);
        line-height: 1.65;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 2;
    }

    .role-features {
        list-style: none;
        padding: 0;
        margin: 0;
        text-align: left;
        position: relative;
        z-index: 2;
    }

    .role-features li {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.5rem 0;
        font-size: 0.88rem;
        color: rgba(203, 213, 225, 0.8);
        border-bottom: 1px solid rgba(99, 102, 241, 0.06);
    }

    .role-features li:last-child { border-bottom: none; }

    .role-features li i {
        color: #818cf8;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    /* ─── CTA Section ─── */
    .cta-section {
        background: #060614;
        padding: 6rem 0;
        position: relative;
    }

    .cta-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(139, 92, 246, 0.08));
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 1.75rem;
        padding: 4rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 30% 30%, rgba(99, 102, 241, 0.08), transparent 50%);
        animation: ctaGlow 10s ease-in-out infinite alternate;
    }

    @keyframes ctaGlow {
        0% { transform: translate(0, 0); }
        100% { transform: translate(20%, 20%); }
    }

    .cta-card h2 {
        font-size: clamp(1.6rem, 3.5vw, 2.2rem);
        font-weight: 800;
        color: #fff;
        margin-bottom: 1rem;
        letter-spacing: -0.03em;
        position: relative;
        z-index: 1;
    }

    .cta-card p {
        font-size: 1.05rem;
        color: rgba(203, 213, 225, 0.75);
        max-width: 480px;
        margin: 0 auto 2rem;
        position: relative;
        z-index: 1;
        line-height: 1.7;
    }

    .cta-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    /* ─── Footer ─── */
    .landing-footer {
        background: #030311;
        border-top: 1px solid rgba(99, 102, 241, 0.08);
        padding: 3rem 0 2rem;
    }

    .footer-brand h5 {
        color: #fff;
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .footer-brand p {
        color: rgba(148, 163, 184, 0.6);
        font-size: 0.85rem;
        margin: 0;
        line-height: 1.6;
    }

    .footer-links h6 {
        color: rgba(255,255,255,.85);
        font-weight: 700;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 1rem;
    }

    .footer-links a {
        display: block;
        color: rgba(148, 163, 184, 0.6);
        text-decoration: none;
        font-size: 0.88rem;
        padding: 0.25rem 0;
        transition: color 0.2s;
    }

    .footer-links a:hover { color: #a5b4fc; }

    .footer-bottom {
        border-top: 1px solid rgba(99, 102, 241, 0.06);
        padding-top: 1.5rem;
        margin-top: 2rem;
        text-align: center;
        color: rgba(148, 163, 184, 0.4);
        font-size: 0.8rem;
    }

    /* ─── Animations ─── */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-on-scroll {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.7s cubic-bezier(.4,0,.2,1);
    }

    .animate-on-scroll.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ─── Responsive ─── */
    @media (max-width: 768px) {
        .hero-stats {
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .hero-stat .stat-number { font-size: 1.4rem; }

        .landing-nav {
            padding: 0.75rem 1rem;
        }

        .nav-links { display: none; }

        .cta-card {
            padding: 2.5rem 1.5rem;
        }

        .role-card { padding: 2rem 1.5rem; }
    }

    @media (max-width: 576px) {
        .hero-actions {
            flex-direction: column;
            width: 100%;
        }

        .hero-actions a {
            width: 100%;
            justify-content: center;
        }

        .nav-brand h5 span { display: none; }
    }
</style>
@endsection

@section('body')

{{-- ═══════════════════════════ NAVIGATION ═══════════════════════════ --}}
<nav class="landing-nav" id="landingNav">
    <a href="{{ url('/') }}" class="nav-brand">
        <div class="brand-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h5>Edu<span>Smart</span></h5>
    </a>
    <div class="nav-actions">
        <div class="nav-links">
            <a href="#features">Features</a>
            <a href="#roles">Who It's For</a>
        </div>
        <a href="{{ route('login') }}" class="btn-nav-signin" id="nav-signin-btn">
            Sign In
        </a>
        <a href="{{ route('register') }}" class="btn-nav-signup" id="nav-signup-btn">
            Get Started <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</nav>

{{-- ═══════════════════════════ HERO ═══════════════════════════ --}}
<section class="hero-section" id="hero">
    {{-- Floating particles --}}
    <div class="hero-particles" id="heroParticles"></div>

    <div class="hero-content">
        <div class="hero-badge">
            <i class="bi bi-stars"></i>
            Smart Education Platform
        </div>

        <h1 class="hero-title">
            Learn Smarter,<br>
            <span class="gradient-text">Teach Better.</span>
        </h1>

        <p class="hero-subtitle">
            Your all-in-one platform for interactive quizzes, live online classes,
            instant doubt resolution, and real-time progress tracking — built for students and educators.
        </p>

        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-hero-primary" id="hero-signup-btn">
                Get Started Free
                <i class="bi bi-arrow-right-circle-fill"></i>
            </a>
            <a href="#features" class="btn-hero-secondary" id="hero-explore-btn">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Explore Features
            </a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="stat-number">∞</div>
                <div class="stat-label">Quizzes</div>
            </div>
            <div class="hero-stat">
                <div class="stat-number">Live</div>
                <div class="stat-label">Online Classes</div>
            </div>
            <div class="hero-stat">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Doubt Support</div>
            </div>
            <div class="hero-stat">
                <div class="stat-number">100%</div>
                <div class="stat-label">Progress Tracking</div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════ FEATURES ═══════════════════════════ --}}
<section class="features-section" id="features">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Platform Features
            </div>
            <h2 class="section-title">Everything You Need to Succeed</h2>
            <p class="section-subtitle">
                Powerful tools designed for modern education — from interactive assessments to real-time collaboration.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 animate-on-scroll">
                <div class="feature-card" style="--feature-color: #6366f1;">
                    <div class="feature-icon" style="background: rgba(99,102,241,.12); color: #818cf8;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <h4>Interactive Quizzes</h4>
                    <p>Create and attempt timed quizzes with multiple-choice questions, instant grading, and detailed performance analytics.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 animate-on-scroll">
                <div class="feature-card" style="--feature-color: #8b5cf6;">
                    <div class="feature-icon" style="background: rgba(139,92,246,.12); color: #a78bfa;">
                        <i class="bi bi-camera-video-fill"></i>
                    </div>
                    <h4>Live Classes</h4>
                    <p>Schedule and join live online sessions with integrated video conferencing, so you never miss a lesson.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 animate-on-scroll">
                <div class="feature-card" style="--feature-color: #a78bfa;">
                    <div class="feature-icon" style="background: rgba(167,139,250,.12); color: #c4b5fd;">
                        <i class="bi bi-chat-square-dots-fill"></i>
                    </div>
                    <h4>Doubt Resolution</h4>
                    <p>Post academic doubts by subject and receive timely replies from your educators — bridging the knowledge gap instantly.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 animate-on-scroll">
                <div class="feature-card" style="--feature-color: #c084fc;">
                    <div class="feature-icon" style="background: rgba(192,132,252,.12); color: #d8b4fe;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Progress Tracking</h4>
                    <p>Visual dashboards and charts to monitor quiz performance, track growth over time, and stay on top of your learning goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════ ROLES ═══════════════════════════ --}}
<section class="roles-section" id="roles">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <div class="section-label">
                <i class="bi bi-people-fill"></i>
                Choose Your Path
            </div>
            <h2 class="section-title">Built for Students & Educators</h2>
            <p class="section-subtitle">
                Whether you're here to learn or to teach, EduSmart has the tools you need.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-5 animate-on-scroll">
                <div class="role-card" style="--role-glow: rgba(99, 102, 241, 0.08);">
                    <div class="role-icon" style="background: linear-gradient(135deg, rgba(99,102,241,.15), rgba(99,102,241,.05)); color: #818cf8;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h3>For Students</h3>
                    <p>Enroll in subjects, attempt quizzes, join live classes, ask doubts, and track your academic progress.</p>
                    <ul class="role-features">
                        <li><i class="bi bi-check-circle-fill"></i> Attempt quizzes with instant results</li>
                        <li><i class="bi bi-check-circle-fill"></i> Join scheduled live classes</li>
                        <li><i class="bi bi-check-circle-fill"></i> Ask subject-wise doubts</li>
                        <li><i class="bi bi-check-circle-fill"></i> View progress charts & analytics</li>
                        <li><i class="bi bi-check-circle-fill"></i> Get notified about notices & events</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-5 animate-on-scroll">
                <div class="role-card" style="--role-glow: rgba(124, 58, 237, 0.08);">
                    <div class="role-icon" style="background: linear-gradient(135deg, rgba(124,58,237,.15), rgba(124,58,237,.05)); color: #a78bfa;">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <h3>For Educators</h3>
                    <p>Create assessments, schedule classes, respond to student doubts, and publish important notices.</p>
                    <ul class="role-features">
                        <li><i class="bi bi-check-circle-fill"></i> Create & manage quizzes</li>
                        <li><i class="bi bi-check-circle-fill"></i> Schedule online classes</li>
                        <li><i class="bi bi-check-circle-fill"></i> Answer student doubts</li>
                        <li><i class="bi bi-check-circle-fill"></i> Publish notices & announcements</li>
                        <li><i class="bi bi-check-circle-fill"></i> Dashboard with student analytics</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════ CTA ═══════════════════════════ --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-card animate-on-scroll">
            <h2>Ready to Transform Your Learning?</h2>
            <p>Join thousands on EduSmart and experience a smarter way to learn and teach. It's completely free to get started.</p>
            <div class="cta-actions">
                <a href="{{ route('register') }}" class="btn-hero-primary" id="cta-signup-btn">
                    Create Your Free Account <i class="bi bi-arrow-right-circle-fill"></i>
                </a>
            </div>
            <p style="margin-top: 1rem; margin-bottom: 0; font-size: 0.85rem; color: rgba(165, 180, 252, 0.5); position: relative; z-index: 1;">
                Already have an account? <a href="{{ route('login') }}" style="color: #a5b4fc; text-decoration: underline; text-underline-offset: 3px;">Sign in here</a>
            </p>
        </div>
    </div>
</section>

{{-- ═══════════════════════════ FOOTER ═══════════════════════════ --}}
<footer class="landing-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="footer-brand">
                    <h5><i class="bi bi-mortarboard-fill me-2" style="color: #818cf8;"></i>EduSmart</h5>
                    <p>A smart education web platform designed to bridge the gap between students and educators through technology.</p>
                </div>
            </div>
            <div class="col-6 col-lg-2 offset-lg-2">
                <div class="footer-links">
                    <h6>Platform</h6>
                    <a href="#features">Features</a>
                    <a href="#roles">Who It's For</a>
                    <a href="{{ route('register') }}">Create Account</a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-links">
                    <h6>Features</h6>
                    <a href="#features">Quizzes</a>
                    <a href="#features">Live Classes</a>
                    <a href="#features">Doubt Forum</a>
                    <a href="#features">Progress</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} EduSmart. Smart Education Web Platform. All rights reserved.
        </div>
    </div>
</footer>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* ─── Navbar scroll effect ─── */
        const nav = document.getElementById('landingNav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 50);
        });

        /* ─── Floating particles ─── */
        const particlesContainer = document.getElementById('heroParticles');
        for (let i = 0; i < 30; i++) {
            const span = document.createElement('span');
            span.style.left = Math.random() * 100 + '%';
            span.style.width = span.style.height = (Math.random() * 4 + 2) + 'px';
            span.style.animationDuration = (Math.random() * 15 + 10) + 's';
            span.style.animationDelay = (Math.random() * 10) + 's';
            span.style.opacity = Math.random() * 0.5 + 0.15;
            particlesContainer.appendChild(span);
        }

        /* ─── Scroll-triggered animations ─── */
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

        /* ─── Smooth anchor scrolling ─── */
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
</script>
@endsection
