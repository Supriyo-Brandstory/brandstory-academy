@extends('admin.layout.main')
@section('title', 'Job Postings | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12" style="min-width: 0;">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 pt-2">
                            <h5 class="card-title mb-0 p-0">Job Postings</h5>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('admin.careers.applications') }}" class="btn btn-sm btn-secondary">
                                    <i class="ri-arrow-left-line me-1"></i> View Applications
                                </a>
                                <a href="{{ route('careers.create') }}" class="btn btn-sm btn-primary">
                                    <i class="ri-add-line me-1"></i> Post New Job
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
                                        <th>Title</th>
                                        <th>Department</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Applications</th>
                                        <th>Status</th>
                                        <th>Order</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $startIndex = ($jobs->currentPage() - 1) * $jobs->perPage() + 1; @endphp
                                    @forelse ($jobs as $job)
                                        <tr>
                                            <td>{{ $startIndex++ }}</td>
                                            <td>
                                                <a href="{{ route('career.show', $job->slug) }}" target="_blank">{{ $job->title }}</a>
                                            </td>
                                            <td>{{ $job->department ?? '-' }}</td>
                                            <td>{{ $job->location ?? '-' }}</td>
                                            <td>{{ $job->employment_type ?? '-' }}</td>
                                            <td><span class="badge bg-info text-dark">{{ $job->applications_count }}</span></td>
                                            <td>
                                                <span class="badge {{ $job->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($job->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $job->sort_order }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('careers.edit', $job->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form method="POST" action="{{ route('careers.destroy', $job->id) }}" class="d-inline-block">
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
                                            <td colspan="9" class="text-center text-muted py-4">No job postings found. Click "Post New Job" to create one.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $jobs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
