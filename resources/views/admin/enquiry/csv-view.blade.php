@extends('admin.layout.main')
@section('title', 'Leads Sheet | ')
@section('content')
    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-12" style="min-width: 0;">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 pt-2">
                            <h5 class="card-title mb-0 p-0">Leads Sheet (Contact Us &amp; Career)</h5>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('enquiries.index') }}" class="btn btn-sm btn-secondary">
                                    <i class="ri-arrow-left-line me-1"></i> Back to Enquiries
                                </a>
                                <a href="{{ route('enquiries.exportCsv', ['download' => 'xlsx']) }}" class="btn btn-sm btn-success">
                                    <i class="ri-file-excel-2-line me-1"></i> Download Excel (.xlsx)
                                </a>
                                <a href="{{ route('enquiries.exportCsv', ['download' => 'csv', 'type' => 'all']) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="ri-download-2-line me-1"></i> Download All CSV
                                </a>
                            </div>
                        </div>

                        <ul class="nav nav-tabs mb-3" id="leadsSheetTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">
                                    Contact Us <span class="badge bg-info text-dark ms-1">{{ count($contactRows) }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-career-btn" data-bs-toggle="tab" data-bs-target="#tab-career" type="button" role="tab">
                                    Career <span class="badge bg-primary ms-1">{{ count($careerRows) }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-all-btn" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab">
                                    All Leads <span class="badge bg-secondary ms-1">{{ count($allRows) }}</span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="leadsSheetTabContent">
                            @foreach ([
                                'contact' => ['label' => 'Contact Us', 'headers' => $contactHeaders, 'rows' => $contactRows, 'active' => true],
                                'career' => ['label' => 'Career', 'headers' => $careerHeaders, 'rows' => $careerRows, 'active' => false],
                                'all' => ['label' => 'All Leads', 'headers' => $headers, 'rows' => $allRows, 'active' => false],
                            ] as $key => $tab)
                                <div class="tab-pane fade {{ $tab['active'] ? 'show active' : '' }}" id="tab-{{ $key }}" role="tabpanel">
                                    <div class="d-flex justify-content-end mb-2">
                                        <a href="{{ route('enquiries.exportCsv', ['download' => 'csv', 'type' => $key]) }}" class="btn btn-sm btn-outline-success">
                                            <i class="ri-download-2-line me-1"></i> Download {{ $tab['label'] }} CSV
                                        </a>
                                    </div>
                                    <div style="min-width: 0; overflow-x: auto;">
                                        <table class="table table-bordered table-striped table-hover align-middle mb-0" style="font-size: 13px; white-space: nowrap;">
                                            <thead class="table-dark">
                                                <tr>
                                                    @foreach ($tab['headers'] as $header)
                                                        <th>{{ $header }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($tab['rows'] as $row)
                                                    <tr>
                                                        @foreach ($row as $index => $cell)
                                                            @php $headerName = $tab['headers'][$index] ?? ''; @endphp
                                                            <td style="{{ in_array($headerName, ['Message', 'Message / Cover Letter', 'Experience Details', 'Skills']) ? 'white-space: normal; min-width: 220px; max-width: 320px;' : '' }}">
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
                                                        <td colspan="{{ count($tab['headers']) ?: 1 }}" class="text-center text-muted py-4">No {{ $tab['label'] }} leads found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
