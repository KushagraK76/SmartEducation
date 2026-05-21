{{-- Notice Ticker Component --}}
{{-- Usage: <x-notice-ticker :notices="$notices" /> --}}

@props(['notices' => collect()])

@php
    $shadowColor = 'rgba(30, 27, 75, 0.20)';
    $hoverShadow = 'rgba(30, 27, 75, 0.36)';
@endphp

<div class="notice-ticker" style="
    background: var(--edu-primary);
    color: #fff;
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    height: 44px;
    font-size: 0.88rem;
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px {{ $shadowColor }};
">
    {{-- NOTICE Badge --}}
    <div style="
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        padding: 4px 18px;
        font-weight: 800;
        font-size: 0.75rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
        z-index: 2;
        flex-shrink: 0;
        height: 100%;
        display: flex;
        align-items: center;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        text-shadow: 0 1px 2px rgba(0,0,0,.15);
    ">
        <i class="bi bi-megaphone-fill me-1"></i> NOTICE
    </div>

    {{-- Scrolling Area --}}
    <div style="flex: 1; overflow: hidden; position: relative; height: 100%; display: flex; align-items: center;">
        @if($notices->isEmpty())
            <div style="padding: 0 16px; opacity: 0.85; font-weight: 500;">
                <i class="bi bi-info-circle me-1"></i> No new notices at this time.
            </div>
        @else
            <div class="notice-ticker-track" style="
                display: flex;
                align-items: center;
                white-space: nowrap;
                animation: noticeScroll {{ max(20, $notices->count() * 8) }}s linear infinite;
                padding-left: 100%;
            ">
                @foreach($notices as $notice)
                    <span style="
                        display: inline-flex;
                        align-items: center;
                        padding: 0 28px;
                        white-space: nowrap;
                        font-weight: 500;
                    ">
                        <span style="
                            width: 6px;
                            height: 6px;
                            border-radius: 50%;
                            background: rgba(255, 255, 255, 0.7);
                            display: inline-block;
                            margin-right: 10px;
                            flex-shrink: 0;
                        "></span>
                        {{ $notice->title ?? $notice }}
                        @if(isset($notice->created_at))
                            <span style="opacity: 0.7; margin-left: 8px; font-size: 0.75rem; font-weight: normal;">
                                — {{ $notice->created_at->format('M d') }}
                            </span>
                        @endif
                    </span>
                @endforeach
                {{-- Duplicate for seamless loop --}}
                @foreach($notices as $notice)
                    <span style="
                        display: inline-flex;
                        align-items: center;
                        padding: 0 28px;
                        white-space: nowrap;
                        font-weight: 500;
                    ">
                        <span style="
                            width: 6px;
                            height: 6px;
                            border-radius: 50%;
                            background: rgba(255, 255, 255, 0.7);
                            display: inline-block;
                            margin-right: 10px;
                            flex-shrink: 0;
                        "></span>
                        {{ $notice->title ?? $notice }}
                        @if(isset($notice->created_at))
                            <span style="opacity: 0.7; margin-left: 8px; font-size: 0.75rem; font-weight: normal;">
                                — {{ $notice->created_at->format('M d') }}
                            </span>
                        @endif
                    </span>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Marquee Animation Styles --}}
<style>
    @keyframes noticeScroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .notice-ticker:hover .notice-ticker-track {
        animation-play-state: paused;
    }

    .notice-ticker {
        transition: all var(--transition-smooth);
    }

    .notice-ticker:hover {
        box-shadow: 0 8px 28px {{ $hoverShadow }};
        transform: translateY(-2px);
        filter: brightness(1.05);
    }
</style>
