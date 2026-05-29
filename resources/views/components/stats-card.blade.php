@props([
    'icon' => 'bi-bar-chart',
    'label' => 'Label',
    'value' => '0',
    'color' => 'indigo'
])

@php
    $colorMap = [
        'indigo' => [
            'accent' => '#4F46E5',
            'gradient' => 'linear-gradient(135deg, #6366F1, #4F46E5)',
            'shadow' => 'rgba(79, 70, 229, 0.35)',
            'light' => 'rgba(99, 102, 241, 0.08)',
        ],
        'teal' => [
            'accent' => '#0D9488',
            'gradient' => 'linear-gradient(135deg, #14B8A6, #0D9488)',
            'shadow' => 'rgba(13, 148, 136, 0.35)',
            'light' => 'rgba(20, 184, 166, 0.08)',
        ],
        'amber' => [
            'accent' => '#D97706',
            'gradient' => 'linear-gradient(135deg, #F59E0B, #D97706)',
            'shadow' => 'rgba(245, 158, 11, 0.35)',
            'light' => 'rgba(245, 158, 11, 0.08)',
        ],
        'red' => [
            'accent' => '#DC2626',
            'gradient' => 'linear-gradient(135deg, #EF4444, #DC2626)',
            'shadow' => 'rgba(239, 68, 68, 0.35)',
            'light' => 'rgba(239, 68, 68, 0.08)',
        ],
        'violet' => [
            'accent' => '#7C3AED',
            'gradient' => 'linear-gradient(135deg, #8B5CF6, #7C3AED)',
            'shadow' => 'rgba(139, 92, 246, 0.35)',
            'light' => 'rgba(139, 92, 246, 0.08)',
        ],
        'green' => [
            'accent' => '#059669',
            'gradient' => 'linear-gradient(135deg, #10B981, #059669)',
            'shadow' => 'rgba(16, 185, 129, 0.35)',
            'light' => 'rgba(16, 185, 129, 0.08)',
        ],
    ];

    $hexToKey = [
        '#1E1B4B' => 'indigo',
        '#F59E0B' => 'amber',
        '#EF4444' => 'red',
        '#8B5CF6' => 'violet',
        '#10B981' => 'green',
    ];

    $key = $hexToKey[strtoupper($color)] ?? $color;
    $mapped = $colorMap[$key] ?? $colorMap['indigo'];
@endphp

<div class="stats-card" style="--card-accent: {{ $mapped['accent'] }}; background: linear-gradient(135deg, #fff 0%, {{ $mapped['light'] }} 100%);">
    <div class="d-flex align-items-start justify-content-between">
        <div>
            <div class="stats-value" style="background: {{ $mapped['gradient'] }}; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ $value }}</div>
            <div class="stats-label">{{ $label }}</div>
        </div>
        <div class="stats-icon" style="background: {{ $mapped['gradient'] }}; color: #fff; box-shadow: 0 10px 22px {{ $mapped['shadow'] }};">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
