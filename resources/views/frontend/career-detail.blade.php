@extends('frontend.partial.app')

@push('styles')
    <style>
        .career-detail-section {
            padding: 70px 0;
            background: #f8f9fc;
        }

        .career-overview-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 35px rgba(17, 24, 39, 0.06);
        }

        .career-meta-pill {
            display: inline-block;
            background: #f3f4f6;
            color: #374151;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin: 0 8px 8px 0;
        }
    </style>
@endpush

@section('content')
    <section class="career-detail-section">
        <div class="container">
            <div class="mb-4">
                <a href="{{ route('career.index') }}" class="text-decoration-none text-violet fw-500">
                    &larr; Back to All Open Positions
                </a>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <div class="career-overview-card">
                        @if ($job->department)
                            <span class="badge bg-primary mb-2">{{ $job->department }}</span>
                        @endif
                        <h1 class="fs-28 fw-700 text-blue mb-3">{{ $job->title }}</h1>

                        <div class="mb-4">
                            @if ($job->location)
                                <span class="career-meta-pill"><strong>Location:</strong> {{ $job->location }}</span>
                            @endif
                            @if ($job->employment_type)
                                <span class="career-meta-pill"><strong>Type:</strong> {{ $job->employment_type }}</span>
                            @endif
                            @if ($job->experience_required)
                                <span class="career-meta-pill"><strong>Experience:</strong> {{ $job->experience_required }}</span>
                            @endif
                            @if ($job->salary_range)
                                <span class="career-meta-pill"><strong>Salary:</strong> {{ $job->salary_range }}</span>
                            @endif
                        </div>

                        @if ($job->description)
                            <div class="mb-4">
                                <h5 class="fw-600 text-dark mb-2">Job Description</h5>
                                <div class="text-muted fs-15" style="white-space: pre-line;">{!! nl2br(e($job->description)) !!}</div>
                            </div>
                        @endif

                        @if ($job->requirements)
                            <div>
                                <h5 class="fw-600 text-dark mb-2">Requirements</h5>
                                <div class="text-muted fs-15" style="white-space: pre-line;">{!! nl2br(e($job->requirements)) !!}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-7">
                    @include('frontend.partial.career-form', ['job' => $job])
                </div>
            </div>
        </div>
    </section>
@endsection
