<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Appointment;
use App\Models\CaseRegistration;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // Simple validation as requested
        $request->validate([
            'client_name' => 'required',
            'client_email' => 'required|email',
            'appointment_date' => 'required',
            'appointment_time' => 'required',
        ]);

        // Simple database storage
        $date = $request->input('appointment_date');
        $time = $request->input('appointment_time');

        Appointment::create([
            'user_id' => Auth::id(),
            'client_name' => $request->input('client_name'),
            'client_email' => $request->input('client_email'),
            'appointment_date' => date('Y-m-d', strtotime($date)),
            'appointment_time' => date('H:i:s', strtotime($time))
            // 'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }

    // Fetch all appointments for current user
    public function getClientAppointments()
    {
        // Get logged-in user's ID
        $userId = Auth::id();

        // Fetch all appointments for this user
        $appointments = Appointment::where('user_id', $userId)
            ->orderBy('appointment_date', 'desc')
            ->get();

        // Return appointments to view
        return $appointments;
    }

    public function approveAppointment($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Security check removed per user request for easier testing/visibility
        $appointment->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Appointment has been approved!');
    }

    // Dashboard method - handles all user roles
    public function dashboard()
    {
        // Check if user is logged in
        if (Auth::id()) {
            // Get user role
            $userRole = Auth::user()->user_role;

            // CLIENT (role 0) - Show with appointments
            if ($userRole == '0') {
                $userId = Auth::id();
                // Get current user's appointments
                $appointments = $this->getClientAppointments();

                // Get current user's case registrations
                $caseRegistrations = CaseRegistration::where('user_id', $userId)
                    ->orderBy('created_at', 'desc')
                    ->get();

                // Calculate active matters for summary card
                $activeMattersCount = $caseRegistrations->where('status', 'active')->count();

                // Get ALL appointments from database for console display
                $allAppointments = Appointment::all();

                return view('client.index', [
                    'appointments' => $appointments,
                    'caseRegistrations' => $caseRegistrations,
                    'activeMattersCount' => $activeMattersCount,
                    'allAppointments' => $allAppointments
                ]);
            }
            // LAWYER (role 1)
            else if ($userRole == '1') {
                return redirect()->route('Lawyer.mycases'); // Or whatever the primary lawyer landing page is
            }
            // ADMIN (role 2)
            else if ($userRole == '2') {
                return redirect()->route('admin.dashboard');
            }
            // Invalid role
            else {
                return redirect()->back();
            }
        }
    }
}
