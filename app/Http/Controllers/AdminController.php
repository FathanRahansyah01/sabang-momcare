<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\MonitoringRecord;
use App\Models\Consultation;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalPasien = User::where('role', 'pasien')->count();
        $totalDokter = User::where('role', 'dokter')->count();
        $totalMonitoring = MonitoringRecord::count();

        return view('admin.dashboard', compact('totalUsers', 'totalPasien', 'totalDokter', 'totalMonitoring'));
    }

    public function patients()
    {
        $users = User::where('role', 'pasien')->get();
        return view('admin.patients', compact('users'));
    }

    public function doctors()
    {
        $users = User::where('role', 'dokter')->get();
        return view('admin.doctors', compact('users'));
    }

    public function assignments()
    {
        $assignments = \App\Models\PatientDoctorAssignment::with(['patient', 'doctor'])->get();
        $patients = User::where('role', 'pasien')->get();
        $doctors = User::where('role', 'dokter')->get();
        return view('admin.assignments', compact('assignments', 'patients', 'doctors'));
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
        ]);

        \App\Models\PatientDoctorAssignment::updateOrCreate(
            ['patient_id' => $request->patient_id, 'doctor_id' => $request->doctor_id]
        );

        return redirect()->route('admin.assignments')->with('success', 'Plotting berhasil disimpan.');
    }

    public function deleteAssignment($id)
    {
        \App\Models\PatientDoctorAssignment::findOrFail($id)->delete();
        return redirect()->route('admin.assignments')->with('success', 'Plotting berhasil dihapus.');
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,dokter,pasien',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        $route = $data['role'] == 'dokter' ? 'admin.doctors' : 'admin.patients';
        return redirect()->route($route)->with('success', 'User berhasil ditambahkan.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,dokter,pasien',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:6';
        }

        $data = $request->validate($rules);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        if ($request->filled('password')) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        $route = $user->role == 'dokter' ? 'admin.doctors' : 'admin.patients';
        return redirect()->route($route)->with('success', 'User berhasil diupdate.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();
        $route = $role == 'dokter' ? 'admin.doctors' : 'admin.patients';
        return redirect()->route($route)->with('success', 'User berhasil dihapus.');
    }

    public function monitoring()
    {
        $records = MonitoringRecord::with('user')->get();
        return view('admin.monitoring', compact('records'));
    }

    public function consultations()
    {
        $consultations = Consultation::with(['patient', 'doctor'])->get();
        return view('admin.consultations', compact('consultations'));
    }
}
