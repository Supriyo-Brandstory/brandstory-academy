@extends('admin.layout.main')
@section('title', 'All Leads CSV View | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h5 class="card-title mb-0">All Leads (Contact &amp; Career CSV View)</h5>
                            <div class="d-flex gap-2">
                                <a href="{{ route('enquiries.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="ri-arrow-left-line me-1"></i> Back to Enquiries
                                </a>
                                <a href="{{ route('enquiries.exportCsv', ['download' => 1]) }}" class="btn btn-sm btn-success">
                                    <i class="ri-download-2-line me-1"></i> Download CSV
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle" style="font-size: 13px;">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach ($headers as $header)
                                            <th class="text-nowrap">{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        <tr>
                                            @foreach ($row as $index => $cell)
                                                @php $headerName = $headers[$index] ?? ''; @endphp
                                                <td style="max-width: 260px; word-break: break-word;">
                                                    @if ($headerName === 'Lead Type')
                                                        <span class="badge {{ $cell === 'Career' ? 'bg-primary' : 'bg-info text-dark' }}">{{ $cell }}</span>
                                                    @elseif ($headerName === 'Monday CRM Status')
                                                        <span class="badge {{ $cell === 'Synced' ? 'bg-success' : 'bg-secondary' }}">{{ $cell }}</span>
                                                    @elseif ($headerName === 'Page URL' && !empty($cell))
                                                        <a href="{{ $cell }}" target="_blank">{{ $cell }}</a>
                                                    @else
                                                        {{ $cell }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($headers) ?: 1 }}" class="text-center text-muted py-4">No leads found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
