@extends('admin.layout')

@section('content')
    <!-- Appointment Management Header Start -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4 mb-4">
            <div class="col-12">
                <h3 class="text-white" style="font-family: 'Playfair Display', serif;">Appointment Management Dashboard</h3>
                <p class="text-muted small">Coordinate and monitor client-lawyer legal consultations.</p>
            </div>
        </div>

        <!-- Appointment Booking Form (New Feature) -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="bg-secondary rounded p-4 shadow border border-dark">
                    <h5 class="mb-4 text-primary"><i class="fa fa-calendar-plus me-2"></i>Admin: Book & Assign New Appointment</h5>
                    <form action="{{ route('admin.appointments.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label text-muted small fw-bold">Select Client</label>
                                <select class="form-select bg-dark border-0 text-white" name="client_id" required>
                                    <option selected disabled>Choose Client...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label text-muted small fw-bold">Assign to Lawyer</label>
                                <select class="form-select bg-dark border-0 text-white" name="lawyer_id" required>
                                    <option selected disabled>Choose Lawyer...</option>
                                    @foreach($lawyers as $lawyer)
                                        <option value="{{ $lawyer->id }}">{{ $lawyer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label text-muted small fw-bold">Date</label>
                                <input type="date" class="form-control" name="appointment_date" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label text-muted small fw-bold">Time</label>
                                <input type="time" class="form-control" name="appointment_time" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-2">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">
                                <i class="fa fa-paper-plane me-2"></i>ORCHESTRATE APPOINTMENT
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Top Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-alt fa-3x text-primary"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">All Appointments</p>
                        <h4 class="mb-0 text-white">{{ number_format($countAll) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-check fa-3x text-success"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Approved</p>
                        <h4 class="mb-0 text-white">{{ number_format($countApproved) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4 border border-dark appointment-card">
                    <i class="fa fa-calendar-times fa-3x text-danger"></i>
                    <div class="ms-3 text-end">
                        <p class="mb-2 text-muted small fw-bold text-uppercase">Rejected/Cancelled</p>
                        <h4 class="mb-0 text-white">{{ number_format($countCancelled) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: All Appointments -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Appointments Master List (From Database)</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Phone/Email</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allAppointments as $apt)
                            <tr>
                                <td class="text-primary fw-bold small">#APT-{{ $apt->id }}</td>
                                <td class="small text-white">{{ $apt->client_name }}</td>
                                <td class="small text-muted">{{ $apt->client_email }}</td>
                                <td class="small text-muted">
                                    {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }} | 
                                    {{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}
                                </td>
                                <td>
                                    @php $status = strtolower($apt->status); @endphp
                                    @if($status == 'approved' || $status == 'confirmed' || $status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success px-3">Approved</span>
                                    @elseif($status == 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning px-3">Pending</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3">{{ ucfirst($apt->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No appointments found in database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Approved Appointments -->
        <div class="bg-secondary rounded p-4 mb-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Upcoming Confirmed Consultations</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-primary small text-uppercase fw-bold">
                            <th>Client</th>
                            <th>Lawyer (Assigned)</th>
                            <th>Scheduled Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($confirmedConsultations as $apt)
                            <tr>
                                <td class="small text-white">{{ $apt->client_name }}</td>
                                <td class="small text-muted">{{ $apt->lawyer->name ?? 'Unassigned' }}</td>
                                <td class="small text-muted">
                                    {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }} | 
                                    {{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}
                                </td>
                                <td><span class="badge bg-success-subtle text-success border border-success px-4 p-2">SCHEDULED</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No confirmed consultations.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Cancelled Appointments -->
        <div class="bg-secondary rounded p-4 border border-dark">
            <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">Consultation Cancellation Logs</h5>
            <div class="table-responsive">
                <table class="table text-start align-middle table-dark table-hover mb-0 luxury-table">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Client</th>
                            <th>Date updated</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cancelledLogs as $apt)
                            <tr>
                                <td class="small text-white">{{ $apt->client_name }}</td>
                                <td class="small text-muted">{{ $apt->updated_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-danger-subtle text-danger border border-danger p-1">{{ strtoupper($apt->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No cancellation logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border border-primary text-center p-4">
                <div class="modal-body">
                    <i class="fa fa-check-circle fa-4x text-primary mb-3"></i>
                    <h4 class="text-white">Action Successful!</h4>
                    <p class="text-muted">{{ session('success') }}</p>
                    <button type="button" class="btn btn-primary px-4 mt-3" data-bs-dismiss="modal">Excellent</button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                myModal.show();
            });
        </script>
    @endif

    <style>
        .appointment-card { transition: all 0.3s ease-in-out; }
        .appointment-card:hover { transform: translateY(-5px); border-color: var(--primary) !important; box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4); }
        .luxury-table tbody tr:hover { background-color: rgba(212, 175, 55, 0.05) !important; }
        .bg-success-subtle { background: rgba(25, 135, 84, 0.1); }
        .bg-warning-subtle { background: rgba(255, 193, 7, 0.1); }
        .bg-danger-subtle { background: rgba(220, 53, 69, 0.1); }
    </style>
@endsection
