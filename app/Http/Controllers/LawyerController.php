<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CaseRegistration;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class LawyerController extends Controller
{
    public function index()
    {
        $lawyerId = Auth::id();

        // 1. Stats Cards
        // Active Cases count for this lawyer
        $activeCasesCount = CaseRegistration::where('lawyer_id', $lawyerId)
            ->where('status', 'active')
            ->count();

        // Today's Appointments for this lawyer
        $todayAppointmentsCount = Appointment::where('user_id', $lawyerId)
            ->whereDate('appointment_date', date('Y-m-d'))
            ->count();

        // Pending Case Requests for this lawyer
        $pendingTasksCount = CaseRegistration::where('lawyer_id', $lawyerId)
            ->where('status', 'pending')
            ->count();

        // Total Unique Clients for this lawyer
        $totalClientsCount = CaseRegistration::where('lawyer_id', $lawyerId)
            ->distinct('user_id')
            ->count('user_id');

        // 2. Case Lists - Similar to Admin
        // All cases assigned to this lawyer (active, pending, rejected)
        $allCases = CaseRegistration::with(['client', 'lawyer'])
            ->where('lawyer_id', $lawyerId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Active cases only
        $activeCases = CaseRegistration::with(['client', 'lawyer'])
            ->where('lawyer_id', $lawyerId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        // Pending cases only
        $pendingCases = CaseRegistration::with(['client', 'lawyer'])
            ->where('lawyer_id', $lawyerId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Rejected cases
        $rejectedCases = CaseRegistration::with(['client', 'lawyer'])
            ->where('lawyer_id', $lawyerId)
            ->where('status', 'rejected')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Lawyer.index', compact(
            'activeCasesCount',
            'todayAppointmentsCount',
            'pendingTasksCount',
            'totalClientsCount',
            'allCases',
            'activeCases',
            'pendingCases',
            'rejectedCases'
        ));
    }

    public function showCase($id)
    {
        $case = CaseRegistration::with('client', 'lawyer')->findOrFail($id);
        $lawyerId = Auth::id();

        if ($case->lawyer_id && $case->lawyer_id != $lawyerId && $case->status != 'pending') {
            return redirect()->route('Lawyer.dashboard')->with('error', 'You are not authorized to view this case.');
        }

        return view('Lawyer.case-details', compact('case'));
    }
}
