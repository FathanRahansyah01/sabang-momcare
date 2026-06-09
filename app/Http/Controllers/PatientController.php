<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MonitoringRecord;
use App\Models\Consultation;
use App\Models\AncSchedule;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $lastMonitoring = MonitoringRecord::where('user_id', $user->id)->orderBy('examination_date', 'desc')->first();
        $totalKonsultasi = Consultation::where('patient_id', $user->id)->count();
        $ancSchedules = AncSchedule::where('user_id', $user->id)->orderBy('schedule_date', 'asc')->get();

        return view('patient.dashboard', compact('user', 'lastMonitoring', 'totalKonsultasi', 'ancSchedules'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('patient.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('patient.profile')->with('success', 'Profil berhasil diupdate.');
    }

    public function monitoring()
    {
        $records = MonitoringRecord::where('user_id', Auth::id())->orderBy('examination_date', 'desc')->get();
        return view('patient.monitoring', compact('records'));
    }

    public function storeMonitoring(Request $request)
    {
        $data = $request->validate([
            'pregnancy_age' => 'required|integer',
            'weight' => 'required|numeric',
            'blood_pressure' => 'required|string',
            'complaints' => 'nullable|string',
            'examination_date' => 'required|date',
        ]);

        $data['user_id'] = Auth::id();
        MonitoringRecord::create($data);

        return redirect()->route('patient.monitoring')->with('success', 'Data monitoring berhasil disimpan.');
    }

    public function consultations()
    {
        $consultations = Consultation::where('patient_id', Auth::id())->with('doctor')->orderBy('created_at', 'desc')->get();
        return view('patient.consultations', compact('consultations'));
    }

    public function storeConsultation(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        Consultation::create([
            'patient_id' => Auth::id(),
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('patient.consultations')->with('success', 'Konsultasi berhasil dikirim.');
    }

    public function ancSchedule()
    {
        $schedules = AncSchedule::where('user_id', Auth::id())->orderBy('schedule_date', 'asc')->get();
        return view('patient.anc_schedule', compact('schedules'));
    }
}
