<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $batasJamMasuk = Attendance::BATAS_JAM_MASUK;

        $allEmployees = User::where('role', 'user')
            ->with('attendances')
            ->get();

        $totalTepatWaktu = 0;
        $totalTerlambat = 0;
        $totalScore = 0;

        foreach ($allEmployees as $emp) {
            $summary = Attendance::summarizeDailyPunctuality($emp->attendances, $batasJamMasuk);
            $totalTepatWaktu += $summary['tepat_waktu'];
            $totalTerlambat += $summary['terlambat'];
            $totalScore += $summary['score'];
        }

        $totalKehadiran = $totalTepatWaktu + $totalTerlambat;
        $summaryStats = [
            'totalKaryawan' => $allEmployees->count(),
            'totalTepatWaktu' => $totalTepatWaktu,
            'totalTerlambat' => $totalTerlambat,
            'totalKehadiran' => $totalKehadiran,
            'totalScore' => $totalScore,
            'persenTepatWaktu' => $totalKehadiran > 0 ? round(($totalTepatWaktu / $totalKehadiran) * 100, 1) : 0,
            'persenTerlambat' => $totalKehadiran > 0 ? round(($totalTerlambat / $totalKehadiran) * 100, 1) : 0,
        ];

        $employees = User::where('role', 'user')
            ->with('attendances')
            ->latest()
            ->paginate(10);

        $employees->getCollection()->transform(function ($employee) use ($batasJamMasuk) {
            $summary = Attendance::summarizeDailyPunctuality($employee->attendances, $batasJamMasuk);

            $employee->tepat_waktu_hari = $summary['tepat_waktu'];
            $employee->terlambat_hari = $summary['terlambat'];
            $employee->total_hari_absen = $summary['total'];
            $employee->score = $summary['score'];

            return $employee;
        });

        return view('admin.employees.index', compact('employees', 'batasJamMasuk', 'summaryStats'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jabatan' => $validated['jabatan'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(User $employee)
    {
        abort_if($employee->role !== 'user', 404);

        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        abort_if($employee->role !== 'user', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->id)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jabatan' => $validated['jabatan'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $employee->update($data);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $employee)
    {
        abort_if($employee->role !== 'user', 404);

        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}