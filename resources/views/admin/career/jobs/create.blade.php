@extends('admin.layout.main')
@section('title', 'Post New Job | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 pt-2">
                            <h5 class="card-title mb-0 p-0">Post New Job</h5>
                            <a href="{{ route('careers.index') }}" class="btn btn-sm btn-secondary">Back to Jobs</a>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('careers.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Job Title *</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Slug (optional, auto-generated if empty)</label>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Department</label>
                                    <input type="text" name="department" class="form-control" value="{{ old('department') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" value="{{ old('location', 'Bengaluru') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Employment Type</label>
                                    <input type="text" name="employment_type" class="form-control" value="{{ old('employment_type', 'Full-time') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Experience Required</label>
                                    <input type="text" name="experience_required" class="form-control" value="{{ old('experience_required') }}" placeholder="e.g. 2-4 Years">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Salary Range</label>
                                    <input type="text" name="salary_range" class="form-control" value="{{ old('salary_range') }}" placeholder="e.g. ₹4L - ₹7L">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Status *</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Job Description</label>
                                    <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Requirements</label>
                                    <textarea name="requirements" class="form-control" rows="5">{{ old('requirements') }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">Create Job Posting</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
