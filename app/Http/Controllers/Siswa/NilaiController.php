<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        try {
            // Get current user
            $user = Auth::user();
            
            // Get siswa data
            $siswa = Siswa::where('user_id', $user->id)->first();
            
            if (!$siswa) {
                return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
            }

            // Build query
            $query = Nilai::with(['mataPelajaran', 'siswa'])
                ->where('siswa_id', $siswa->id);

            // Filter by semester
            if ($request->filled('semester') && $request->semester != 'all') {
                $query->where('semester', $request->semester);
            }

            // Filter by tahun ajaran
            if ($request->filled('tahun_ajaran') && $request->tahun_ajaran != 'all') {
                $query->where('tahun_ajaran', $request->tahun_ajaran);
            }

            // Filter by mata pelajaran
            if ($request->filled('mata_pelajaran_id') && $request->mata_pelajaran_id != 'all') {
                $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
            }

            $nilaiList = $query->orderBy('tahun_ajaran', 'desc')
                ->orderBy('semester', 'desc')
                ->get()
                ->groupBy('tahun_ajaran');

            // Get all data for filters
            $allNilai = Nilai::where('siswa_id', $siswa->id)->get();
            $tahunAjaranList = $allNilai->pluck('tahun_ajaran')->unique()->sortDesc()->values()->toArray();
            $semesters = ['Ganjil', 'Genap'];
            
            // Get mata pelajaran options with unique values
            $mapelList = $allNilai->map(function($item) {
                return $item->mataPelajaran;
            })->filter()->unique('id')->values();

            return view('siswa.nilai', compact(
                'siswa',
                'nilaiList',
                'semesters',
                'tahunAjaranList',
                'mapelList'
            ));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get detail nilai siswa (AJAX).
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail($id)
    {
        try {
            $nilai = Nilai::with(['mataPelajaran', 'siswa'])
                ->findOrFail($id);

            // Check if this nilai belongs to the current user
            $user = Auth::user();
            $siswa = Siswa::where('user_id', $user->id)->first();

            if (!$siswa || $nilai->siswa_id != $siswa->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke data ini.'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $nilai->id,
                    'mata_pelajaran' => $nilai->mataPelajaran->nama_mapel ?? 'Tidak Diketahui',
                    'semester' => $nilai->semester,
                    'tahun_ajaran' => $nilai->tahun_ajaran,
                    'kehadiran' => $nilai->kehadiran ?? 0,
                    'tugas' => $nilai->tugas ?? 0,
                    'nilai_uts' => $nilai->nilai_uts ?? 0,
                    'nilai_uas' => $nilai->nilai_uas ?? 0,
                    'nilai_akhir' => $nilai->nilai_akhir ?? 0,
                    'keterangan' => $nilai->keterangan ?? 'Belum Dinilai',
                    'grade' => $nilai->grade ?? '-',
                    'created_at' => $nilai->created_at ? $nilai->created_at->format('d F Y H:i') : '-',
                    'updated_at' => $nilai->updated_at ? $nilai->updated_at->format('d F Y H:i') : '-',
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get rekap nilai per semester.
     *
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function rekap(Request $request)
    {
        try {
            $user = Auth::user();
            $siswa = Siswa::where('user_id', $user->id)->first();

            if (!$siswa) {
                return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
            }

            $tahunAjaran = $request->tahun_ajaran;
            $semester = $request->semester;

            $nilaiList = Nilai::with(['mataPelajaran'])
                ->where('siswa_id', $siswa->id);

            if ($tahunAjaran) {
                $nilaiList->where('tahun_ajaran', $tahunAjaran);
            }

            if ($semester) {
                $nilaiList->where('semester', $semester);
            }

            $nilaiList = $nilaiList->orderBy('mata_pelajaran_id')
                ->get();

            // Get available tahun ajaran
            $tahunAjaranList = Nilai::where('siswa_id', $siswa->id)
                ->select('tahun_ajaran')
                ->distinct()
                ->orderBy('tahun_ajaran', 'desc')
                ->pluck('tahun_ajaran')
                ->toArray();

            // Calculate statistics
            $totalNilai = $nilaiList->count();
            $nilaiValid = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null && $item->nilai_akhir > 0;
            });

            $rataRata = $nilaiValid->avg('nilai_akhir') ?? 0;
            $nilaiTertinggi = $nilaiValid->max('nilai_akhir') ?? 0;
            $nilaiTerendah = $nilaiValid->min('nilai_akhir') ?? 0;
            $tuntas = $nilaiValid->filter(function($item) {
                return $item->nilai_akhir >= 70;
            })->count();

            $semesters = ['Ganjil', 'Genap'];

            return view('siswa.nilai-rekap', compact(
                'siswa',
                'nilaiList',
                'tahunAjaranList',
                'semesters',
                'tahunAjaran',
                'semester',
                'totalNilai',
                'rataRata',
                'nilaiTertinggi',
                'nilaiTerendah',
                'tuntas'
            ));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Download PDF for all nilai.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function downloadPDF(Request $request)
    {
        try {
            $user = Auth::user();
            $siswa = Siswa::where('user_id', $user->id)->first();

            if (!$siswa) {
                return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
            }

            $query = Nilai::with(['mataPelajaran', 'siswa.kelas'])
                ->where('siswa_id', $siswa->id);

            if ($request->filled('tahun_ajaran') && $request->tahun_ajaran != 'all') {
                $query->where('tahun_ajaran', $request->tahun_ajaran);
            }

            if ($request->filled('semester') && $request->semester != 'all') {
                $query->where('semester', $request->semester);
            }

            if ($request->filled('mata_pelajaran_id') && $request->mata_pelajaran_id != 'all') {
                $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
            }

            $nilaiList = $query->orderBy('mata_pelajaran_id')->get();

            if ($nilaiList->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data nilai untuk periode ini.');
            }

            // Calculate statistics
            $nilaiValid = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null && $item->nilai_akhir > 0;
            });

            $rataRata = $nilaiValid->avg('nilai_akhir') ?? 0;
            $nilaiTertinggi = $nilaiValid->max('nilai_akhir') ?? 0;
            $nilaiTerendah = $nilaiValid->min('nilai_akhir') ?? 0;
            $tuntas = $nilaiValid->filter(function($item) {
                return $item->nilai_akhir >= 70;
            })->count();
            
            $totalMapel = $nilaiList->count();
            $totalTuntas = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Tuntas';
            })->count();
            $totalTidakTuntas = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Tidak Tuntas';
            })->count();
            $totalBelumDinilai = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Belum Dinilai' || $item->keterangan === null;
            })->count();

            $data = [
                'siswa' => $siswa,
                'nilaiList' => $nilaiList,
                'tahun_ajaran' => $request->tahun_ajaran ?? 'Semua Tahun',
                'semester' => $request->semester ?? 'Semua Semester',
                'rataRata' => $rataRata,
                'nilaiTertinggi' => $nilaiTertinggi,
                'nilaiTerendah' => $nilaiTerendah,
                'tuntas' => $tuntas,
                'totalMapel' => $totalMapel,
                'totalTuntas' => $totalTuntas,
                'totalTidakTuntas' => $totalTidakTuntas,
                'totalBelumDinilai' => $totalBelumDinilai,
                'sekolah' => (object) [
                    'nama_sekolah' => 'SMP NEGERI 66 MALUKU TENGAH',
                    // PERBAIKAN ALAMAT
                    'alamat' => 'Jl. Wae Ira No. 123, Rohomoni, Kec. Pulau Haruku',
                    'telepon' => '(0911) 1234567',
                    'email' => 'info@smpn66malukutengah.sch.id',
                ],
                'kepalaSekolah' => 'Acum Sangadji, S.Pd',
                'kepalaSekolahNip' => '197105091994122001',
                // PERBAIKAN KOTA MENJADI ROHOMONI
                'kota' => 'Rohomoni',
                'kkm' => 70,
                'guruNama' => 'Guru Pengajar',
            ];

            // PERUBAHAN: Menggunakan F4 landscape agar lebih luas
            $pdf = Pdf::loadView('siswa.nilai-pdf', $data);
            $pdf->setPaper('f4', 'landscape');

            $filename = 'Nilai_' . $siswa->nama . '_' . date('Y-m-d') . '.pdf';

            return $pdf->download($filename);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Download PDF per semester.
     *
     * @param string $semester
     * @param string|null $tahunAjaran
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function downloadPDFPerSemester($semester, $tahunAjaran = null)
    {
        try {
            $user = Auth::user();
            $siswa = Siswa::where('user_id', $user->id)->first();

            if (!$siswa) {
                return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
            }

            $query = Nilai::with(['mataPelajaran', 'siswa.kelas'])
                ->where('siswa_id', $siswa->id)
                ->where('semester', $semester);

            if ($tahunAjaran) {
                $query->where('tahun_ajaran', $tahunAjaran);
            }

            $nilaiList = $query->orderBy('mata_pelajaran_id')->get();

            if ($nilaiList->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data nilai untuk periode ini.');
            }

            // Calculate statistics
            $nilaiValid = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null && $item->nilai_akhir > 0;
            });

            $rataRata = $nilaiValid->avg('nilai_akhir') ?? 0;
            $nilaiTertinggi = $nilaiValid->max('nilai_akhir') ?? 0;
            $nilaiTerendah = $nilaiValid->min('nilai_akhir') ?? 0;
            $tuntas = $nilaiValid->filter(function($item) {
                return $item->nilai_akhir >= 70;
            })->count();
            
            $totalMapel = $nilaiList->count();
            $totalTuntas = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Tuntas';
            })->count();
            $totalTidakTuntas = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Tidak Tuntas';
            })->count();
            $totalBelumDinilai = $nilaiList->filter(function($item) {
                return $item->keterangan == 'Belum Dinilai' || $item->keterangan === null;
            })->count();

            $data = [
                'siswa' => $siswa,
                'nilaiList' => $nilaiList,
                'tahun_ajaran' => $tahunAjaran ?? 'Semua Tahun',
                'semester' => $semester,
                'rataRata' => $rataRata,
                'nilaiTertinggi' => $nilaiTertinggi,
                'nilaiTerendah' => $nilaiTerendah,
                'tuntas' => $tuntas,
                'totalMapel' => $totalMapel,
                'totalTuntas' => $totalTuntas,
                'totalTidakTuntas' => $totalTidakTuntas,
                'totalBelumDinilai' => $totalBelumDinilai,
                'sekolah' => (object) [
                    'nama_sekolah' => 'SMP NEGERI 66 MALUKU TENGAH',
                    // PERBAIKAN ALAMAT
                    'alamat' => 'Jl. Wae Ira No. 123, Rohomoni, Kec. Pulau Haruku',
                    'telepon' => '(0911) 1234567',
                    'email' => 'info@smpn66malukutengah.sch.id',
                ],
                'kepalaSekolah' => 'Acum Sangadji, S.Pd',
                'kepalaSekolahNip' => '197105091994122001',
                // PERBAIKAN KOTA MENJADI ROHOMONI
                'kota' => 'Rohomoni',
                'kkm' => 70,
                'guruNama' => 'Guru Pengajar',
            ];

            // PERUBAHAN: Menggunakan F4 landscape agar lebih luas
            $pdf = Pdf::loadView('siswa.nilai-pdf', $data);
            $pdf->setPaper('f4', 'landscape');

            $filename = 'Nilai_' . $siswa->nama . '_' . $semester . '_' . ($tahunAjaran ?? 'Semua') . '.pdf';

            return $pdf->download($filename);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }
}