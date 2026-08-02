<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    /**
     * Display a listing of absensi.
     */
    public function index()
    {
        $user = Auth::user();

        // Menggunakan 'user_id' dari tabel siswa
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan. Silakan hubungi administrator.');
        }

        // Ambil data absensi berdasarkan id_siswa
        $absensi = Absensi::where('id_siswa', $siswa->id)
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        // Statistik absensi
        $statistik = [
            'hadir' => Absensi::where('id_siswa', $siswa->id)->where('status', 'hadir')->count(),
            'sakit' => Absensi::where('id_siswa', $siswa->id)->where('status', 'sakit')->count(),
            'izin' => Absensi::where('id_siswa', $siswa->id)->where('status', 'izin')->count(),
            'alpha' => Absensi::where('id_siswa', $siswa->id)->where('status', 'alpha')->count(),
        ];

        // Hitung persentase kehadiran
        $totalHadir = $statistik['hadir'];
        $totalHari = $absensi->total();
        $persentase = $totalHari > 0 ? round(($totalHadir / $totalHari) * 100, 2) : 0;

        return view('siswa.absensi', compact('siswa', 'absensi', 'statistik', 'persentase'));
    }

    /**
     * Display detail absensi.
     * 
     * ✅ Tambahkan type hinting int untuk parameter $id
     */
    public function detail(int $id)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan');
        }

        $absensi = Absensi::where('id_siswa', $siswa->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('siswa.absensi-detail', compact('siswa', 'absensi'));
    }

    /**
     * Filter absensi by date range.
     * Perbaikan: Menggunakan input() bukan get() karena get() sudah deprecated
     */
    public function filter(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return response()->json(['error' => 'Data siswa tidak ditemukan'], 404);
        }

        // PERBAIKAN: Menggunakan input() bukan get()
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $absensi = Absensi::where('id_siswa', $siswa->id);

        if ($startDate) {
            $absensi->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            $absensi->whereDate('tanggal', '<=', $endDate);
        }

        $absensi = $absensi->orderBy('tanggal', 'desc')->get();

        return response()->json($absensi);
    }

    /**
     * Get absensi by month and year
     */
    public function getByMonth(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return response()->json(['error' => 'Data siswa tidak ditemukan'], 404);
        }

        // PERBAIKAN: Menggunakan input() bukan get()
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $absensi = Absensi::where('id_siswa', $siswa->id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Hitung rekap bulanan
        $rekap = [
            'hadir' => $absensi->where('status', 'hadir')->count(),
            'sakit' => $absensi->where('status', 'sakit')->count(),
            'izin' => $absensi->where('status', 'izin')->count(),
            'alpha' => $absensi->where('status', 'alpha')->count(),
            'total' => $absensi->count(),
        ];

        return response()->json([
            'absensi' => $absensi,
            'rekap' => $rekap,
        ]);
    }

    /**
     * Export absensi to PDF
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        if (!$siswa) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Data siswa tidak ditemukan');
        }

        // PERBAIKAN: Menggunakan input() bukan get()
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $absensi = Absensi::where('id_siswa', $siswa->id);

        if ($startDate) {
            $absensi->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            $absensi->whereDate('tanggal', '<=', $endDate);
        }

        $absensi = $absensi->orderBy('tanggal', 'desc')->get();

        // Untuk sementara redirect back dengan data
        return view('siswa.absensi-export', compact('siswa', 'absensi', 'startDate', 'endDate'));
    }
}