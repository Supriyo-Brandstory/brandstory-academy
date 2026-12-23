@extends('frontend.partial.app')

@push('styles')
    <style>
        .career-page-section {
            padding: 80px 0;
            background: #f8f9fc;
        }

        .career-job-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(17, 24, 39, 0.05);
            border: 1px solid #eef2f7;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .career-job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(17, 24, 39, 0.09);
        }

        .career-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: #f3e8ff;
            color: #6b21a8;
        }
    </style>
@endpush

@section('content')
    <section class="career-page-section">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="text-violet fw-700 poppins-bold">CAREERS</h1>
                <p class="fs-16 poppins-regular text-muted">
                    Join BrandStory Academy and help shape the next generation of digital marketing leaders.
                </p>
            </div>

            @if ($jobs->isNotEmpty())
                <div class="row g-4">
                    @foreach ($jobs as $job)
                        <div class="col-lg-4 col-md-6">
                            <div class="career-job-card">
                                <div>
                                    @if ($job->department)
                                        <span class="career-badge mb-3">{{ $job->department }}</span>
                                    @endif
                                    <h3 class="fs-20 fw-600 text-blue mb-2">{{ $job->title }}</h3>
                                    <div class="text-muted fs-14 mb-3">
                                        @if ($job->location)
                                            <div><strong>Location:</strong> {{ $job->location }}</div>
                                        @endif
                                        @if ($job->employment_type)
                                            <div><strong>Type:</strong> {{ $job->employment_type }}</div>
                                        @endif
                                        @if ($job->experience_required)
                                            <div><strong>Experience:</strong> {{ $job->experience_required }}</div>
                                        @endif
                                        @if ($job->salary_range)
                                            <div><strong>Salary:</strong> {{ $job->salary_range }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="pt-2">
                                    <a href="{{ route('career.show', $job->slug) }}" class="btn bg-violet text-white w-100">
                                        View Details &amp; Apply
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mx-auto" style="max-width: 920px;">
                    @include('frontend.partial.career-form')
                </div>
            @endif
        </div>
    </section>
@endsection
