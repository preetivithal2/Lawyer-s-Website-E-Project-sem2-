@extends('admin.layout')

@section('content')
    <!-- Case Management Header Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 mb-4">
            <div class="col-12">
                <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Case Management Dashboard</h3>
                <p class="text-muted small">Comprehensive legal docket tracking and portfolio management.</p>
            </div>
        </div>

        <!-- Top Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                    <i class="fa fa-briefcase fa-3x text-primary shadow-sm"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">All Cases</p>
                        <h4 class="mb-0 text-white">{{ number_format($totalCases) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                    <i class="fa fa-handshake fa-3x text-success shadow-sm"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Assigned</p>
                        <h4 class="mb-0 text-white">{{ number_format($assignedCount) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                    <i class="fa fa-hourglass-half fa-3x text-warning shadow-sm"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Pending</p>
                        <h4 class="mb-0 text-white">{{ number_format($pendingCount) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div
                    class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark case-stat-card">
                    <i class="fa fa-check-double fa-3x text-info shadow-sm"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Closed</p>
                        <h4 class="mb-0 text-white">{{ number_format($closedCount) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: All Cases Master Table -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Master Case Docket</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Case ID</th>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Assigned Lawyer</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allCases as $case)
                            <tr>
                                <td class="text-primary fw-bold small">#LEX-{{ str_pad($case->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="small text-white">{{ $case->full_name }}</td>
                                <td class="small">{{ $case->case_type }}</td>
                                <td class="small">{{ $case->lawyer->name ?? 'Not Assigned' }}</td>
                                <td>
                                    @if($case->status == 'active')
                                        <span
                                            class="badge bg-success-subtle text-success border border-success px-3 text-uppercase">Active</span>
                                    @elseif($case->status == 'pending')
                                        <span
                                            class="badge bg-warning-subtle text-warning border border-warning px-3 text-uppercase">Pending</span>
                                    @elseif($case->status == 'rejected')
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger px-3 text-uppercase">Rejected</span>
                                    @else
                                        <span
                                            class="badge bg-secondary-subtle text-muted border border-secondary px-3 text-uppercase">{{ $case->status }}</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $case->created_at->format('Y-m-d') }}</td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye me-1"></i>View</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No cases found in the database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Assigned Cases -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Assigned Portfolio Tracking</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Case ID</th>
                            <th>Client</th>
                            <th>Lawyer Name</th>
                            <th>Start Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignedCases as $case)
                            <tr>
                                <td class="text-primary fw-bold small">#LEX-{{ str_pad($case->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="small text-white">{{ $case->full_name }}</td>
                                <td class="small">{{ $case->lawyer->name ?? 'N/A' }}</td>
                                <td class="small text-muted">{{ $case->updated_at->format('Y-m-d') }}</td>
                                <td><span
                                        class="badge bg-success-subtle text-success border border-success p-1 text-uppercase">Active</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No assigned cases at this time.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Pending Cases -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Pending Assignment Queue</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Case ID</th>
                            <th>Client Name</th>
                            <th>Case Type</th>
                            <th>Submission Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingCases as $case)
                            <tr>
                                <td class="text-primary fw-bold small">#LEX-{{ str_pad($case->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="small text-white">{{ $case->full_name }}</td>
                                <td class="small">{{ $case->case_type }}</td>
                                <td class="small text-muted">{{ $case->created_at->format('Y-m-d') }}</td>
                                <td><span
                                        class="badge bg-warning-subtle text-warning border border-warning p-1 text-uppercase">Pending</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No pending assignments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 4: Closed Cases Archive -->
        <div class="bg-secondary rounded p-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Closed Case Archives</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Case ID</th>
                            <th>Client</th>
                            <th>Lawyer Name</th>
                            <th>Closed Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($closedCases as $case)
                            <tr>
                                <td class="text-primary fw-bold small">#LEX-{{ str_pad($case->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="small text-white">{{ $case->full_name }}</td>
                                <td class="small">{{ $case->lawyer->name ?? 'N/A' }}</td>
                                <td class="small text-muted">{{ $case->updated_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($case->status == 'rejected')
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger p-1 text-uppercase">Rejected</span>
                                    @else
                                        <span
                                            class="badge bg-secondary-subtle text-muted border border-secondary p-1 text-uppercase">Closed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No archived cases.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .case-stat-card {
            transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
            cursor: default;
        }

        .case-stat-card:hover {
            transform: scale(1.03);
            border-color: var(--primary) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        .luxury-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.05) !important;
        }

        .bg-success-subtle {
            background: rgba(25, 135, 84, 0.1);
        }

        .bg-warning-subtle {
            background: rgba(255, 193, 7, 0.1);
        }

        .bg-secondary-subtle {
            background: rgba(108, 117, 125, 0.1);
        }

        .progress-bar {
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
        }
    </style>
@endsection