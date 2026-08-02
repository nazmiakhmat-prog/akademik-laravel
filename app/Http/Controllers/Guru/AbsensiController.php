<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // Ambil data guru yang login
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
            }
            
            // Ambil jadwal mengajar guru ini - gunakan $jadwalList sesuai view
            $jadwalList = Jadwal::with(['kelas', 'mataPelajaran'])
                ->where('guru_id', $guru->id)
                ->get();
            
            // Ambil daftar kelas unik dari jadwal
            $kelasList = $jadwalList->pluck('kelas')->filter()->unique('id');
            
            // Ambil daftar mapel unik dari jadwal
            $mapelList = $jadwalList->pluck('mataPelajaran')->filter()->unique('id');
            
            // Filter request
            $kelasId = $request->input('kelas_id');
            $mapelId = $request->input('mapel_id');
            $tanggal = $request->input('tanggal', date('Y-m-d'));
            
            $siswaList = collect();
            $absensiList = collect();
            $selectedKelas = null;
            
            if ($kelasId) {
                // Cek apakah kelas ada
                $selectedKelas = \App\Models\Kelas::find($kelasId);
                
                if ($selectedKelas) {
                    // Ambil siswa berdasarkan kelas
                    $siswaList = Siswa::with('user')
                        ->where('kelas_id', $kelasId)
                        ->orderBy('nama', 'asc')
                        ->get();
                    
                    // Ambil absensi yang sudah ada untuk tanggal dan kelas ini
                    $absensiList = Absensi::where('id_kelas', $kelasId)
                        ->where('tanggal', $tanggal)
                        ->get()
                        ->keyBy('id_siswa');
                }
            }
            
            // Kirim $jadwalList ke view
            return view('guru.absensi.index', compact(
                'guru', 'kelasList', 'mapelList', 'siswaList', 'absensiList',
                'kelasId', 'mapelId', 'tanggal', 'jadwalList', 'selectedKelas'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@index: ' . $e->getMessage());
            return redirect()->route('guru.dashboard')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Store or update absensi.
     */
    public function store(Request $request)
    {
        try {
            // Validasi request
            $validated = $request->validate([
                'kelas_id' => 'required|exists:kelas,id',
                'tanggal' => 'required|date',
                'absensi' => 'required|array',
                'absensi.*.siswa_id' => 'required|exists:siswa,id',
                'absensi.*.status' => 'required|in:hadir,sakit,izin,alpha',
                'absensi.*.keterangan' => 'nullable|string|max:255',
            ]);
            
            DB::beginTransaction();
            
            $savedCount = 0;
            $updatedCount = 0;
            
            foreach ($request->absensi as $data) {
                // Pastikan data siswa_id dan status ada
                if (!isset($data['siswa_id']) || !isset($data['status'])) {
                    continue;
                }
                
                // Cek apakah data sudah ada
                $existingAbsensi = Absensi::where('id_siswa', $data['siswa_id'])
                    ->where('id_kelas', $request->kelas_id)
                    ->where('tanggal', $request->tanggal)
                    ->first();
                
                if ($existingAbsensi) {
                    // Update data yang sudah ada
                    $existingAbsensi->status = $data['status'];
                    $existingAbsensi->keterangan = $data['keterangan'] ?? null;
                    $existingAbsensi->save();
                    $updatedCount++;
                } else {
                    // Buat data baru
                    Absensi::create([
                        'id_siswa' => $data['siswa_id'],
                        'id_kelas' => $request->kelas_id,
                        'tanggal' => $request->tanggal,
                        'status' => $data['status'],
                        'keterangan' => $data['keterangan'] ?? null,
                    ]);
                    $savedCount++;
                }
            }
            
            DB::commit();
            
            $message = "Data absensi berhasil disimpan.";
            if ($savedCount > 0) {
                $message .= " {$savedCount} data baru ditambahkan.";
            }
            if ($updatedCount > 0) {
                $message .= " {$updatedCount} data diperbarui.";
            }
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }
            
            return redirect()->route('guru.absensi.index', [
                'kelas_id' => $request->kelas_id,
                'tanggal' => $request->tanggal
            ])->with('success', $message);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all())
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Validasi gagal: ' . implode(', ', $e->validator->errors()->all()));
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in AbsensiController@store: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified absensi.
     * 
     * @param int $id
     */
    public function show(int $id)
    {
        try {
            $absensi = Absensi::with(['siswa', 'kelas'])
                ->findOrFail($id);
            
            // Cek apakah guru ini memiliki akses ke kelas tersebut
            $user = Auth::user();
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data guru tidak ditemukan'
                ], 404);
            }
            
            // Cek apakah guru mengajar di kelas ini
            $hasAccess = Jadwal::where('guru_id', $guru->id)
                ->where('kelas_id', $absensi->id_kelas)
                ->exists();
            
            if (!$hasAccess) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke data absensi ini'
                ], 403);
            }
            
            return response()->json([
                'success' => true,
                'data' => $absensi
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@show: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified absensi.
     * 
     * @param int $id
     */
    public function edit(int $id)
    {
        // Method ini tidak diperlukan untuk fitur utama
        abort(404);
    }

    /**
     * Update the specified absensi in storage.
     * 
     * @param Request $request
     * @param int $id
     */
    public function update(Request $request, int $id)
    {
        // Method ini tidak diperlukan untuk fitur utama
        abort(404);
    }

    /**
     * Remove the specified absensi from storage.
     * 
     * @param int $id
     */
    public function destroy(int $id)
    {
        try {
            $absensi = Absensi::findOrFail($id);
            
            // Cek akses
            $user = Auth::user();
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data guru tidak ditemukan'
                    ], 403);
                }
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }
            
            $hasAccess = Jadwal::where('guru_id', $guru->id)
                ->where('kelas_id', $absensi->id_kelas)
                ->exists();
            
            if (!$hasAccess) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak memiliki akses untuk menghapus data ini'
                    ], 403);
                }
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus data ini');
            }
            
            $absensi->delete();
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data absensi berhasil dihapus'
                ]);
            }
            
            return redirect()->back()->with('success', 'Data absensi berhasil dihapus');
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@destroy: ' . $e->getMessage());
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get absensi data via AJAX.
     */
    public function getData(Request $request)
    {
        try {
            $jadwalId = $request->input('jadwal_id');
            $tanggal = $request->input('tanggal');
            
            if (!$jadwalId || !$tanggal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal dan tanggal harus dipilih'
                ], 400);
            }
            
            // Ambil data jadwal
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran'])->find($jadwalId);
            
            if (!$jadwal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal tidak ditemukan'
                ], 404);
            }
            
            // Ambil siswa berdasarkan kelas
            $siswaList = Siswa::where('kelas_id', $jadwal->kelas_id)
                ->orderBy('nama', 'asc')
                ->get();
            
            // Ambil absensi yang sudah ada
            $absensiList = Absensi::where('id_kelas', $jadwal->kelas_id)
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('id_siswa');
            
            // Format data untuk response
            $data = [];
            foreach ($siswaList as $siswa) {
                $absensi = $absensiList->get($siswa->id);
                $data[] = [
                    'siswa_id' => $siswa->id,
                    'nis' => $siswa->nis,
                    'nama' => $siswa->nama,
                    'jenis_kelamin' => $siswa->jenis_kelamin,
                    'status' => $absensi ? $absensi->status : '',
                    'keterangan' => $absensi ? $absensi->keterangan : ''
                ];
            }
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'kelas' => $jadwal->kelas->nama_kelas,
                'mapel' => $jadwal->mataPelajaran->nama_mapel,
                'tanggal' => $tanggal
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@getData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export absensi to PDF or Excel.
     * 
     * @param Request $request
     */
    public function export(Request $request)
    {
        try {
            $kelasId = $request->input('kelas_id');
            $tanggal = $request->input('tanggal');
            $format = $request->input('format', 'pdf');
            
            if (!$kelasId || !$tanggal) {
                return redirect()->back()->with('error', 'Pilih kelas dan tanggal terlebih dahulu.');
            }
            
            $kelas = \App\Models\Kelas::findOrFail($kelasId);
            $siswaList = Siswa::where('kelas_id', $kelasId)
                ->orderBy('nama')
                ->get();
            
            $absensiList = Absensi::where('id_kelas', $kelasId)
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('id_siswa');
            
            if ($format === 'pdf') {
                // Cek apakah package dompdf terinstall
                if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('guru.absensi.export-pdf', compact('kelas', 'siswaList', 'absensiList', 'tanggal'));
                    return $pdf->download('absensi-' . $kelas->nama_kelas . '-' . $tanggal . '.pdf');
                } else {
                    // Fallback ke CSV jika dompdf tidak terinstall
                    return $this->exportToCsv($kelas, $siswaList, $absensiList, $tanggal);
                }
            } else {
                // Export ke CSV
                return $this->exportToCsv($kelas, $siswaList, $absensiList, $tanggal);
            }
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@export: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengekspor data: ' . $e->getMessage());
        }
    }

    /**
     * Export to CSV.
     * 
     * @param mixed $kelas
     * @param mixed $siswaList
     * @param mixed $absensiList
     * @param string $tanggal
     */
    private function exportToCsv($kelas, $siswaList, $absensiList, string $tanggal)
    {
        // Create CSV file
        $filename = 'absensi-' . $kelas->nama_kelas . '-' . $tanggal . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // Add UTF-8 BOM for proper Excel encoding
        fputs($handle, "\xEF\xBB\xBF");
        
        // Add headers
        fputcsv($handle, ['No', 'NIS', 'Nama Siswa', 'Jenis Kelamin', 'Status', 'Keterangan']);
        
        // Add data
        $no = 1;
        foreach ($siswaList as $siswa) {
            $absensi = $absensiList->get($siswa->id);
            $statusMap = [
                'hadir' => 'Hadir',
                'sakit' => 'Sakit',
                'izin' => 'Izin',
                'alpha' => 'Alpha'
            ];
            $status = $absensi ? ($statusMap[$absensi->status] ?? $absensi->status) : 'Belum diisi';
            
            fputcsv($handle, [
                $no++,
                $siswa->nis,
                $siswa->nama,
                $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                $status,
                $absensi ? $absensi->keterangan : '-'
            ]);
        }
        
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);
        
        return response($csvContent)
            ->withHeaders([
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0',
            ]);
    }

    /**
     * Get absensi statistics for dashboard.
     * 
     * @param Request $request
     */
    public function statistics(Request $request)
    {
        try {
            $user = Auth::user();
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data guru tidak ditemukan'
                ], 404);
            }
            
            $bulan = $request->input('bulan', date('m'));
            $tahun = $request->input('tahun', date('Y'));
            
            // Ambil semua kelas yang diajar guru ini
            $kelasIds = Jadwal::where('guru_id', $guru->id)
                ->pluck('kelas_id')
                ->unique();
            
            $statistics = [
                'hadir' => 0,
                'sakit' => 0,
                'izin' => 0,
                'alpha' => 0,
                'total' => 0
            ];
            
            foreach ($kelasIds as $kelasId) {
                $stats = Absensi::where('id_kelas', $kelasId)
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->get();
                
                foreach ($stats as $stat) {
                    if (isset($statistics[$stat->status])) {
                        $statistics[$stat->status] += $stat->total;
                        $statistics['total'] += $stat->total;
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'data' => $statistics,
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@statistics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete absensi.
     * 
     * @param Request $request
     */
    public function bulkDelete(Request $request)
    {
        try {
            $request->validate([
                'kelas_id' => 'required|exists:kelas,id',
                'tanggal' => 'required|date',
                'confirmation' => 'required|accepted'
            ]);
            
            // Cek akses
            $user = Auth::user();
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
            }
            
            $hasAccess = Jadwal::where('guru_id', $guru->id)
                ->where('kelas_id', $request->kelas_id)
                ->exists();
            
            if (!$hasAccess) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kelas ini.');
            }
            
            $deleted = Absensi::where('id_kelas', $request->kelas_id)
                ->where('tanggal', $request->tanggal)
                ->delete();
            
            return redirect()->back()->with('success', "Berhasil menghapus {$deleted} data absensi.");
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@bulkDelete: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get rekap absensi per student for a period.
     * 
     * @param Request $request
     */
    public function rekap(Request $request)
    {
        try {
            $user = Auth::user();
            $guru = Guru::where('user_id', $user->id)->first();
            
            if (!$guru) {
                return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
            }
            
            $kelasId = $request->input('kelas_id');
            $bulan = $request->input('bulan', date('m'));
            $tahun = $request->input('tahun', date('Y'));
            
            // Ambil jadwal mengajar guru ini
            $jadwalList = Jadwal::with(['kelas'])
                ->where('guru_id', $guru->id)
                ->get();
            
            $kelasList = $jadwalList->pluck('kelas')->filter()->unique('id');
            $rekapData = collect();
            $selectedKelas = null;
            
            if ($kelasId) {
                $selectedKelas = \App\Models\Kelas::find($kelasId);
                
                if ($selectedKelas) {
                    $siswaList = Siswa::where('kelas_id', $kelasId)
                        ->orderBy('nama')
                        ->get();
                    
                    foreach ($siswaList as $siswa) {
                        $absensis = Absensi::where('id_siswa', $siswa->id)
                            ->where('id_kelas', $kelasId)
                            ->whereMonth('tanggal', $bulan)
                            ->whereYear('tanggal', $tahun)
                            ->get();
                        
                        $rekapData->push([
                            'siswa' => $siswa,
                            'hadir' => $absensis->where('status', 'hadir')->count(),
                            'sakit' => $absensis->where('status', 'sakit')->count(),
                            'izin' => $absensis->where('status', 'izin')->count(),
                            'alpha' => $absensis->where('status', 'alpha')->count(),
                            'total' => $absensis->count()
                        ]);
                    }
                }
            }
            
            return view('guru.absensi.rekap', compact(
                'guru', 'kelasList', 'rekapData', 'kelasId', 'bulan', 'tahun', 'selectedKelas'
            ));
            
        } catch (\Exception $e) {
            Log::error('Error in AbsensiController@rekap: ' . $e->getMessage());
            return redirect()->route('guru.absensi.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}