<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Pertemuan;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Krs;

class AbsensiController extends Controller
{
    // public function index()
    // {
    //     $absensis = Absensi::all();
    //     return view('absensi.index', compact('absensis'));
    // }

    // public function create()
    // {
    //     return view('absensi.create');
    // }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'nama_mahasiswa' => 'required|string|max:100',
    //         'tanggal' => 'required',
    //         'status' => 'required',
    //     ]);
    //     Absensi::create([
    //         'nama_mahasiswa' => $validated['nama_mahasiswa'],
    //         'tanggal' => $validated['tanggal'],
    //         'status' => $validated['status'],
    //     ]);

    //     return redirect('/absensi');
    // }

    // public function destroy($id)
    // {
    //     Absensi::find($id)->delete();
    //     return back();
    // }

    // public function edit($id)
    // {
    //     $absensi = Absensi::findOrFail($id);
    //     return view('absensi.edit', compact('absensi'));
    // }

    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'nama_mahasiswa' => 'required',
    //         'tanggal' => 'required|date',
    //         'status' => 'required',
    //     ]);

    //     $absensi = Absensi::findOrFail($id);
    //     $absensi->update($request->all());

    //     return redirect()->route('absensi.index')
    //         ->with('success', 'Data absensi berhasil diupdate');
    // }
     public function index()
    {
        $krs = Krs::with([
                    'user',
                    'kelas.matakuliah',
                    'kelas.dosen'   // tambah ini
                ])
                ->where('user_id', auth()->id())
                ->get();

        return view('mahasiswa.absensi.index', compact('krs'));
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

        return view('mahasiswa.absensi.pertemuan', compact(
            'kelas',
            'pertemuans',
            'absensiMahasiswa'
        ));
    }


    public function scan($qr_token)
    {
        $pertemuan = Pertemuan::where('qr_token', $qr_token)
            ->with('kelas.matakuliah')
            ->firstOrFail();

        // Check if user already absent for this pertemuan
        $existingAbsensi = Absensi::where('user_id', Auth::id())
            ->where('pertemuan_id', $pertemuan->id)
            ->first();

        return view('mahasiswa.absensi.scan', compact('pertemuan', 'existingAbsensi'));
    }

    public function storeScan(Request $request, $qr_token)
    {
        $pertemuan = Pertemuan::where('qr_token', $qr_token)->firstOrFail();

        // Check if user already absent for this pertemuan
        $existingAbsensi = Absensi::where('user_id', Auth::id())
            ->where('pertemuan_id', $pertemuan->id)
            ->first();

        if ($existingAbsensi) {
            return back()->with('error', 'Anda sudah melakukan absensi untuk pertemuan ini!');
        }

        // Validate status
        $validated = $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        // Create absence record
        Absensi::create([
            'user_id' => Auth::id(),
            'pertemuan_id' => $pertemuan->id,
            'kelas_id' => $pertemuan->kelas_id,
            'status' => $validated['status'],
        ]);

        return redirect()->route('absensi.show', $pertemuan->kelas_id)
            ->with('success', 'Absensi berhasil dicatat!');
    }

}
