<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\MonitoringRecord;
use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $totalPasien = User::where('role', 'pasien')->count();
        $totalMonitoring = MonitoringRecord::count();
        $totalKonsultasi = Consultation::count();

        return view('doctor.dashboard', compact('totalPasien', 'totalMonitoring', 'totalKonsultasi'));
    }

    public function patients()
    {
        $patients = User::where('role', 'pasien')->get();
        return view('doctor.patients', compact('patients'));
    }

    public function patientDetail($id)
    {
        $patient = User::where('role', 'pasien')->findOrFail($id);
        $monitoringRecords = MonitoringRecord::where('user_id', $id)->orderBy('examination_date', 'desc')->get();
        return view('doctor.patient_detail', compact('patient', 'monitoringRecords'));
    }

    public function consultations()
    {
        $consultations = Consultation::with('patient')->orderBy('created_at', 'desc')->get();
        return view('doctor.consultations', compact('consultations'));
    }

    public function replyConsultation(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $consultation = Consultation::findOrFail($id);
        $consultation->reply = $request->reply;
        $consultation->doctor_id = Auth::id();
        $consultation->status = 'replied';
        $consultation->save();

        return redirect()->route('doctor.consultations')->with('success', 'Balasan berhasil dikirim.');
    }
}
