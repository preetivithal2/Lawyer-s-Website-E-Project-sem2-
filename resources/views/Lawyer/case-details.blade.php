@extends('Lawyer.layout')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="bg-secondary rounded p-4 border border-dark">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="text-white mb-1">Case Details</h4>
                            <p class="text-muted small mb-0">A short summary of selected case for quick review.</p>
                        </div>
                        <a href="{{ route('Lawyer.dashboard') }}" class="btn btn-sm btn-outline-primary">Back to Dashboard</a>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="bg-dark rounded p-3">
                                <h6 class="text-white small mb-2">Case Type</h6>
                                <p class="text-primary fw-bold">{{ $case->case_type }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="bg-dark rounded p-3">
                                <h6 class="text-white small mb-2">Status</h6>
                                <p class="badge {{ $case->status == 'pending' ? 'bg-warning text-dark' : ($case->status == 'active' ? 'bg-success text-white' : 'bg-danger text-white') }}">{{ ucfirst($case->status) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="bg-dark rounded p-3">
                                <h6 class="text-white small mb-2">Client</h6>
                                <p class="text-white-50">{{ $case->client->name ?? $case->full_name }}</p>
                                <p class="text-muted small">{{ $case->client->email ?? '' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="bg-dark rounded p-3">
                                <h6 class="text-white small mb-2">Lawyer Assigned</h6>
                                <p class="text-white-50">{{ $case->lawyer->name ?? 'Unassigned' }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-dark rounded p-3">
                                <h6 class="text-white small mb-2">Case Details</h6>
                                <p class="text-white-50">{{ $case->case_details }}</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                @if($case->status == 'pending')
                                    <form action="{{ route('Lawyer.cases.approve', $case->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Approve</button>
                                    </form>
                                    <form action="{{ route('Lawyer.cases.reject', $case->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-danger btn-sm">Reject</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection