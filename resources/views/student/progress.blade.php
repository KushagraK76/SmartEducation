@extends('layouts.student')

@section('page-title', 'My Academic Progress')

@section('styles')
<style>
    .progress-header {
        background: linear-gradient(135deg, #1E1B4B 0%, #4338CA 50%, #6366F1 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(30, 27, 75, 0.25);
        margin-bottom: 1.5rem;
    }
    .progress-header::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -15%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .progress-header h2 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
        letter-spacing: -0.02em;
    }
    .progress-header p {
        opacity: 0.8;
        font-size: 0.9rem;
        margin: 0;
    }

    .chart-card .card-header {
        background: #fff;
        border-bottom: 1px solid #F1F5F9;
        position: relative;
        padding-left: 1.5rem;
    }
    .chart-card .card-header::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 55%;
        border-radius: 0 4px 4px 0;
        background: linear-gradient(180deg, #6366F1, #4F46E5);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-in {
        animation: fadeInUp 0.45s ease forwards;
        opacity: 0;
    }
    .animate-in:nth-child(1) { animation-delay: 0.05s; }
    .animate-in:nth-child(2) { animation-delay: 0.12s; }
    .animate-in:nth-child(3) { animation-delay: 0.19s; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="progress-header animate-in">
        <div style="position: relative; z-index: 1;">
            <h2>📊 My Progress</h2>
            <p>Track your performance and analytics across quizzes and subjects.</p>
        </div>
    </div>

    {{-- Chart.js Visualizations --}}
    <div class="row g-4 mb-4">
        {{-- Quiz Score History Line Chart --}}
        <div class="col-lg-8 animate-in">
            <div class="card chart-card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                <div class="card-header border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">📈 Quiz Score History (%)</h5>
                </div>
                <div class="card-body p-3">
                    <div style="position: relative; height: 320px; width: 100%;">
                        <canvas id="scoreHistoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Subject Average Radar/Bar Chart --}}
        <div class="col-lg-4 animate-in">
            <div class="card chart-card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                <div class="card-header border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">📊 Subject Performance</h5>
                </div>
                <div class="card-body p-3">
                    <div style="position: relative; height: 320px; width: 100%;">
                        <canvas id="subjectPerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Attempts History Table --}}
    <div class="card chart-card border-0 shadow-sm animate-in" style="border-radius: 1rem;">
        <div class="card-header border-bottom-0 pt-3 px-3">
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">📝 Recent Quiz Submissions</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">Quiz Title</th>
                            <th class="py-3">Subject</th>
                            <th class="py-3 text-center">Score obtained</th>
                            <th class="py-3 text-center">Percentage</th>
                            <th class="py-3">Submission Date</th>
                            <th class="px-4 py-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $attempt)
                            @php
                                $totalMarks = $attempt->quiz->questions->sum('marks');
                                $pct = $totalMarks > 0 ? round(($attempt->score / $totalMarks) * 100) : 0;
                                $passed = $pct >= 40;
                            @endphp
                            <tr>
                                <td class="px-4 fw-semibold text-dark">{{ $attempt->quiz->title }}</td>
                                <td>
                                    <span class="badge bg-light text-secondary border">
                                        {{ $attempt->quiz->subject ? $attempt->quiz->subject->name : 'N/A' }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold">{{ $attempt->score }} / {{ $totalMarks }}</td>
                                <td class="text-center">
                                    <span class="badge" style="background: {{ $passed ? 'linear-gradient(135deg, #10B981, #059669)' : 'linear-gradient(135deg, #EF4444, #DC2626)' }}; color: #fff; box-shadow: 0 2px 8px {{ $passed ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)' }};">{{ $pct }}%</span>
                                </td>
                                <td class="text-secondary small">{{ $attempt->submitted_at ? $attempt->submitted_at->format('M d, Y h:i A') : 'N/A' }}</td>
                                <td class="px-4 text-end">
                                    <a href="{{ route('student.quizzes.result', [$attempt->quiz_id, $attempt->id]) }}" class="btn btn-sm btn-light border" style="border-radius: 0.4rem;">
                                        <i class="bi bi-eye text-secondary"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem; opacity: 0.4;">📋</div>
                                    <p class="text-muted small mb-0">No quiz submissions yet. Start attempting quizzes to view logs!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Chart scripts --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Data passed from controller
        const quizLabels = @js($quizNames);
        const quizScores = @js($quizScores);

        const subjectLabels = @js($subjectNames);
        const subjectAverages = @js($subjectAverages);

        // Fetch theme colors dynamically from CSS variables
        const style = getComputedStyle(document.documentElement);
        const themePrimary = style.getPropertyValue('--edu-primary').trim() || '#1E1B4B';

        // 1. Line Chart: Score History
        const ctxHistory = document.getElementById('scoreHistoryChart').getContext('2d');
        new Chart(ctxHistory, {
            type: 'line',
            data: {
                labels: quizLabels,
                datasets: [{
                    label: 'Score Percentage',
                    data: quizScores,
                    borderColor: themePrimary,
                    backgroundColor: 'rgba(30, 27, 75, 0.08)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: themePrimary,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        grid: { borderDash: [5, 5] },
                        ticks: { callback: value => value + '%' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // 2. Bar Chart: Subject Performance
        const ctxSubject = document.getElementById('subjectPerformanceChart').getContext('2d');
        new Chart(ctxSubject, {
            type: 'bar',
            data: {
                labels: subjectLabels,
                datasets: [{
                    label: 'Average Score',
                    data: subjectAverages,
                    backgroundColor: 'rgba(30, 27, 75, 0.15)',
                    borderColor: themePrimary,
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        grid: { borderDash: [5, 5] },
                        ticks: { callback: value => value + '%' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
