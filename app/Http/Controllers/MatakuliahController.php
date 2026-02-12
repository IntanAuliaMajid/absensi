<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Krs;
use App\Models\Kelas;
use App\Models\Absensi;

class MatakuliahController extends Controller
{
    public function index()
    {
        $krs = Krs::with([
                    'user',
                    'kelas.matakuliah',
                    'kelas.dosen'
                ])
                ->where('user_id', auth()->id())
                ->get();

        return view('mahasiswa.matakuliah.index', compact('krs'));
    }

    public function show($id)
    {
        $kelas = Kelas::findOrFail($id);

        $pertemuans = $kelas->pertemuans()
            ->orderBy('pertemuan_ke')
            ->get();

        // ambil absensi mahasiswa login
        $absensiMahasiswa = Absensi::where('user_id', Auth::id())
            ->whereIn('pertemuan_id', $pertemuans->pluck('id'))
            ->get()
            ->keyBy('pertemuan_id');

        return view('mahasiswa.matakuliah.pertemuan', compact(
            'kelas',
            'pertemuans',
            'absensiMahasiswa'
        ));
    }
}
