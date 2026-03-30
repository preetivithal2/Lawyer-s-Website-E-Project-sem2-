<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CaseRegistration;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Stats Cards
        $totalClients = User::where('user_role', '0')->count();
        $totalLawyers = User::where('user_role', '1')->count();
        $activeCases = CaseRegistration::where('status', 'active')->count();
        $pendingRequests = CaseRegistration::where('status', 'pending')->count() + Appointment::where('status', 'pending')->count();

        // 2. Recent Lists
        $recentClients = User::where('user_role', '0')->orderBy('created_at', 'desc')->take(5)->get();
        $recentLawyers = User::where('user_role', '1')->orderBy('created_at', 'desc')->take(5)->get();

        // 3. Chart Data (Last 7 Months)
        $months = [];
        $casesOpened = [];
        $casesResolved = [];

        for ($i = 6; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M');

            $casesOpened[] = CaseRegistration::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $casesResolved[] = CaseRegistration::whereYear('updated_at', $month->year)
                ->whereMonth('updated_at', $month->month)
                ->where('status', 'resolved') // Assuming 'resolved' or 'closed' status exists
                ->count();
        }

        // 4. Case Distribution
        $distribution = [
            'active' => CaseRegistration::where('status', 'active')->count(),
            'pending' => CaseRegistration::where('status', 'pending')->count(),
            'closed' => CaseRegistration::where('status', 'closed')->count() ?? 0,
        ];

        return view('admin.index', compact(
            'totalClients',
            'totalLawyers',
            'activeCases',
            'pendingRequests',
            'recentClients',
            'recentLawyers',
            'months',
            'casesOpened',
            'casesResolved',
            'distribution'
        ));
    }

    public function appointments()
    {
        // 1. Fetch Lists for Dropdowns
        $clients = User::where('user_role', '0')->get();
        $lawyers = User::where('user_role', '1')->get();

        // 2. Fetch All Appointments
        $allAppointments = Appointment::orderBy('appointment_date', 'desc')->get();

        // 3. Stats
        $countAll = Appointment::count();
        $countApproved = Appointment::whereIn('status', ['approved', 'confirmed', 'active'])->count();
        $countCancelled = Appointment::where('status', 'cancelled')->count() + Appointment::where('status', 'rejected')->count();

        // 4. Grouped Lists
        $confirmedConsultations = Appointment::whereIn('status', ['approved', 'confirmed', 'active'])
            ->orderBy('appointment_date', 'asc')
            ->get();

        $cancelledLogs = Appointment::whereIn('status', ['cancelled', 'rejected', 'closed'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.appointments', compact(
            'clients',
            'lawyers',
            'allAppointments',
            'countAll',
            'countApproved',
            'countCancelled',
            'confirmedConsultations',
            'cancelledLogs'
        ));
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'lawyer_id' => 'required',
            'appointment_date' => 'required|date|after_or_equal:today|before:9999-12-31',
            'appointment_time' => 'required',
            'matter' => 'nullable|string'
        ]);

        // Get Client Details
        $client = User::findOrFail($request->client_id);

        Appointment::create([
            'user_id' => $request->lawyer_id, // Assigned to lawyer
            'client_name' => $client->name,
            'client_email' => $client->email,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Appointment has been booked and assigned to the lawyer!');
    }
    public function caseManagement()
    {
        // 1. Stats for Summary Cards
        $totalCases = CaseRegistration::count();
        $assignedCount = CaseRegistration::where('status', 'active')->count(); // 'active' means assigned to lawyer
        $pendingCount = CaseRegistration::where('status', 'pending')->count();
        $closedCount = CaseRegistration::whereIn('status', ['resolved', 'closed', 'rejected'])->count();

        // 2. Different Lists for the view
        $allCases = CaseRegistration::with(['client', 'lawyer'])->orderBy('created_at', 'desc')->get();
        $assignedCases = CaseRegistration::where('status', 'active')->with(['client', 'lawyer'])->get();
        $pendingCases = CaseRegistration::where('status', 'pending')->with(['client', 'lawyer'])->get();
        $closedCases = CaseRegistration::whereIn('status', ['resolved', 'closed', 'rejected'])->with(['client', 'lawyer'])->get();

        return view('admin.case-management', compact(
            'totalCases',
            'assignedCount',
            'pendingCount',
            'closedCount',
            'allCases',
            'assignedCases',
            'pendingCases',
            'closedCases'
        ));
    }
}
