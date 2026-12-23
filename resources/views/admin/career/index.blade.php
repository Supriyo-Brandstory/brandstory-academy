@extends('admin.layout.main')
@section('title', 'Career Manager | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12" style="min-width: 0;">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 pt-2">
                            <h5 class="card-title mb-0 p-0">Career Applications</h5>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('careers.index') }}" class="btn btn-sm btn-warning">
                                    <i class="ri-briefcase-line me-1"></i> Manage Job Postings
                                </a>
                                <a href="{{ route('career.index') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="ri-external-link-line me-1"></i> View Career Page
                                </a>
                                <a href="{{ route('enquiries.exportCsv') }}" class="btn btn-sm btn-primary">
                                    <i class="ri-table-line me-1"></i> View Leads Sheet
                                </a>
                                <a href="{{ route('enquiries.exportCsv', ['download' => 'xlsx']) }}" class="btn btn-sm btn-success">
                                    <i class="ri-file-excel-2-line me-1"></i> Download Excel (.xlsx)
                                </a>
                            </div>
                        </div>

                        @if (Session::has('msg'))
                            <p id="flash-message" class="alert alert-info">{{ Session::get('msg') }}</p>
                        @endif

                        <div style="min-width: 0; overflow-x: auto;">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Applied For</th>
                                        <th>Experience</th>
                                        <th>Monday CRM</th>
                                        <th>Resume</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $startIndex = ($applications->currentPage() - 1) * $applications->perPage() + 1; @endphp
                                    @forelse ($applications as $app)
                                        @php
                                            $expSummary = trim(
                                                ($app->experience_years !== null ? $app->experience_years . ' yrs ' : '')
                                                . ($app->experience_months !== null ? $app->experience_months . ' mos' : '')
                                            ) ?: ($app->experience ?? '-');
                                        @endphp
                                        <tr>
                                            <td>{{ $startIndex++ }}</td>
                                            <td>{{ $app->full_name }}</td>
                                            <td>{{ $app->email }}</td>
                                            <td>{{ trim($app->phone_country_code . ' ' . $app->phone) }}</td>
                                            <td>{{ $app->job->title ?? ($app->position ?? 'General Application') }}</td>
                                            <td>{{ $expSummary }}</td>
                                            <td>
                                                @if ($app->monday_item_id)
                                                    <span class="badge bg-success">Synced #{{ $app->monday_item_id }}</span>
                                                @else
                                                    <span class="badge bg-secondary">Not Synced</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($app->resume_path)
                                                    <a href="{{ route('admin.careers.download', ['id' => $app->id, 'type' => 'resume']) }}" class="btn btn-sm btn-outline-secondary">
                                                        <i class="ri-file-download-line"></i> Resume
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap">
                                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                    data-bs-target="#careerModal{{ $app->id }}" title="View Details">
                                                    <i class="ri-eye-fill"></i>
                                                </button>
                                                <form method="POST" action="{{ route('admin.careers.applications.destroy', $app->id) }}" class="d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger show_confirm" title="Delete">
                                                        <i class="ri-delete-bin-2-fill"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">No career applications found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $applications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    @foreach ($applications as $app)
        <div class="modal fade" id="careerModal{{ $app->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Career Application - {{ $app->full_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Full Name:</strong> {{ $app->full_name }}</p>
                        <p><strong>Applied For:</strong> {{ $app->job->title ?? ($app->position ?? 'General Application') }}</p>
                        <p><strong>Email:</strong> {{ $app->email }}</p>
                        <p><strong>Mobile Phone:</strong> {{ trim($app->phone_country_code . ' ' . $app->phone) }} ({{ $app->phone_country_iso ?? 'IN' }})</p>
                        <p><strong>Gender:</strong> {{ $app->gender ?? '-' }}</p>
                        <p><strong>Nationality:</strong> {{ $app->nationality ?? '-' }} {{ $app->nationality_code ? '(' . $app->nationality_code . ')' : '' }}</p>
                        <p><strong>Date of Birth:</strong> {{ $app->date_of_birth ? $app->date_of_birth->format('d M Y') : '-' }}</p>
                        <p><strong>Experience:</strong> {{ $app->experience_years ?? 0 }} Years, {{ $app->experience_months ?? 0 }} Months</p>
                        <p><strong>Current Salary (INR):</strong> {{ $app->current_salary !== null ? number_format((float) $app->current_salary, 2) : '-' }}</p>
                        <p><strong>Expected Salary (INR):</strong> {{ $app->expected_salary !== null ? number_format((float) $app->expected_salary, 2) : '-' }}</p>
                        <p><strong>Available To Join (days):</strong> {{ $app->available_to_join_days ?? '-' }}</p>
                        <p><strong>Current Location:</strong> {{ $app->current_location ?? '-' }}</p>
                        <p><strong>Monday CRM:</strong>
                            @if ($app->monday_item_id)
                                <span class="badge bg-success">Synced #{{ $app->monday_item_id }}</span>
                            @else
                                <span class="badge bg-secondary">Not Synced</span>
                            @endif
                        </p>
                        <p><strong>Experience Details:</strong><br>{{ $app->experience_details ?: '-' }}</p>
                        <p><strong>Education Details:</strong><br>{{ $app->education_details ?: '-' }}</p>
                        <p><strong>Skills:</strong><br>{{ $app->skills ?: '-' }}</p>
                        <div class="d-flex gap-2 mt-3">
                            @if ($app->resume_path)
                                <a href="{{ route('admin.careers.download', ['id' => $app->id, 'type' => 'resume']) }}" class="btn btn-sm btn-primary">
                                    <i class="ri-download-2-line me-1"></i> Download Resume
                                </a>
                            @endif
                            @if ($app->additional_documents_path)
                                <a href="{{ route('admin.careers.download', ['id' => $app->id, 'type' => 'additional']) }}" class="btn btn-sm btn-secondary">
                                    <i class="ri-download-2-line me-1"></i> Download Additional Docs
                                </a>
                            @endif
                        </div>
                        <p class="mt-3 mb-0"><strong>Submitted At:</strong> {{ $app->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
