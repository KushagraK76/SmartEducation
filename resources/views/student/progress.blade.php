@extends('layouts.student')

@section('page-title', 'My Academic Progress')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>My Progress</h2>
            <p class="text-secondary small mb-0">Track your performance and analytics across quizzes and subjects.</p>
        </div>
    </div>

    {{-- Chart.js Visualizations --}}
    <div class="row g-4 mb-4">
        {{-- Quiz Score History Line Chart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;"><i class="bi bi-graph-up text-edu-teal me-1"></i> Quiz Score History (%)</h5>
                </div>
                <div class="card-body p-3">
                    <div style="position: relative; height: 320px; width: 100%;">
                        <canvas id="scoreHistoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Subject Average Radar/Bar Chart --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 0.75rem;">
                <div class="card-header bg-white border-bottom-0 pt-3 px-3">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;"><i class="bi bi-bar-chart-steps text-edu-teal me-1"></i> Subject Performance</h5>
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
    <div class="card border-0 shadow-sm" style="border-radius: 0.75rem;">
        <div class="card-header bg-white border-bottom-0 pt-3 px-3">
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Recent Quiz Submissions</h5>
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
                                    <span class="badge {{ $passed ? 'bg-success' : 'bg-danger' }}">{{ $pct }}%</span>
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
                                <td colspan="6" class="text-center py-4 text-muted small">No quiz submissions yet. Start attempting quizzes to view logs!</td>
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
