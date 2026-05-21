@props([
    'icon' => 'bi-bar-chart',
    'label' => 'Label',
    'value' => '0',
    'color' => 'indigo'
])

@php
    // Map semantic color keys to CSS variable properties and backgrounds
    $colorMap = [
        'indigo' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ],
        'teal' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ],
        'amber' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ],
        'red' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ],
        'violet' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ],
        'green' => [
            'color' => 'var(--edu-primary)',
            'bg' => 'var(--edu-primary)'
        ]
    ];

    // Backward compatibility: map legacy hex values to semantic keys
    $hexToKey = [
        '#1E1B4B' => 'indigo',
        '#F59E0B' => 'amber',
        '#EF4444' => 'red',
        '#8B5CF6' => 'violet',
        '#10B981' => 'green',
    ];

    $key = $hexToKey[strtoupper($color)] ?? $color;
    $mapped = $colorMap[$key] ?? [
        'color' => $color,
        'bg' => 'rgba(0, 0, 0, 0.03)'
    ];
    $textColor = $mapped['color'];
    $bgColor = $mapped['bg'];
@endphp

<div class="stats-card" style="--card-accent: {{ $textColor }};">
    <div class="d-flex align-items-start justify-content-between">
        <div>
            <div class="stats-value">{{ $value }}</div>
            <div class="stats-label">{{ $label }}</div>
        </div>
        <div class="stats-icon" style="background: {{ $bgColor }}; color: #fff; box-shadow: 0 10px 22px rgba(15,23,42,.16);">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
