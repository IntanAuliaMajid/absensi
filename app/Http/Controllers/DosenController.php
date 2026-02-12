<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Pertemuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DosenController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get dosen associated with this user
        $dosen = $user->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Profil dosen tidak ditemukan. Hubungi administrator.');
        }

        // Get all classes for this dosen
        $kelas = Kelas::where('dosen_id', $dosen->id)
            ->with('matakuliah', 'pertemuans')
            ->get();

        return view('dosen.dashboard', compact('dosen', 'kelas'));
    }

    public function kelasDetail($id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            abort(403, 'Anda bukan seorang dosen');
        }

        $kelas = Kelas::with('matakuliah', 'dosen', 'pertemuans')
            ->findOrFail($id);

        // Verify this class belongs to current dosen
        if ($kelas->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak berhak mengakses kelas ini');
        }

        $pertemuans = $kelas->pertemuans()->orderBy('pertemuan_ke')->get();

        return view('dosen.kelas-detail', compact('kelas', 'pertemuans'));
    }

    public function toggleQRCode($id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            abort(403, 'Anda bukan seorang dosen');
        }

        $pertemuan = Pertemuan::findOrFail($id);
        
        // Verify this pertemuan's kelas belongs to current dosen
        if ($pertemuan->kelas->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak berhak mengakses pertemuan ini');
        }

        // Toggle is_active status
        $pertemuan->is_active = !$pertemuan->is_active;
        $pertemuan->save();

        $status = $pertemuan->is_active ? 'dibuka' : 'ditutup';
        
        return back()->with('success', "QR Code pertemuan {$pertemuan->pertemuan_ke} telah {$status}");
    }

    public function displayQR($id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            abort(403, 'Anda bukan seorang dosen');
        }

        $pertemuan = Pertemuan::findOrFail($id);
        
        // Verify this pertemuan's kelas belongs to current dosen
        if ($pertemuan->kelas->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak berhak mengakses pertemuan ini');
        }

        // Check if active
        if (!$pertemuan->is_active) {
            return redirect()->back()->with('error', 'QR Code belum dibuka');
        }

        return view('dosen.display-qr', compact('pertemuan'));
    }

    public function attendanceList($id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            abort(403, 'Anda bukan seorang dosen');
        }

        $pertemuan = Pertemuan::with('kelas.matakuliah', 'absensis.user')
            ->findOrFail($id);

        // Verify this pertemuan's kelas belongs to current dosen
        if ($pertemuan->kelas->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak berhak mengakses pertemuan ini');
        }

        // Get all students in this class who have KRS
        $allStudents = $pertemuan->kelas->krs()->with('user')->get();
        $absencies = $pertemuan->absensis()->with('user')->limit(100)->get();

        return view('dosen.attendance-list', compact('pertemuan', 'absencies', 'allStudents'));
    }
}
