<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\laporan;
use App\Models\Penyelesaian;
use App\Models\DepartemenSupervisor; 
use App\Models\Area; 
use App\Models\PenanggungJawab; 
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Mail\LaporanDitugaskanSupervisor;
use App\Mail\LaporanDieditSupervisor;
use Illuminate\Support\Facades\Mail;

class laporanController extends Controller
{
    public function index()
    {
        $areas = Area::all();
        
        return view('walkandtalk.sejarah', compact('areas'));
    }

    public function create()
    {
        $areas = Area::with('penanggungJawabs')->get();
        return view('walkandtalk.laporan', compact('areas'));
    }

    public function store(Request $request)
    {
        $messages = [
            'area_id.required' => 'Area harus dipilih.',
            'kategori_masalah.required' => 'Kategori masalah harus dipilih.',
            'deskripsi_masalah.required' => 'Deskripsi masalah harus diisi.',
            'tenggat_waktu.required' => 'Tenggat waktu harus diisi.',
        ];

        $request->validate([
            'area_id' => 'required|exists:areas,id',
            'penanggung_jawab_id' => 'nullable|exists:penanggung_jawab,id',
            'kategori_masalah' => 'required|string',
            'deskripsi_masalah' => 'required|string',
            'tenggat_waktu' => 'required|date',
        ], $messages);

        $fotoFileNames = [];
        if ($request->hasFile('Foto')) {
            foreach ($request->file('Foto') as $foto) {
                $fileName = time() . '_' . $foto->getClientOriginalName();
                $foto->move(public_path('images'), $fileName);
                $fotoFileNames[] = $fileName;
            }
        }

        $laporan = laporan::create([
            'area_id' => $request->area_id,
            'penanggung_jawab_id' => $request->penanggung_jawab_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => 'Ditugaskan',
            'Foto' => count($fotoFileNames) > 0 ? $fotoFileNames : null,
        ]);

        $this->sendSupervisorNotifications($laporan);

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $laporan = laporan::with(['area', 'penanggungJawab'])->findOrFail($id);
        $areas = Area::with('penanggungJawabs')->get();
        return view('walkandtalk.edit', compact('laporan', 'areas'));
    }

