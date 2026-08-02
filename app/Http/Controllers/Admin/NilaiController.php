<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiImport;

class NilaiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Nilai::with(['siswa', 'mapel', 'siswa.kelas']);
        
        if ($request->filled('nama_siswa')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama_siswa . '%');
            });
        }
        
        if ($request->filled('nis')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nis', 'like', '%' . $request->nis . '%');
            });
        }
        
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $nilai = $query->latest()->paginate(20);
        
        $kelasList = Kelas::all();
        $semesterOptions = ['Ganjil', 'Genap'];
        $tahunAjaranOptions = ['2023/2024', '2024/2025', '2025/2026'];
        
        $totalNilai = Nilai::count();
        $totalSiswa = Siswa::count();
        $totalMapel = Mapel::count();
        
        return view('admin.nilai.index', compact(
            'nilai', 
            'kelasList',
            'semesterOptions',
            'tahunAjaranOptions',
            'totalNilai',
            'totalSiswa',
            'totalMapel'
        ));
    }

    public function create(): View
    {
        $siswa = Siswa::with('kelas')->get();
        $mapel = Mapel::all();

        return view('admin.nilai.create', compact('siswa', 'mapel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'mata_pelajaran_id' => 'required|exists:mapel,id',
            'semester'          => 'required|in:Ganjil,Genap',
            'tahun_ajaran'      => 'required|string',
            'kehadiran'         => 'required|numeric|min:0|max:100',
            'tugas'             => 'required|numeric|min:0|max:100',
            'nilai_uts'         => 'required|numeric|min:0|max:100',
            'nilai_uas'         => 'required|numeric|min:0|max:100',
        ]);

        $kehadiran = $request->kehadiran;
        $tugas = $request->tugas;
        $uts = $request->nilai_uts;
        $uas = $request->nilai_uas;
        
        $nilai_akhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
        $keterangan = $nilai_akhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';

        Nilai::create([
            'siswa_id'          => $request->siswa_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'semester'          => $request->semester,
            'tahun_ajaran'      => $request->tahun_ajaran,
            'kehadiran'         => $kehadiran,
            'tugas'             => $tugas,
            'nilai_uts'         => $uts,
            'nilai_uas'         => $uas,
            'nilai_akhir'       => $nilai_akhir,
            'keterangan'        => $keterangan,
        ]);

        return redirect()->route('admin.nilai.index')
                         ->with('success', 'Nilai berhasil disimpan!');
    }

    public function show(Nilai $nilai): View
    {
        $nilai->load(['siswa', 'mapel', 'siswa.kelas']);
        
        $kehadiran = $nilai->kehadiran ?? 0;
        $tugas = $nilai->tugas ?? 0;
        $uts = $nilai->nilai_uts ?? 0;
        $uas = $nilai->nilai_uas ?? 0;
        $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
        $nilai->nilai_akhir_display = number_format($nilaiAkhir, 2);
        $nilai->keterangan_display = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
        
        return view('admin.nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai): View
    {
        $siswa = Siswa::with('kelas')->get();
        $mapel = Mapel::all();

        return view('admin.nilai.edit', compact('nilai', 'siswa', 'mapel'));
    }

    public function update(Request $request, Nilai $nilai): RedirectResponse
    {
        $rules = [];
        $messages = [];

        if ($request->filled('siswa_id')) {
            $rules['siswa_id'] = 'required|exists:siswa,id';
        }

        if ($request->filled('mata_pelajaran_id')) {
            $rules['mata_pelajaran_id'] = 'required|exists:mapel,id';
        }

        if ($request->filled('semester')) {
            $rules['semester'] = 'required|in:Ganjil,Genap';
        }

        if ($request->filled('tahun_ajaran')) {
            $rules['tahun_ajaran'] = 'required|string';
        }

        $nilaiComponents = ['kehadiran', 'tugas', 'nilai_uts', 'nilai_uas'];
        $filledComponents = array_filter($nilaiComponents, function($field) use ($request) {
            return $request->filled($field);
        });

        if (count($filledComponents) > 0 && count($filledComponents) < 4) {
            return redirect()->back()
                ->with('error', 'Untuk mengupdate nilai, harap isi semua komponen (Kehadiran, Tugas, UTS, UAS) secara bersamaan atau kosongkan semua.')
                ->withInput();
        }

        if (count($filledComponents) == 4) {
            foreach ($filledComponents as $field) {
                $rules[$field] = 'required|numeric|min:0|max:100';
            }
        }

        $request->validate($rules, $messages);

        $data = [];

        if ($request->filled('siswa_id')) {
            $data['siswa_id'] = $request->siswa_id;
        }

        if ($request->filled('mata_pelajaran_id')) {
            $data['mata_pelajaran_id'] = $request->mata_pelajaran_id;
        }

        if ($request->filled('semester')) {
            $data['semester'] = $request->semester;
        }

        if ($request->filled('tahun_ajaran')) {
            $data['tahun_ajaran'] = $request->tahun_ajaran;
        }

        if (count($filledComponents) == 4) {
            $kehadiran = $request->kehadiran;
            $tugas = $request->tugas;
            $uts = $request->nilai_uts;
            $uas = $request->nilai_uas;

            $data['kehadiran'] = $kehadiran;
            $data['tugas'] = $tugas;
            $data['nilai_uts'] = $uts;
            $data['nilai_uas'] = $uas;

            $nilai_akhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            $data['nilai_akhir'] = $nilai_akhir;
            $data['keterangan'] = $nilai_akhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
        }

        if (empty($data)) {
            return redirect()->route('admin.nilai.index')
                ->with('info', 'Tidak ada data yang diubah.');
        }

        try {
            $nilai->update($data);

            return redirect()->route('admin.nilai.index')
                ->with('success', 'Nilai berhasil diperbarui!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate nilai: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Nilai $nilai): RedirectResponse
    {
        $nilai->delete();

        return redirect()->route('admin.nilai.index')
                         ->with('success', 'Nilai berhasil dihapus!');
    }

    public function downloadPDF(Request $request)
    {
        $query = Nilai::with(['siswa', 'mapel', 'siswa.kelas']);
        
        if ($request->filled('nama_siswa')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama_siswa . '%');
            });
        }
        
        if ($request->filled('nis')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nis', 'like', '%' . $request->nis . '%');
            });
        }
        
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $nilai = $query->orderBy('created_at', 'desc')->get();
        
        foreach ($nilai as $item) {
            $kehadiran = $item->kehadiran ?? 0;
            $tugas = $item->tugas ?? 0;
            $uts = $item->nilai_uts ?? 0;
            $uas = $item->nilai_uas ?? 0;
            
            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            $item->keterangan_display = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
            $item->nilai_akhir_display = number_format($nilaiAkhir, 2);
        }
        
        $totalData = $nilai->count();
        $totalTuntas = $nilai->filter(function($item) {
            return $item->keterangan_display == 'Tuntas';
        })->count();
        $totalTidakTuntas = $totalData - $totalTuntas;
        
        $filterInfo = [
            'nama_siswa' => $request->nama_siswa,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id,
            'kelas_nama' => $request->filled('kelas_id') ? Kelas::find($request->kelas_id)?->nama_kelas : null,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran
        ];
        
        $pdf = Pdf::loadView('admin.nilai.pdf', compact('nilai', 'filterInfo', 'totalData', 'totalTuntas', 'totalTidakTuntas'));
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'data_nilai';
        if ($request->filled('nama_siswa')) {
            $filename .= '_' . $request->nama_siswa;
        }
        if ($request->filled('kelas_id')) {
            $kelas = Kelas::find($request->kelas_id);
            if ($kelas) {
                $filename .= '_kelas_' . $kelas->nama_kelas;
            }
        }
        if ($request->filled('semester')) {
            $filename .= '_semester_' . $request->semester;
        }
        if ($request->filled('tahun_ajaran')) {
            $filename .= '_' . str_replace('/', '-', $request->tahun_ajaran);
        }
        $filename .= '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function downloadAllPDF()
    {
        $nilai = Nilai::with(['siswa', 'mapel', 'siswa.kelas'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        foreach ($nilai as $item) {
            $kehadiran = $item->kehadiran ?? 0;
            $tugas = $item->tugas ?? 0;
            $uts = $item->nilai_uts ?? 0;
            $uas = $item->nilai_uas ?? 0;
            
            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            $item->keterangan_display = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
            $item->nilai_akhir_display = number_format($nilaiAkhir, 2);
        }
        
        $totalData = $nilai->count();
        $totalTuntas = $nilai->filter(function($item) {
            return $item->keterangan_display == 'Tuntas';
        })->count();
        $totalTidakTuntas = $totalData - $totalTuntas;
        
        $filterInfo = [];
        
        $pdf = Pdf::loadView('admin.nilai.pdf', compact('nilai', 'filterInfo', 'totalData', 'totalTuntas', 'totalTidakTuntas'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_nilai_semua_' . date('Y-m-d') . '.pdf');
    }

    public function downloadPDFPerSemester(string $semester, ?string $tahunAjaran = null)
    {
        $tahunAjaran = $tahunAjaran ?? date('Y') . '/' . (date('Y') + 1);
        
        $nilai = Nilai::with(['siswa', 'mapel', 'siswa.kelas'])
            ->where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->orderBy('created_at', 'desc')
            ->get();
        
        foreach ($nilai as $item) {
            $kehadiran = $item->kehadiran ?? 0;
            $tugas = $item->tugas ?? 0;
            $uts = $item->nilai_uts ?? 0;
            $uas = $item->nilai_uas ?? 0;
            
            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            $item->keterangan_display = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
            $item->nilai_akhir_display = number_format($nilaiAkhir, 2);
        }
        
        $totalData = $nilai->count();
        $totalTuntas = $nilai->filter(function($item) {
            return $item->keterangan_display == 'Tuntas';
        })->count();
        $totalTidakTuntas = $totalData - $totalTuntas;
        
        $filterInfo = [
            'semester' => $semester,
            'tahun_ajaran' => $tahunAjaran
        ];
        
        $pdf = Pdf::loadView('admin.nilai.pdf', compact('nilai', 'filterInfo', 'totalData', 'totalTuntas', 'totalTidakTuntas'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_nilai_semester_' . $semester . '_' . str_replace('/', '-', $tahunAjaran) . '.pdf');
    }

    /**
     * Menampilkan form import nilai
     */
    public function importForm(): View
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::orderBy('nama_mapel')->get();
        
        return view('admin.nilai.import', compact('kelasList', 'mapelList'));
    }

    /**
     * Proses import nilai dari file Excel
     */
    public function importNilai(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mapel,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string',
        ]);

        try {
            $import = new NilaiImport(
                $request->mata_pelajaran_id,
                $request->kelas_id,
                $request->semester,
                $request->tahun_ajaran
            );

            Excel::import($import, $request->file('file'));

            $errors = $import->getErrors();
            
            if (count($errors) > 0) {
                return redirect()->back()
                    ->with('warning', 'Import selesai dengan beberapa peringatan:')
                    ->with('import_errors', $errors);
            }

            return redirect()->route('admin.nilai.index')
                ->with('success', 'Data nilai berhasil diimport!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }

    /**
     * Download template import nilai
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_nilai.csv"',
        ];

        $callback = function() {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($handle, ['NIS', 'Tugas', 'UTS', 'UAS', 'Kehadiran']);
            fputcsv($handle, ['3112172408', '80', '75', '85', '90']);
            fputcsv($handle, ['3112172409', '70', '65', '75', '80']);
            fputcsv($handle, ['3112172410', '90', '85', '95', '100']);
            
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download Excel data nilai
     */
    public function downloadExcel(Request $request)
    {
        $query = Nilai::with(['siswa', 'mapel', 'siswa.kelas']);
        
        if ($request->filled('nama_siswa')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama_siswa . '%');
            });
        }
        
        if ($request->filled('nis')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nis', 'like', '%' . $request->nis . '%');
            });
        }
        
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $nilai = $query->orderBy('created_at', 'desc')->get();
        
        // Buat file CSV
        $filename = 'data_nilai';
        if ($request->filled('nama_siswa')) {
            $filename .= '_' . $request->nama_siswa;
        }
        if ($request->filled('kelas_id')) {
            $kelas = Kelas::find($request->kelas_id);
            if ($kelas) {
                $filename .= '_kelas_' . $kelas->nama_kelas;
            }
        }
        if ($request->filled('semester')) {
            $filename .= '_semester_' . $request->semester;
        }
        if ($request->filled('tahun_ajaran')) {
            $filename .= '_' . str_replace('/', '-', $request->tahun_ajaran);
        }
        $filename .= '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($nilai) {
            $handle = fopen('php://output', 'w');
            
            // Tambahkan BOM untuk UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header kolom
            fputcsv($handle, [
                'No',
                'Nama Siswa',
                'NIS',
                'Kelas',
                'Mata Pelajaran',
                'Semester',
                'Tahun Ajaran',
                'Tugas (20%)',
                'UTS (30%)',
                'UAS (40%)',
                'Kehadiran (10%)',
                'Nilai Akhir',
                'Keterangan'
            ]);
            
            $no = 1;
            foreach ($nilai as $item) {
                $kehadiran = $item->kehadiran ?? 0;
                $tugas = $item->tugas ?? 0;
                $uts = $item->nilai_uts ?? 0;
                $uas = $item->nilai_uas ?? 0;
                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                $keterangan = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
                
                fputcsv($handle, [
                    $no++,
                    $item->siswa->nama ?? '-',
                    $item->siswa->nis ?? '-',
                    $item->siswa->kelas->nama_kelas ?? '-',
                    $item->mapel->nama_mapel ?? '-',
                    $item->semester ?? '-',
                    $item->tahun_ajaran ?? '-',
                    number_format($tugas, 2),
                    number_format($uts, 2),
                    number_format($uas, 2),
                    number_format($kehadiran, 2),
                    number_format($nilaiAkhir, 2),
                    $keterangan
                ]);
            }
            
            fclose($handle);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}