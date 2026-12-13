<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function index(Request $request)
    {
        // Validasi pencarian dan filter
        $request->validate([
            'search' => 'nullable|string|max:80',
            'kelas' => 'nullable|string|max:30'
        ]);

        // Mengambil seluruh akun siswa
        $query = User::where('role', 'siswa');

        // Statistik dashboard
        $totalSiswa = (clone $query)->count();

        $totalKelas = (clone $query)
            ->whereNotNull('class_name')
            ->distinct()
            ->count('class_name');

        $totalQR = (clone $query)
            ->whereNotNull('qr_token')
            ->where('qr_token', '!=', '')
            ->count();

        // Mengambil daftar kelas
        $kelas = (clone $query)
            ->whereNotNull('class_name')
            ->select('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        // Pencarian nama dan NIS
        if ($request->filled('search')) {

            $search = $request->input('search');

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");

            });
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas')) {

            $query->where(
                'class_name',
                $request->input('kelas')
            );

        }

        // Menampilkan maksimal 10 siswa per halaman
        $siswa = $query
            ->orderBy('class_name')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('operator.dashboard', compact(
            'siswa',
            'kelas',
            'totalSiswa',
            'totalKelas',
            'totalQR'
        ));
    }
}