    public function update(Request $request, $id)
    {
        $messages = [
            'area_id.required' => 'Area harus dipilih.',
            'kategori_masalah.required' => 'Kategori masalah harus dipilih.',
            'deskripsi_masalah.required' => 'Deskripsi masalah harus diisi.',
            'tenggat_waktu.required' => 'Tenggat waktu harus diisi.',
            'status.required' => 'Status harus dipilih.',
        ];

        $request->validate([
            'area_id' => 'required|exists:areas,id',
            'penanggung_jawab_id' => 'nullable|exists:penanggung_jawab,id',
            'kategori_masalah' => 'required|string',
            'deskripsi_masalah' => 'required|string',
            'tenggat_waktu' => 'required|date',
            'status' => 'required|string',
        ], $messages);

        $laporan = laporan::findOrFail($id);
        
        $oldData = [
            'area_id' => $laporan->area_id,
            'penanggung_jawab_id' => $laporan->penanggung_jawab_id,
            'kategori_masalah' => $laporan->kategori_masalah,
            'deskripsi_masalah' => $laporan->deskripsi_masalah,
            'tenggat_waktu' => $laporan->tenggat_waktu,
            'status' => $laporan->status,
        ];
        
        $oldArea = $laporan->area ? $laporan->area->name : '-';
        $oldPenanggungJawab = $laporan->penanggungJawab ? $laporan->penanggungJawab->name : '-';
        $existingPhotos = $request->input('existing_photos', []);
        $newlyUploadedPhotos = [];

        if ($request->hasFile('Foto')) {
            foreach ($request->file('Foto') as $foto) {
                $fileName = time() . '_' . $foto->getClientOriginalName();
                $foto->move(public_path('images'), $fileName);
                $newlyUploadedPhotos[] = $fileName;
            }
        }

        $allPhotos = array_merge($existingPhotos, $newlyUploadedPhotos);
        
        $oldPhotos = $laporan->Foto ?: [];
        $photosToDelete = array_diff($oldPhotos, $existingPhotos);
        foreach ($photosToDelete as $photo) {
            $filePath = public_path('images/' . $photo);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $laporan->update([
            'area_id' => $request->area_id,
            'penanggung_jawab_id' => $request->penanggung_jawab_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => $request->status,
            'Foto' => count($allPhotos) > 0 ? $allPhotos : null,
        ]);
        
        $perubahan = $this->detectChanges($oldData, [
            'area_id' => $request->area_id,
            'penanggung_jawab_id' => $request->penanggung_jawab_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => $request->status,
        ], $oldArea, $oldPenanggungJawab);
        
        $laporan = laporan::with(['area', 'penanggungJawab'])->find($id);

        if (!empty($perubahan)) {
            $this->sendEditNotifications($laporan, $perubahan);
        }

        if ($request->status == 'Ditugaskan') {
            $this->sendSupervisorNotifications($laporan);
        }

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $laporan = laporan::findOrFail($id);
            
            if ($laporan->penyelesaian) {
                if (!empty($laporan->penyelesaian->Foto) && is_array($laporan->penyelesaian->Foto)) {
                    foreach ($laporan->penyelesaian->Foto as $foto) {
                        $path = public_path('images/' . $foto);
                        if (file_exists($path)) {
                            unlink($path);
                        }
                    }
                }
                
                $laporan->penyelesaian->delete();
            }
            
            if (!empty($laporan->Foto) && is_array($laporan->Foto)) {
                foreach ($laporan->Foto as $foto) {
                    $path = public_path('images/' . $foto);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }
            
            $laporan->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error deleting laporan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function dashboard()
    {
        $totalLaporan = laporan::count();
        $laporanDitugaskan = laporan::where('status', 'Ditugaskan')->count();
        $laporanSelesai = laporan::where('status', 'Selesai')->count();
        $areas = Area::all();

        return view('walkandtalk.dashboard', compact(
            'totalLaporan',
            'laporanDitugaskan', 
            'laporanSelesai',
            'areas'
        ));
    }

    public function tindakan($id)
    {
        $laporan = laporan::with(['area', 'penanggungJawab'])->findOrFail($id);
        return view('walkandtalk.tindakan', compact('laporan'));
    }

    public function storeTindakan(Request $request, $id)
    {
        $rules = [
            'status' => 'required|string|in:Ditugaskan,Selesai'
        ];

        $messages = [
            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status harus salah satu dari: Ditugaskan, Selesai.'
        ];

        if ($request->status === 'Selesai') {
            $rules['Tanggal'] = 'required|date';
            $rules['deskripsi_penyelesaian'] = 'required|string';
            $rules['Foto'] = 'nullable|array';
            $rules['Foto.*'] = 'image|mimes:jpg,png,jpeg,gif,svg|max:2048';
            
            $messages['Tanggal.required'] = 'Tanggal penyelesaian harus diisi.';
            $messages['deskripsi_penyelesaian.required' ]= 'Deskripsi penyelesaian harus diisi.';
        }

        $request->validate($rules, $messages);

        $laporan = laporan::findOrFail($id);
        
        if ($request->status === 'Selesai') {
            $fotoFileNames = [];
            if ($request->hasFile('Foto')) {
                foreach ($request->file('Foto') as $file) {
                    $fileName = time() . '-' . $file->getClientOriginalName();
                    $file->move(public_path('images'), $fileName);
                    $fotoFileNames[] = $fileName;
                }
            }

            $penyelesaian = Penyelesaian::updateOrCreate(
                ['laporan_id' => $laporan->id],
                [
                    'Tanggal' => $request->Tanggal,
                    'Foto' => $fotoFileNames,
                    'deskripsi_penyelesaian' => $request->deskripsi_penyelesaian
                ]
            );
        }

        $laporan->update(['status' => $request->status]);

        return redirect()->route('dashboard')->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function dashboardDatatables(Request $request)
    {
        $query = laporan::with(['area', 'penanggungJawab', 'penyelesaian'])
            ->where('status', '!=', 'Selesai'); 
        
        $query = $this->applyFilters($request, $query);

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('Tanggal', function ($laporan) {
                return Carbon::parse($laporan->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY');
            })
            ->addColumn('foto', function ($laporan) {
                if (!empty($laporan->Foto) && is_array($laporan->Foto)) {
                    $foto = $laporan->Foto[0];
                    $fotoPath = asset('images/' . $foto);
                    $photoUrls = [];
                    foreach ($laporan->Foto as $foto) {
                        $photoUrls[] = asset('images/' . $foto);
                    }
                    $photoData = json_encode($photoUrls);
                    return '<img src="' . $fotoPath . '" alt="Foto Masalah" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalFotoFull" data-photos=\'' . $photoData . '\'>';
                }
                return '<span class="badge bg-secondary">Tidak ada foto</span>';
            })
            ->addColumn('departemen', function ($laporan) {
                $html = '';
                if ($laporan->area) {
                    $areaName = $laporan->area->name;
                    
                    if ($laporan->penanggungJawab) {
                        $stationName = $laporan->penanggungJawab->station;
                        
                        if (strtolower($areaName) === strtolower($stationName)) {
                            $html = '<span class="fw-bold">' . $areaName . '</span>';
                        } 
                        else if (stripos($stationName, $areaName) !== false) {
                            $html = '<span class="fw-bold">' . $areaName . ' (' . $stationName . ')</span>';
                        } 
                        else {
                            $html = '<span class="fw-bold">' . $areaName . ' (' . $stationName . ')</span>';
                        }
                    } else {
                        $html = '<span class="fw-bold">' . $areaName . '</span>';
                    }
                }
                return $html;
            })
            ->addColumn('deskripsi_masalah', function ($laporan) {
                $description = $laporan->deskripsi_masalah;
                $maxLength = 50; 
                
                if (strlen($description) > $maxLength) {
                    $shortDescription = substr($description, 0, $maxLength) . '...';
                    return '<div class="description-container">' . 
                           '<span class="short-description">' . e($shortDescription) . '</span>' .
                           '<button type="button" class="btn btn-sm btn-link view-description px-0 py-0 ms-1" ' .
                           'data-bs-toggle="modal" data-bs-target="#descriptionModal" ' .
                           'data-description="' . e($description) . '">' .
                           '<i class="fas fa-eye"></i> Lihat Detail</button>' .
                           '</div>';
                }
                
                return e($description);
            })
            ->addColumn('tenggat_waktu', function ($laporan) {
                return Carbon::parse($laporan->tenggat_waktu)->locale('id')->isoFormat('dddd, D MMMM YYYY');
            })
            ->addColumn('status', function ($laporan) {
                if ($laporan->status == 'Ditugaskan') {
                    return '<span class="badge bg-warning">Ditugaskan</span>';
                } else if ($laporan->status == 'Selesai') {
                    return '<span class="badge bg-success">Selesai</span>';
                }
                return '<span class="badge bg-secondary">' . $laporan->status . '</span>';
            })
            ->addColumn('penyelesaian', function ($laporan) {
                if ($laporan->penyelesaian) {
                    return '<button class="btn btn-sm btn-info lihat-penyelesaian-btn" data-bs-toggle="modal" data-bs-target="#modalPenyelesaian" data-id="' . $laporan->id . '"><i class="fas fa-eye"></i> Lihat</button>';
                }
                return '<a href="' . route('laporan.tindakan', $laporan->id) . '" class="btn btn-sm btn-primary"><i class="fas fa-tasks"></i> Tindakan</a>';
            })
            ->addColumn('aksi', function ($laporan) {
                $dropdownId = 'dropdown-' . $laporan->id;
                
                $dropdownHtml = '
                <div class="dropdown">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="' . $dropdownId . '" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i> Aksi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="' . $dropdownId . '">
                        <li><a class="dropdown-item" href="' . route('index.edit', $laporan->id) . '"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                        <li><button class="dropdown-item delete-btn" data-id="' . $laporan->id . '" data-delete-url="' . route('laporan.destroy', $laporan->id) . '" data-return-url="' . url()->current() . '"><i class="fas fa-trash me-2 text-danger"></i> Hapus</button></li>
                    </ul>
                </div>';
                
                return $dropdownHtml;
            })
            ->rawColumns(['foto', 'departemen', 'deskripsi_masalah', 'status', 'penyelesaian', 'aksi'])
            ->make(true);
    }

    public function sejarahDatatables(Request $request)
    {
        $query = laporan::with(['area', 'penanggungJawab', 'penyelesaian'])
            ->where('status', 'Selesai'); 
        
        $query = $this->applyFilters($request, $query);

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('Tanggal', function ($laporan) {
                return Carbon::parse($laporan->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY');
            })
            ->addColumn('foto', function ($laporan) {
                if (!empty($laporan->Foto) && is_array($laporan->Foto)) {
                    $foto = $laporan->Foto[0];
                    $fotoPath = asset('images/' . $foto);
                    $photoUrls = [];
                    foreach ($laporan->Foto as $foto) {
                        $photoUrls[] = asset('images/' . $foto);
                    }
                    $photoData = json_encode($photoUrls);
                    return '<img src="' . $fotoPath . '" alt="Foto Masalah" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalFotoFull" data-photos=\'' . $photoData . '\'>';
                }
                return '<span class="badge bg-secondary">Tidak ada foto</span>';
            })
            ->addColumn('departemen', function ($laporan) {
                $html = '';
                if ($laporan->area) {
                    $areaName = $laporan->area->name;
                    
                    if ($laporan->penanggungJawab) {
                        $stationName = $laporan->penanggungJawab->station;
                        
                        if (strtolower($areaName) === strtolower($stationName)) {
                            $html = '<span class="fw-bold">' . $areaName . '</span>';
                        } 
                        else if (stripos($stationName, $areaName) !== false) {
                            $html = '<span class="fw-bold">' . $areaName . ' (' . $stationName . ')</span>';
                        } 
                        else {
                            $html = '<span class="fw-bold">' . $areaName . ' (' . $stationName . ')</span>';
                        }
                    } else {
                        $html = '<span class="fw-bold">' . $areaName . '</span>';
                    }
                }
                return $html;
            })
            ->addColumn('deskripsi_masalah', function ($laporan) {
                \Log::info('Deskripsi masalah ID '.$laporan->id.': '.$laporan->deskripsi_masalah);
                
                $shortDesc = \Illuminate\Support\Str::limit($laporan->deskripsi_masalah, 50, '...');
                return '<div class="description-container">
                    <span class="short-description">'.$shortDesc.'</span>
                    <button class="btn btn-sm btn-link view-description" 
                        data-description="'.htmlspecialchars($laporan->deskripsi_masalah).'" 
                        data-bs-toggle="modal" 
                        data-bs-target="#descriptionModal">
                        Lihat Detail
                    </button>
                </div>';
            })
            ->addColumn('tenggat_waktu', function ($laporan) {
                return Carbon::parse($laporan->tenggat_waktu)->locale('id')->isoFormat('dddd, D MMMM YYYY');
            })
            ->addColumn('status', function ($laporan) {
                if ($laporan->status == 'Ditugaskan') {
                    return '<span class="badge bg-warning">Ditugaskan</span>';
                } else if ($laporan->status == 'Selesai') {
                    return '<span class="badge bg-success">Selesai</span>';
                }
                return '<span class="badge bg-secondary">' . $laporan->status . '</span>';
            })
            ->addColumn('penyelesaian', function ($laporan) {
                if ($laporan->penyelesaian) {
                    return '<button class="btn btn-sm btn-info lihat-penyelesaian-btn" data-bs-toggle="modal" data-bs-target="#modalPenyelesaian" data-id="' . $laporan->id . '"><i class="fas fa-eye"></i> Lihat</button>';
                }
                return '<a href="' . route('laporan.tindakan', $laporan->id) . '" class="btn btn-sm btn-primary"><i class="fas fa-tasks"></i> Tindakan</a>';
            })
            ->addColumn('aksi', function ($laporan) {
                $dropdownId = 'dropdown-' . $laporan->id;
                
                $dropdownHtml = '
                <div class="dropdown">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="' . $dropdownId . '" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i> Aksi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="' . $dropdownId . '">
                        <li><a class="dropdown-item" href="' . route('index.edit', $laporan->id) . '"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                        <li><button class="dropdown-item delete-btn" data-id="' . $laporan->id . '" data-delete-url="' . route('laporan.destroy', $laporan->id) . '" data-return-url="' . url()->current() . '"><i class="fas fa-trash me-2 text-danger"></i> Hapus</button></li>
                    </ul>
                </div>';
                
                return $dropdownHtml;
            })
            ->rawColumns(['foto', 'departemen', 'deskripsi_masalah', 'status', 'penyelesaian', 'aksi'])
            ->make(true);
    }

    public function getSupervisor($id)
    {
        $id = (int)$id;
        
        if ($id <= 3) { 
            $area = Area::with('penanggungJawabs')->find($id);
            
            if (!$area) {
                return response()->json([
                    'error' => 'Area tidak ditemukan'
                ], 404);
            }
            
            $supervisorNames = $area->penanggungJawabs->pluck('name')->toArray();
            return response()->json([
                'group_members' => $supervisorNames
            ]);
        } else {
            $penanggungJawab = PenanggungJawab::find($id);
            
            if (!$penanggungJawab) {
                return response()->json([
                    'error' => 'Penanggung jawab tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'group_members' => [$penanggungJawab->name]
            ]);
        }
    }

    public function getPenyelesaian($id)
    {
        $laporan = laporan::with('penyelesaian')->find($id);
        
        if (!$laporan || !$laporan->penyelesaian) {
            return response()->json(['success' => false]);
        }

        $penyelesaian = $laporan->penyelesaian;
        $fotoUrls = [];
        
        if (!empty($penyelesaian->Foto) && is_array($penyelesaian->Foto)) {
            foreach ($penyelesaian->Foto as $foto) {
                $fotoUrls[] = asset('images/' . $foto);
            }
        }

        return response()->json([
            'success' => true,
            'Tanggal' => Carbon::parse($penyelesaian->Tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
            'Foto' => $fotoUrls,
            'deskripsi_penyelesaian' => $penyelesaian->deskripsi_penyelesaian
        ]);
    }

    public function downloadSejarah(Request $request)
    {
        try {
            $query = laporan::with(['area', 'penanggungJawab', 'penyelesaian'])
                ->where('status', 'Selesai');
            
            $query = $this->applyFilters($request, $query);
            
            $laporan = $query->get();
            
            $periode = 'Semua Waktu';
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = Carbon::parse($request->start_date)->locale('id')->isoFormat('D MMMM YYYY');
                $endDate = Carbon::parse($request->end_date)->locale('id')->isoFormat('D MMMM YYYY');
                $periode = $startDate . ' - ' . $endDate;
            }
            
            $pdf = PDF::loadView('walkandtalk.pdf.laporan-selesai', compact('laporan', 'periode'));
            $pdf->setPaper('a4', 'landscape');
            
            return $pdf->download('Laporan-Safety-Walk-and-Talk-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengunduh laporan: ' . $e->getMessage());
        }
    }

    private function applyFilters(Request $request, $query)
    {
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
        }
        
        if ($request->filled('penanggung_jawab_id')) {
            $query->where('penanggung_jawab_id', $request->penanggung_jawab_id);
        }
        
        if ($request->filled('kategori')) {
            $query->where('kategori_masalah', $request->kategori);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('tenggat_bulan')) {
            $month = $request->tenggat_bulan;
            $query->whereMonth('tenggat_waktu', $month);
        }
        
        return $query;
    }

    /**
     * Helper method to send notifications to penanggung jawab
     */
    private function sendSupervisorNotifications($laporan)
    {
        try {
            $laporan = laporan::with(['area', 'penanggungJawab'])->find($laporan->id);
        
            $recipients = [];
        
            if ($laporan->penanggungJawab && $laporan->penanggungJawab->email) {
                $recipients[] = $laporan->penanggungJawab->email;
            } elseif ($laporan->area) {
                foreach ($laporan->area->penanggungJawabs as $pj) {
                    if ($pj->email) {
                        $recipients[] = $pj->email;
                    }
                }
            }
        
            $recipients = array_unique($recipients);
        
            foreach ($recipients as $email) {
                Mail::to($email)->send(new LaporanDitugaskanSupervisor($laporan));
            }
        } catch (\Exception $e) {
            \Log::error("Error sending notification email: " . $e->getMessage());
        }
    }

    /**
     * Deteksi perubahan yang terjadi pada laporan
     * 
     * @param array $oldData Data laporan lama
     * @param array $newData Data laporan baru
     * @param string $oldArea Nama area lama
     * @param string $oldPenanggungJawab Nama penanggung jawab lama
     * @return array
     */
    private function detectChanges(array $oldData, array $newData, string $oldArea, string $oldPenanggungJawab): array
    {
        $perubahan = [];
        
        $fieldNames = [
            'kategori_masalah' => 'Kategori Masalah',
            'deskripsi_masalah' => 'Deskripsi Masalah',
            'status' => 'Status',
            'tenggat_waktu' => 'Tenggat Waktu',
        ];
        
        if ($oldData['area_id'] != $newData['area_id']) {
            $newArea = Area::find($newData['area_id'])->name ?? '-';
            $perubahan['Area'] = [
                'old' => $oldArea,
                'new' => $newArea
            ];
        }
        
        if ($oldData['penanggung_jawab_id'] != $newData['penanggung_jawab_id']) {
            $newPJ = PenanggungJawab::find($newData['penanggung_jawab_id'])->name ?? '-';
            $perubahan['Penanggung Jawab'] = [
                'old' => $oldPenanggungJawab,
                'new' => $newPJ
            ];
        }
        
        foreach (['kategori_masalah', 'deskripsi_masalah', 'status'] as $field) {
            if ($oldData[$field] != $newData[$field]) {
                $perubahan[$fieldNames[$field]] = [
                    'old' => $oldData[$field],
                    'new' => $newData[$field]
                ];
            }
        }
        
        if ($oldData['tenggat_waktu'] != $newData['tenggat_waktu']) {
            $perubahan[$fieldNames['tenggat_waktu']] = [
                'old' => Carbon::parse($oldData['tenggat_waktu'])->format('d/m/Y'),
                'new' => Carbon::parse($newData['tenggat_waktu'])->format('d/m/Y')
            ];
        }
        
        return $perubahan;
    }

    /**
     * Helper method to send notifications about edited reports
     * 
     * @param laporan $laporan
     * @param array $perubahan
     */
    private function sendEditNotifications($laporan, array $perubahan)
    {
        try {
            $recipients = [];
            
            if ($laporan->penanggungJawab && $laporan->penanggungJawab->email) {
                $recipients[] = $laporan->penanggungJawab->email;
            } elseif ($laporan->area) {
                foreach ($laporan->area->penanggungJawabs as $pj) {
                    if ($pj->email) {
                        $recipients[] = $pj->email;
                    }
                }
            }
            
            $recipients = array_unique($recipients);
            
            foreach ($recipients as $email) {
                Mail::to($email)->send(new LaporanDieditSupervisor($laporan, $perubahan));
            }
        } catch (\Exception $e) {
            \Log::error("Error sending edit notification email: " . $e->getMessage());
        }
    }

    public function getPenanggungJawab($areaId)
    {
        $areaId = (int)$areaId;
        
        if ($areaId > 3) {
            $pj = PenanggungJawab::find($areaId);
            if (!$pj) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penanggung jawab tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'supervisors' => [$pj->name]
            ]);
        }
        
        $area = Area::find($areaId);
        
        if (!$area) {
            return response()->json([
                'success' => false,
                'message' => 'Area tidak ditemukan'
            ], 404);
        }
        
        $penanggungJawabs = $area->penanggungJawabs;
        $supervisors = $penanggungJawabs->pluck('name')->toArray();
        
        return response()->json([
            'success' => true,
            'supervisors' => $supervisors
        ]);
    }
}