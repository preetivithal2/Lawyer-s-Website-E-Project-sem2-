<?php

namespace App\Http\Controllers;

use App\Models\CaseRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseRegistrationController extends Controller
{
    public function index()
    {
        // Fetch all users with role '1' (Lawyers)
        $lawyers = User::where('user_role', '1')->get();
        return view('client.form', compact('lawyers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'case_type' => 'required|string',
            'case_details' => 'required|string',
            'lawyer_id' => 'required|exists:users,id',
            'document' => 'nullable|file|mimes:pdf|max:5120', // Max 5MB PDF
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('document')) {
            $fileName = time() . '_' . $request->file('document')->getClientOriginalName();
            $request->file('document')->move(public_path('uploads/cases'), $fileName);
            $data['document_path'] = 'uploads/cases/' . $fileName;
        }

        CaseRegistration::create($data);

        return redirect()->back()->with('success', 'Your case has been registered successfully and is pending review.');
    }

    public function approve($id)
    {
        $case = CaseRegistration::findOrFail($id);

        if ($case->status != 'pending') {
            return redirect()->back()->with('error', 'Only pending cases can be approved.');
        }

        $case->update(['status' => 'active', 'lawyer_id' => Auth::id()]);

        return redirect()->back()->with('success', 'Case approved and assigned to you.');
    }

    public function reject($id)
    {
        $case = CaseRegistration::findOrFail($id);

        if ($case->status != 'pending') {
            return redirect()->back()->with('error', 'Only pending cases can be rejected.');
        }

        $case->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Case rejected.');
    }
}
