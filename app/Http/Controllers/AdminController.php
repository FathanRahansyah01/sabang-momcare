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

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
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

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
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

        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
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
