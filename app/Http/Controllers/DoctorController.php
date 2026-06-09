<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\MonitoringRecord;
use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;

use App\Models\FollowUpSchedule;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $doctorId = Auth::id();
        $totalPasien = Auth::user()->assignedPatients()->count();
        $patientIds = Auth::user()->assignedPatients()->pluck('users.id');
        
        $totalMonitoring = MonitoringRecord::whereIn('user_id', $patientIds)->count();
        $totalKonsultasi = Consultation::where('doctor_id', $doctorId)->count();

        return view('doctor.dashboard', compact('totalPasien', 'totalMonitoring', 'totalKonsultasi'));
    }

    public function patients()
    {
        $patients = Auth::user()->assignedPatients()->get();
        return view('doctor.patients', compact('patients'));
    }

    public function patientDetail($id)
    {
        $patient = Auth::user()->assignedPatients()->findOrFail($id);
        $monitoringRecords = MonitoringRecord::where('user_id', $id)->orderBy('examination_date', 'desc')->get();
        return view('doctor.patient_detail', compact('patient', 'monitoringRecords'));
    }

    public function consultations()
    {
        $consultations = Consultation::where('doctor_id', Auth::id())->with('patient')->orderBy('created_at', 'desc')->get();
        return view('doctor.consultations', compact('consultations'));
    }

    public function replyConsultation(Request $request, $id)
    {
        $request->validate(['reply' => 'required|string']);

        $consultation = Consultation::where('doctor_id', Auth::id())->findOrFail($id);
        $consultation->reply = $request->reply;
        $consultation->status = 'replied';
        $consultation->save();

        return redirect()->route('doctor.consultations')->with('success', 'Balasan berhasil dikirim.');
    }

    public function followUps()
    {
        $schedules = FollowUpSchedule::where('doctor_id', Auth::id())->with('patient')->orderBy('follow_up_date', 'asc')->get();
        $patients = Auth::user()->assignedPatients()->get();
        return view('doctor.follow_ups', compact('schedules', 'patients'));
    }

    public function storeFollowUp(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'follow_up_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        FollowUpSchedule::create([
            'doctor_id' => Auth::id(),
            'patient_id' => $request->patient_id,
            'follow_up_date' => $request->follow_up_date,
            'notes' => $request->notes,
            'status' => 'Scheduled',
        ]);

        return redirect()->route('doctor.follow_ups')->with('success', 'Jadwal Follow Up berhasil ditambahkan.');
    }

    public function updateFollowUp(Request $request, $id)
    {
        $schedule = FollowUpSchedule::where('doctor_id', Auth::id())->findOrFail($id);
        $request->validate([
            'follow_up_date' => 'required|date',
            'status' => 'required|in:Scheduled,Viewed,Confirmed,Completed,Cancelled',
        ]);

        $schedule->update($request->only('follow_up_date', 'notes', 'status'));

        return redirect()->route('doctor.follow_ups')->with('success', 'Jadwal Follow Up berhasil diupdate.');
    }

    public function deleteFollowUp($id)
    {
        $schedule = FollowUpSchedule::where('doctor_id', Auth::id())->findOrFail($id);
        $schedule->delete();
        return redirect()->route('doctor.follow_ups')->with('success', 'Jadwal Follow Up dibatalkan/dihapus.');
    }
}
