<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get guru yang sedang login
        $user = Auth::user();
        $guru = $user->guru;
        
        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        // Get ALL classes (semua kelas)
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        // Get ALL mata pelajaran (semua mapel)
        $mapelList = Mapel::orderBy('nama_mapel')->get();

        // Get dynamic tahun ajaran
        $tahunAjaranList = $this->getTahunAjaranList();

        // Prepare siswa list
        $siswaList = collect();

        // Cek apakah filter menggunakan "all" atau nilai spesifik
        $kelasId = $request->kelas_id;
        $mapelId = $request->mata_pelajaran_id;
        $semester = $request->semester;
        $tahunAjaran = $request->tahun_ajaran;

        // Jika filter lengkap (tidak pilih "all")
        if ($request->filled('kelas_id') && $request->kelas_id != 'all' && 
            $request->filled('mata_pelajaran_id') && $request->mata_pelajaran_id != 'all' &&
            $request->filled('tahun_ajaran') && $request->tahun_ajaran != 'all') {
            
            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester ?? $this->getCurrentSemester();
            $tahunAjaran = $request->tahun_ajaran;

            // Get siswa based on kelas
            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->with(['user', 'nilai' => function($query) use ($mapelId, $semester, $tahunAjaran) {
                    $query->where('mata_pelajaran_id', $mapelId)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran);
                }])
                ->orderBy('nama')
                ->get();

            // Map nilai data ke siswa
            $siswaList->each(function($siswa) {
                $nilai = $siswa->nilai->first();
                if ($nilai) {
                    $siswa->kehadiran = $nilai->kehadiran;
                    $siswa->tugas = $nilai->tugas;
                    $siswa->nilai_uts = $nilai->nilai_uts;
                    $siswa->nilai_uas = $nilai->nilai_uas;
                    $siswa->nilai_akhir = $nilai->nilai_akhir;
                    $siswa->keterangan = $nilai->keterangan;
                    $siswa->grade = $nilai->grade;
                    $siswa->nilai_id = $nilai->id;
                } else {
                    $siswa->kehadiran = null;
                    $siswa->tugas = null;
                    $siswa->nilai_uts = null;
                    $siswa->nilai_uas = null;
                    $siswa->nilai_akhir = null;
                    $siswa->keterangan = null;
                    $siswa->grade = null;
                    $siswa->nilai_id = null;
                }
            });
        }
        // Jika memilih "Semua Kelas" atau "Semua Mapel" atau "Semua Tahun"
        elseif ($request->filled('kelas_id') || $request->filled('mata_pelajaran_id') || $request->filled('tahun_ajaran')) {
            // Build query untuk mendapatkan siswa dengan filter yang dipilih
            $query = Siswa::query();
            
            // Filter kelas
            if ($request->filled('kelas_id') && $request->kelas_id != 'all') {
                $query->where('kelas_id', $request->kelas_id);
            }
            
            // Eager loading nilai dengan kondisi
            $query->with(['user', 'nilai' => function($q) use ($request) {
                if ($request->filled('mata_pelajaran_id') && $request->mata_pelajaran_id != 'all') {
                    $q->where('mata_pelajaran_id', $request->mata_pelajaran_id);
                }
                if ($request->filled('semester') && $request->semester != 'all') {
                    $q->where('semester', $request->semester);
                }
                if ($request->filled('tahun_ajaran') && $request->tahun_ajaran != 'all') {
                    $q->where('tahun_ajaran', $request->tahun_ajaran);
                }
            }]);
            
            $siswaList = $query->orderBy('nama')->get();
            
            // Map nilai data ke siswa
            $siswaList->each(function($siswa) use ($request) {
                $nilai = $siswa->nilai->first();
                if ($nilai) {
                    $siswa->kehadiran = $nilai->kehadiran;
                    $siswa->tugas = $nilai->tugas;
                    $siswa->nilai_uts = $nilai->nilai_uts;
                    $siswa->nilai_uas = $nilai->nilai_uas;
                    $siswa->nilai_akhir = $nilai->nilai_akhir;
                    $siswa->keterangan = $nilai->keterangan;
                    $siswa->grade = $nilai->grade;
                    $siswa->nilai_id = $nilai->id;
                } else {
                    $siswa->kehadiran = null;
                    $siswa->tugas = null;
                    $siswa->nilai_uts = null;
                    $siswa->nilai_uas = null;
                    $siswa->nilai_akhir = null;
                    $siswa->keterangan = null;
                    $siswa->grade = null;
                    $siswa->nilai_id = null;
                }
            });
        }

        return view('guru.nilai.index', compact(
            'guru',
            'kelasList',
            'mapelList',
            'tahunAjaranList',
            'siswaList'
        ));
    }

    /**
     * Get dynamic tahun ajaran list dari database dan generate tahun default.
     * 
     * @return array
     */
    private function getTahunAjaranList(): array
    {
        $tahunList = [];

        // Get from nilai table
        try {
            $tahunFromNilai = Nilai::select('tahun_ajaran')
                ->distinct()
                ->whereNotNull('tahun_ajaran')
                ->orderBy('tahun_ajaran', 'desc')
                ->pluck('tahun_ajaran')
                ->toArray();

            $tahunList = $tahunFromNilai;
        } catch (\Exception $e) {
            $tahunList = [];
        }

        // Generate tahun ajaran dari 2015 sampai 2030 (15 tahun ke belakang dan 5 tahun ke depan)
        $currentYear = date('Y');
        $startYear = 2015; // Mulai dari tahun 2015
        $endYear = $currentYear + 5; // Sampai 5 tahun ke depan
        
        $generatedYears = [];
        for ($year = $startYear; $year <= $endYear; $year++) {
            $tahunAjaran = $year . '/' . ($year + 1);
            $generatedYears[] = $tahunAjaran;
        }
        
        // Gabungkan dengan data dari database dan unique
        $allYears = array_unique(array_merge($tahunList, $generatedYears));
        
        // Sort descending
        rsort($allYears);

        return $allYears;
    }

    /**
     * Get Grade berdasarkan nilai akhir
     * 
     * @param float|null $nilaiAkhir
     * @return string
     */
    private function getGrade(?float $nilaiAkhir): string
    {
        if ($nilaiAkhir === null) {
            return '-';
        }
        
        if ($nilaiAkhir >= 90) {
            return 'A';
        } elseif ($nilaiAkhir >= 80) {
            return 'B';
        } elseif ($nilaiAkhir >= 70) {
            return 'C';
        } elseif ($nilaiAkhir >= 60) {
            return 'D';
        } else {
            return 'E';
        }
    }

    /**
     * Save all nilai for multiple students.
     */
    public function saveAllNilai(Request $request)
    {
        try {
            Log::info('Save All Nilai Request', [
                'kelas_id' => $request->kelas_id,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'semester' => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
                'has_nilai_data' => $request->has('nilai_data'),
                'nilai_data_length' => strlen($request->nilai_data ?? '')
            ]);

            $validator = Validator::make($request->all(), [
                'kelas_id' => 'required|exists:kelas,id',
                'mata_pelajaran_id' => 'required|exists:mapel,id',
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|string',
                'nilai_data' => 'required|json',
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed', $validator->errors()->toArray());
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak valid: ' . implode(', ', $validator->errors()->all())
                ], 422);
            }

            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester;
            $tahunAjaran = $request->tahun_ajaran;
            $nilaiData = json_decode($request->nilai_data, true);

            Log::info('Decoded nilai_data', ['data' => $nilaiData]);

            if (empty($nilaiData)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak ada data nilai yang dikirim.'
                ], 422);
            }

            $user = Auth::user();
            $guru = $user->guru;

            if (!$guru) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data guru tidak ditemukan.'
                ], 403);
            }

            // Check if this guru is assigned to teach this subject in this class
            $isValid = Jadwal::where('guru_id', $guru->id)
                ->where('kelas_id', $kelasId)
                ->where('mata_pelajaran_id', $mapelId)
                ->exists();

            if (!$isValid) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki akses untuk mengajar mata pelajaran ini di kelas tersebut.'
                ], 403);
            }

            DB::beginTransaction();

            $updatedCount = 0;
            $createdCount = 0;

            foreach ($nilaiData as $siswaId => $data) {
                if (!is_numeric($siswaId)) {
                    continue;
                }

                $kehadiran = isset($data['kehadiran']) && $data['kehadiran'] !== '' ? floatval($data['kehadiran']) : null;
                $tugas = isset($data['tugas']) && $data['tugas'] !== '' ? floatval($data['tugas']) : null;
                $uts = isset($data['uts']) && $data['uts'] !== '' ? floatval($data['uts']) : null;
                $uas = isset($data['uas']) && $data['uas'] !== '' ? floatval($data['uas']) : null;

                $values = array_filter([$kehadiran, $tugas, $uts, $uas], function($v) {
                    return $v !== null;
                });

                foreach ($values as $v) {
                    if ($v < 0 || $v > 100) {
                        DB::rollBack();
                        return response()->json([
                            'status' => 'error',
                            'message' => "Nilai untuk siswa ID {$siswaId} harus antara 0-100."
                        ], 422);
                    }
                }

                $nilaiAkhir = null;
                if ($kehadiran !== null || $tugas !== null || $uts !== null || $uas !== null) {
                    // Formula: (Kehadiran x 10%) + (Tugas x 20%) + (UTS x 30%) + (UAS x 40%)
                    $nilaiAkhir = ($kehadiran ?? 0) * 0.10 +
                                  ($tugas ?? 0) * 0.20 +
                                  ($uts ?? 0) * 0.30 +
                                  ($uas ?? 0) * 0.40;
                    $nilaiAkhir = round($nilaiAkhir, 2);
                }

                // Tentukan Keterangan dan Grade
                $keterangan = null;
                $grade = null;
                if ($nilaiAkhir !== null) {
                    $keterangan = $nilaiAkhir >= 70 ? 'Tuntas' : 'Tidak Tuntas';
                    $grade = $this->getGrade($nilaiAkhir);
                }

                $nilai = Nilai::where('siswa_id', $siswaId)
                    ->where('mata_pelajaran_id', $mapelId)
                    ->where('semester', $semester)
                    ->where('tahun_ajaran', $tahunAjaran)
                    ->first();

                if ($nilai) {
                    $nilai->kehadiran = $kehadiran;
                    $nilai->tugas = $tugas;
                    $nilai->nilai_uts = $uts;
                    $nilai->nilai_uas = $uas;
                    $nilai->nilai_akhir = $nilaiAkhir;
                    $nilai->keterangan = $keterangan;
                    $nilai->grade = $grade;
                    $nilai->save();
                    $updatedCount++;
                } else {
                    Nilai::create([
                        'siswa_id' => $siswaId,
                        'mata_pelajaran_id' => $mapelId,
                        'semester' => $semester,
                        'tahun_ajaran' => $tahunAjaran,
                        'kehadiran' => $kehadiran,
                        'tugas' => $tugas,
                        'nilai_uts' => $uts,
                        'nilai_uas' => $uas,
                        'nilai_akhir' => $nilaiAkhir,
                        'keterangan' => $keterangan,
                        'grade' => $grade,
                    ]);
                    $createdCount++;
                }
            }

            DB::commit();

            Log::info('Save All Nilai Success', [
                'updated' => $updatedCount,
                'created' => $createdCount
            ]);

            return response()->json([
                'status' => 'success',
                'message' => "Berhasil menyimpan {$updatedCount} data nilai diperbarui dan {$createdCount} data baru ditambahkan."
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Save All Nilai Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get siswa by kelas (AJAX).
     */
    public function getSiswaByKelas(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kelas_id' => 'required|exists:kelas,id',
                'mata_pelajaran_id' => 'required|exists:mapel,id',
                'semester' => 'nullable|string',
                'tahun_ajaran' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak valid.'
                ], 422);
            }

            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester ?? $this->getCurrentSemester();
            $tahunAjaran = $request->tahun_ajaran ?? $this->getCurrentTahunAjaran();

            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->with(['user', 'nilai' => function($query) use ($mapelId, $semester, $tahunAjaran) {
                    $query->where('mata_pelajaran_id', $mapelId)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran);
                }])
                ->orderBy('nama')
                ->get();

            $result = $siswaList->map(function($siswa) {
                $nilai = $siswa->nilai->first();
                return [
                    'id' => $siswa->id,
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis,
                    'foto' => $siswa->user ? $siswa->user->foto : null,
                    'kehadiran' => $nilai ? $nilai->kehadiran : null,
                    'tugas' => $nilai ? $nilai->tugas : null,
                    'nilai_uts' => $nilai ? $nilai->nilai_uts : null,
                    'nilai_uas' => $nilai ? $nilai->nilai_uas : null,
                    'nilai_akhir' => $nilai ? $nilai->nilai_akhir : null,
                    'keterangan' => $nilai ? $nilai->keterangan : null,
                    'grade' => $nilai ? $nilai->grade : null,
                    'nilai_id' => $nilai ? $nilai->id : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $result,
                'total' => $result->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mata pelajaran by guru (AJAX).
     */
    public function getMapelByGuru(Request $request)
    {
        try {
            $user = Auth::user();
            $guru = $user->guru;

            if (!$guru) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data guru tidak ditemukan.'
                ], 403);
            }

            // Get all mapel
            $mapelList = Mapel::orderBy('nama_mapel')->get();

            return response()->json([
                'success' => true,
                'data' => $mapelList
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display rekap nilai.
     */
    public function rekap(Request $request)
    {
        $user = Auth::user();
        $guru = $user->guru;

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::orderBy('nama_mapel')->get();
        $tahunAjaranList = $this->getTahunAjaranList();

        $rekapData = collect();

        if ($request->filled('kelas_id') && $request->filled('mata_pelajaran_id') && $request->filled('tahun_ajaran')) {
            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester ?? $this->getCurrentSemester();
            $tahunAjaran = $request->tahun_ajaran;

            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->with(['nilai' => function($query) use ($mapelId, $semester, $tahunAjaran) {
                    $query->where('mata_pelajaran_id', $mapelId)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran);
                }])
                ->orderBy('nama')
                ->get();

            $rekapData = $siswaList->map(function($siswa) {
                $nilai = $siswa->nilai->first();
                return [
                    'siswa' => $siswa,
                    'nilai' => $nilai,
                    'kehadiran' => $nilai ? $nilai->kehadiran : '-',
                    'tugas' => $nilai ? $nilai->tugas : '-',
                    'uts' => $nilai ? $nilai->nilai_uts : '-',
                    'uas' => $nilai ? $nilai->nilai_uas : '-',
                    'nilai_akhir' => $nilai ? $nilai->nilai_akhir : '-',
                    'keterangan' => $nilai ? $nilai->keterangan : 'Belum Dinilai',
                    'grade' => $nilai ? $nilai->grade : '-'
                ];
            });
        }

        return view('guru.nilai.rekap', compact(
            'guru',
            'kelasList',
            'mapelList',
            'tahunAjaranList',
            'rekapData'
        ));
    }

    /**
     * Download PDF rekap nilai.
     */
    public function downloadPDF(Request $request)
    {
        try {
            Log::info('Download PDF Request', $request->all());

            $validator = Validator::make($request->all(), [
                'kelas_id' => 'required|exists:kelas,id',
                'mata_pelajaran_id' => 'required|exists:mapel,id',
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|string',
            ]);

            if ($validator->fails()) {
                Log::error('PDF Validation Failed', $validator->errors()->toArray());
                return redirect()->back()->with('error', 'Parameter tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester;
            $tahunAjaran = $request->tahun_ajaran;

            $kelas = Kelas::find($kelasId);
            $mapel = Mapel::find($mapelId);

            if (!$kelas || !$mapel) {
                return redirect()->back()->with('error', 'Data kelas atau mata pelajaran tidak ditemukan.');
            }

            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->with(['nilai' => function($query) use ($mapelId, $semester, $tahunAjaran) {
                    $query->where('mata_pelajaran_id', $mapelId)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran);
                }])
                ->orderBy('nama')
                ->get();

            if ($siswaList->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data siswa untuk kelas ini.');
            }

            $rekapData = collect();
            foreach ($siswaList as $siswa) {
                $nilai = $siswa->nilai->first();
                
                $kehadiran = $nilai ? $nilai->kehadiran : '-';
                $tugas = $nilai ? $nilai->tugas : '-';
                $uts = $nilai ? $nilai->nilai_uts : '-';
                $uas = $nilai ? $nilai->nilai_uas : '-';
                $nilaiAkhir = $nilai ? $nilai->nilai_akhir : '-';
                $keterangan = $nilai ? ($nilai->keterangan ?? 'Belum Dinilai') : 'Belum Dinilai';
                $grade = $nilai ? ($nilai->grade ?? '-') : '-';

                $rekapData->push([
                    'siswa' => $siswa,
                    'kehadiran' => $kehadiran,
                    'tugas' => $tugas,
                    'uts' => $uts,
                    'uas' => $uas,
                    'nilai_akhir' => $nilaiAkhir,
                    'keterangan' => $keterangan,
                    'grade' => $grade,
                ]);
            }

            $user = Auth::user();
            $guru = $user->guru;
            $guruNama = $guru ? $guru->nama : $user->name;

            // PERBAIKAN: Data sekolah dengan alamat Rohomoni
            $sekolah = (object) [
                'nama_sekolah' => 'SMP NEGERI 66 MALUKU TENGAH',
                'alamat' => 'Jl. Wae Ira No. 123, Rohomoni, Kec. Pulau Haruku',
                'telepon' => '(0911) 1234567',
                'email' => 'info@smpn66malukutengah.sch.id',
            ];

            $data = [
                'rekapData' => $rekapData,
                'kelas' => $kelas,
                'mataPelajaran' => $mapel,
                'semester' => $semester,
                'tahun_ajaran' => $tahunAjaran,
                'guruNama' => $guruNama,
                'sekolah' => $sekolah,
                'kkm' => 70,
                // PERBAIKAN: Kota menjadi Rohomoni
                'kota' => 'Rohomoni',
                // PERBAIKAN: Nama Kepala Sekolah dan NIP yang benar
                'kepalaSekolah' => 'Acum Sangadji, S.Pd',
                'kepalaSekolahNip' => '197105091994122001',
            ];

            // PERUBAHAN: Menggunakan F4 landscape agar lebih luas
            $pdf = Pdf::loadView('guru.nilai.rekap-pdf', $data);
            $pdf->setPaper('f4', 'landscape');

            $kelasName = str_replace('/', '-', $kelas->nama_kelas ?? 'Kelas');
            $mapelName = str_replace('/', '-', $mapel->nama_mapel ?? 'Mapel');
            $tahunName = str_replace('/', '-', $tahunAjaran);
            
            $filename = 'Rekap_Nilai_' . $kelasName . '_' . $mapelName . '_' . $semester . '_' . $tahunName . '.pdf';
            
            Log::info('PDF Generated Successfully', ['filename' => $filename]);

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Download PDF Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel rekap nilai (CSV format).
     */
    public function downloadExcel(Request $request)
    {
        try {
            Log::info('Download Excel Request', $request->all());

            $validator = Validator::make($request->all(), [
                'kelas_id' => 'required|exists:kelas,id',
                'mata_pelajaran_id' => 'required|exists:mapel,id',
                'semester' => 'required|in:Ganjil,Genap',
                'tahun_ajaran' => 'required|string',
            ]);

            if ($validator->fails()) {
                Log::error('Excel Validation Failed', $validator->errors()->toArray());
                return redirect()->back()->with('error', 'Parameter tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            $kelasId = $request->kelas_id;
            $mapelId = $request->mata_pelajaran_id;
            $semester = $request->semester;
            $tahunAjaran = $request->tahun_ajaran;

            $kelas = Kelas::find($kelasId);
            $mapel = Mapel::find($mapelId);

            if (!$kelas || !$mapel) {
                return redirect()->back()->with('error', 'Data kelas atau mata pelajaran tidak ditemukan.');
            }

            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->with(['nilai' => function($query) use ($mapelId, $semester, $tahunAjaran) {
                    $query->where('mata_pelajaran_id', $mapelId)
                        ->where('semester', $semester)
                        ->where('tahun_ajaran', $tahunAjaran);
                }])
                ->orderBy('nama')
                ->get();

            if ($siswaList->isEmpty()) {
                return redirect()->back()->with('warning', 'Tidak ada data siswa untuk kelas ini.');
            }

            $kelasName = str_replace('/', '-', $kelas->nama_kelas ?? 'Kelas');
            $mapelName = str_replace('/', '-', $mapel->nama_mapel ?? 'Mapel');
            $tahunName = str_replace('/', '-', $tahunAjaran);
            
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="Nilai_' . $kelasName . '_' . $mapelName . '_' . $semester . '_' . $tahunName . '.csv"',
            ];

            $callback = function() use ($siswaList) {
                $handle = fopen('php://output', 'w');
                
                fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
                
                fputcsv($handle, [
                    'No',
                    'Nama Siswa',
                    'NIS',
                    'Kehadiran (10%)',
                    'Tugas (20%)',
                    'UTS (30%)',
                    'UAS (40%)',
                    'Nilai Akhir',
                    'Keterangan',
                    'Grade'
                ]);

                $no = 1;
                foreach ($siswaList as $siswa) {
                    $nilai = $siswa->nilai->first();
                    fputcsv($handle, [
                        $no++,
                        $siswa->nama,
                        $siswa->nis ?? '-',
                        $nilai && $nilai->kehadiran !== null ? $nilai->kehadiran : '-',
                        $nilai && $nilai->tugas !== null ? $nilai->tugas : '-',
                        $nilai && $nilai->nilai_uts !== null ? $nilai->nilai_uts : '-',
                        $nilai && $nilai->nilai_uas !== null ? $nilai->nilai_uas : '-',
                        $nilai && $nilai->nilai_akhir !== null ? number_format($nilai->nilai_akhir, 2) : '-',
                        $nilai ? ($nilai->keterangan ?? 'Belum Dinilai') : 'Belum Dinilai',
                        $nilai ? ($nilai->grade ?? '-') : '-'
                    ]);
                }

                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Download Excel Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal generate Excel: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'siswa_id' => 'required|exists:siswa,id',
                'mata_pelajaran_id' => 'required|exists:mapel,id',
                'semester' => 'required|string',
                'tahun_ajaran' => 'required|string',
                'kehadiran' => 'nullable|numeric|min:0|max:100',
                'tugas' => 'nullable|numeric|min:0|max:100',
                'nilai_uts' => 'nullable|numeric|min:0|max:100',
                'nilai_uas' => 'nullable|numeric|min:0|max:100',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $kehadiran = $request->kehadiran ?? 0;
            $tugas = $request->tugas ?? 0;
            $uts = $request->nilai_uts ?? 0;
            $uas = $request->nilai_uas ?? 0;
            
            // Formula: (Kehadiran x 10%) + (Tugas x 20%) + (UTS x 30%) + (UAS x 40%)
            $nilaiAkhir = ($kehadiran * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);
            $nilaiAkhir = round($nilaiAkhir, 2);

            $keterangan = $nilaiAkhir >= 70 ? 'Tuntas' : 'Tidak Tuntas';
            $grade = $this->getGrade($nilaiAkhir);

            $existingNilai = Nilai::where('siswa_id', $request->siswa_id)
                ->where('mata_pelajaran_id', $request->mata_pelajaran_id)
                ->where('semester', $request->semester)
                ->where('tahun_ajaran', $request->tahun_ajaran)
                ->first();

            if ($existingNilai) {
                return back()->with('warning', 'Nilai untuk siswa ini sudah ada. Silakan edit nilai yang ada.');
            }

            Nilai::create([
                'siswa_id' => $request->siswa_id,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'semester' => $request->semester,
                'tahun_ajaran' => $request->tahun_ajaran,
                'kehadiran' => $request->kehadiran,
                'tugas' => $request->tugas,
                'nilai_uts' => $request->nilai_uts,
                'nilai_uas' => $request->nilai_uas,
                'nilai_akhir' => $nilaiAkhir,
                'keterangan' => $keterangan,
                'grade' => $grade,
            ]);

            return redirect()->back()->with('success', 'Nilai berhasil disimpan untuk siswa.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kehadiran' => 'nullable|numeric|min:0|max:100',
                'tugas' => 'nullable|numeric|min:0|max:100',
                'nilai_uts' => 'nullable|numeric|min:0|max:100',
                'nilai_uas' => 'nullable|numeric|min:0|max:100',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $nilai = Nilai::findOrFail($id);

            $kehadiran = $request->kehadiran ?? 0;
            $tugas = $request->tugas ?? 0;
            $uts = $request->nilai_uts ?? 0;
            $uas = $request->nilai_uas ?? 0;
            
            // Formula: (Kehadiran x 10%) + (Tugas x 20%) + (UTS x 30%) + (UAS x 40%)
            $nilaiAkhir = ($kehadiran * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);
            $nilaiAkhir = round($nilaiAkhir, 2);

            $keterangan = $nilaiAkhir >= 70 ? 'Tuntas' : 'Tidak Tuntas';
            $grade = $this->getGrade($nilaiAkhir);

            $nilai->update([
                'kehadiran' => $request->kehadiran,
                'tugas' => $request->tugas,
                'nilai_uts' => $request->nilai_uts,
                'nilai_uas' => $request->nilai_uas,
                'nilai_akhir' => $nilaiAkhir,
                'keterangan' => $keterangan,
                'grade' => $grade,
            ]);

            return redirect()->back()->with('success', 'Nilai berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {
            $nilai = Nilai::findOrFail($id);
            $nilai->delete();

            return redirect()->back()->with('success', 'Nilai berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Edit the specified resource.
     */
    public function edit(int $id)
    {
        try {
            $nilai = Nilai::with(['siswa', 'mataPelajaran'])->findOrFail($id);
            
            $user = Auth::user();
            $guru = $user->guru;
            
            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }

            $isValid = Jadwal::where('guru_id', $guru->id)
                ->where('mata_pelajaran_id', $nilai->mata_pelajaran_id)
                ->whereHas('kelas', function($query) use ($nilai) {
                    $query->whereHas('siswa', function($q) use ($nilai) {
                        $q->where('id', $nilai->siswa_id);
                    });
                })
                ->exists();

            if (!$isValid) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit nilai ini.');
            }

            return view('guru.nilai.edit', compact('nilai'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get current semester.
     * 
     * @return string
     */
    private function getCurrentSemester(): string
    {
        $month = date('n');
        return ($month >= 1 && $month <= 6) ? 'Genap' : 'Ganjil';
    }

    /**
     * Get current tahun ajaran.
     * 
     * @return string
     */
    private function getCurrentTahunAjaran(): string
    {
        $year = date('Y');
        $month = date('n');
        if ($month >= 7) {
            return $year . '/' . ($year + 1);
        }
        return ($year - 1) . '/' . $year;
    }
}