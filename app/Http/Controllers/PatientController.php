<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MonitoringRecord;
use App\Models\Consultation;
use App\Models\AncSchedule;
use Illuminate\Support\Facades\Auth;

use App\Models\FollowUpSchedule;
use App\Models\User;

class PatientController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $lastMonitoring = MonitoringRecord::where('user_id', $user->id)->orderBy('examination_date', 'desc')->first();
        $totalKonsultasi = Consultation::where('patient_id', $user->id)->count();
        $followUps = FollowUpSchedule::where('patient_id', $user->id)->with('doctor')->orderBy('follow_up_date', 'asc')->get();
        $assignedDoctors = $user->assignedDoctors()->get();

        // Notifikasi Jadwal
        $notifications = [];
        foreach($followUps as $schedule) {
            if ($schedule->status == 'Scheduled') {
                $notifications[] = ['type' => 'info', 'message' => 'Dokter telah membuat jadwal follow-up baru untuk Anda pada ' . \Carbon\Carbon::parse($schedule->follow_up_date)->format('d F Y')];
            }
            if ($schedule->status == 'Confirmed') {
                $notifications[] = ['type' => 'success', 'message' => 'Jadwal Anda untuk ' . \Carbon\Carbon::parse($schedule->follow_up_date)->format('d F Y') . ' telah berhasil dikonfirmasi.'];
            }
            if ($schedule->status == 'Cancelled') {
                $notifications[] = ['type' => 'danger', 'message' => 'Jadwal follow-up Anda pada ' . \Carbon\Carbon::parse($schedule->follow_up_date)->format('d F Y') . ' telah dibatalkan oleh dokter.'];
            }
            if (\Carbon\Carbon::parse($schedule->follow_up_date)->isTomorrow() && in_array($schedule->status, ['Scheduled', 'Viewed', 'Confirmed'])) {
                $notifications[] = ['type' => 'warning', 'message' => 'Peringatan: Anda memiliki jadwal follow-up besok!'];
            }
        }

        return view('patient.dashboard', compact('user', 'lastMonitoring', 'totalKonsultasi', 'followUps', 'assignedDoctors', 'notifications'));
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
        $doctors = User::where('role', 'dokter')->get(); // Daftar dokter yang tersedia
        return view('patient.consultations', compact('consultations', 'doctors'));
    }

    public function storeConsultation(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        Consultation::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('patient.consultations')->with('success', 'Konsultasi berhasil dikirim.');
    }

    public function followUps()
    {
        $schedules = FollowUpSchedule::where('patient_id', Auth::id())->orderBy('follow_up_date', 'asc')->get();
        
        // Update status to Viewed automatically if it was Scheduled
        foreach($schedules as $schedule) {
            if ($schedule->status == 'Scheduled') {
                $schedule->status = 'Viewed';
                $schedule->save();
            }
        }

        return view('patient.follow_ups', compact('schedules'));
    }

    public function confirmFollowUp($id)
    {
        $schedule = FollowUpSchedule::where('patient_id', Auth::id())->findOrFail($id);
        if (in_array($schedule->status, ['Scheduled', 'Viewed'])) {
            $schedule->status = 'Confirmed';
            $schedule->save();
            return back()->with('success', 'Jadwal berhasil dikonfirmasi.');
        }
        return back()->with('error', 'Status jadwal tidak dapat diubah.');
    }
}
