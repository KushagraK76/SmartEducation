@extends('layouts.student')

@section('page-title', 'Manage My Subjects')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2>Manage My Subjects</h2>
            <p class="text-secondary small mb-0">Select the subjects you want to enroll in. This determines the quizzes, online classes, and educators you can access.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 1rem;">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;"><i class="bi bi-book text-edu-teal me-2"></i>Available Subjects</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllSubjects(true)">
                            <i class="bi bi-check-all me-1"></i> Select All
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-light border text-dark" onclick="toggleAllSubjects(false)">
                            <i class="bi bi-x me-1"></i> Deselect All
                        </button>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 p-3 mb-4" style="border-radius: 0.5rem; background: #FEF2F2; color: #991B1B;">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li class="small fw-semibold">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('student.subjects.update') }}" method="POST" id="subjects-form">
                        @csrf
                        <div class="row g-3">
                            @foreach($subjects as $subject)
                                @php
                                    $isEnrolled = in_array($subject->id, $enrolledSubjectIds);
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <label class="subject-card border p-3 rounded-3 d-flex align-items-center justify-content-between cursor-pointer w-100 {{ $isEnrolled ? 'border-teal bg-teal-light-bg' : 'bg-light border-light-subtle' }}" style="transition: all 0.2s; border-width: 2px !important; margin: 0;">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="subject-icon-wrapper rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(30, 27, 75, 0.08); color: var(--edu-primary);">
                                                <i class="bi bi-journal-text fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark" style="font-size: 0.92rem;">{{ $subject->name }}</div>
                                                <div class="text-secondary" style="font-size: 0.75rem;">
                                                    {{ $isEnrolled ? 'Currently Enrolled' : 'Not Enrolled' }}
                                                </div>
                                            </div>
                                        </div>
                                        <input type="checkbox" name="subjects[]" value="{{ $subject->id }}" id="subject_{{ $subject->id }}" class="form-check-input subject-checkbox" {{ $isEnrolled ? 'checked' : '' }} onchange="onCheckboxChange(this)">
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                            <button type="submit" class="btn btn-student-primary">
                                <i class="bi bi-save me-1"></i> Save Subject Preferences
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Info Panel --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 1rem; background: var(--edu-primary); color: #fff;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2" style="font-size: 1.1rem; color: #fff;">
                        <i class="bi bi-info-circle-fill"></i>
                        Why enroll in all subjects?
                    </h5>
                    <p class="small text-white-50 leading-relaxed mb-3">
                        Enrolling in a subject connects you instantly to the full scope of our digital learning environment:
                    </p>
                    <ul class="small text-white-50 ps-3 mb-0 d-flex flex-column gap-2">
                        <li>
                            <strong class="text-white">All Teachers:</strong> Interact with and ask doubt questions to all educators specialized in those subjects.
                        </li>
                        <li>
                            <strong class="text-white">All Quizzes:</strong> Receive assessments and study tests assigned by educators for these subjects.
                        </li>
                        <li>
                            <strong class="text-white">All Live Classes:</strong> Attend schedule slots and interactive video lessons hosted for your enrolled fields.
                        </li>
                        <li>
                            <strong class="text-white">Class Notices:</strong> Stay informed with announcement feeds, resource postings, and reminders.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .border-teal { border-color: var(--edu-primary) !important; }
    .bg-teal-light-bg { background-color: var(--edu-primary-light-bg) !important; }
    .subject-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
    }
    .subject-card {
        user-select: none;
    }
</style>

<script>
    function toggleAllSubjects(select) {
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = select;
            // Trigger background styling updates
            onCheckboxChange(cb);
        });
    }

    function onCheckboxChange(checkbox) {
        const card = checkbox.closest('.subject-card');
        const textElement = card.querySelector('.text-secondary');
        if (checkbox.checked) {
            card.classList.remove('bg-light', 'border-light-subtle');
            card.classList.add('border-teal', 'bg-teal-light-bg');
            if (textElement) textElement.textContent = 'Currently Enrolled';
        } else {
            card.classList.remove('border-teal', 'bg-teal-light-bg');
            card.classList.add('bg-light', 'border-light-subtle');
            if (textElement) textElement.textContent = 'Not Enrolled';
        }
    }
</script>
@endsection
