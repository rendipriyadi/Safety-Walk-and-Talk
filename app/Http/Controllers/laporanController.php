<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\laporan;
use App\Models\Penyelesaian;
use App\Models\DepartemenSupervisor;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Mail\LaporanDitugaskanSupervisor;
use Illuminate\Support\Facades\Mail;

class laporanController extends Controller
{
    public function index()
    {
        // Get all departments for filter
        $departemens = DepartemenSupervisor::all();
        
        return view('walkandtalk.sejarah', compact('departemens'));
    }

    public function create()
    {
        $departemens = DepartemenSupervisor::all();
        return view('walkandtalk.laporan', compact('departemens'));
    }

    public function store(Request $request)
    {
        $messages = [
            'Foto.*.image' => 'Semua file yang diunggah harus berupa gambar.',
            'Foto.*.mimes' => 'Format foto tidak valid. Gunakan: JPG, PNG, JPEG, GIF, SVG.',
            'Foto.*.max' => 'Ukuran setiap foto tidak boleh lebih dari 2MB.',
            // Hapus pesan untuk batasan jumlah foto
            'departemen_supervisor_id.required' => 'Mohon pilih departemen.',
            'kategori_masalah.required' => 'Mohon pilih kategori masalah.',
            'deskripsi_masalah.required' => 'Mohon berikan deskripsi masalah.',
            'tenggat_waktu.required' => 'Mohon tentukan tenggat waktu.',
        ];

        $request->validate([
            'Foto' => 'nullable|array', // Hapus max:5
            'Foto.*' => 'image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'departemen_supervisor_id' => 'required|exists:departemen_supervisors,id',
            'kategori_masalah' => 'required|string',
            'deskripsi_masalah' => 'required|string',
            'tenggat_waktu' => 'required|date',
        ], $messages);


        $fotoFileNames = [];
        if ($request->hasFile('Foto')) {
            foreach ($request->file('Foto') as $file) {
                $fileName = 'Foto-' . uniqid() . '.' . $file->extension();
                $file->move(public_path('images'), $fileName);
                $fotoFileNames[] = $fileName;
            }
        }

        $laporan = laporan::create([
            'Foto' => $fotoFileNames, // Langsung berikan array, model akan handle encoding
            'departemen_supervisor_id' => $request->departemen_supervisor_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => 'Ditugaskan',
        ]);

        // Kirim email ke supervisor
        $this->sendSupervisorNotifications($laporan);

        // Redirect dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $laporan = laporan::findOrFail($id);
        $departemens = DepartemenSupervisor::all();
        return view('walkandtalk.edit', compact('laporan', 'departemens'));
    }

    public function update(Request $request, $id)
    {
        $messages = [
            'Foto.*.image' => 'Semua file yang diunggah harus berupa gambar.',
            'Foto.*.mimes' => 'Format foto tidak valid. Gunakan: JPG, PNG, JPEG, GIF, SVG.',
            'Foto.*.max' => 'Ukuran setiap foto tidak boleh lebih dari 2MB.',
            'departemen_supervisor_id.required' => 'Mohon pilih departemen untuk menentukan penanggung jawab masalah.',
            'departemen_supervisor_id.exists' => 'Departemen yang dipilih tidak valid. Silakan pilih dari daftar yang tersedia.',
            'kategori_masalah.required' => 'Mohon pilih kategori masalah untuk klasifikasi yang tepat.',
            'deskripsi_masalah.required' => 'Mohon berikan deskripsi masalah agar dapat dipahami dengan jelas.',
            'tenggat_waktu.required' => 'Mohon tentukan tenggat waktu penyelesaian masalah.',
            'tenggat_waktu.date' => 'Format tanggal tenggat waktu tidak valid. Gunakan format yang sesuai.',
            'status.required' => 'Mohon pilih status terbaru dari laporan ini.'
        ];

        $request->validate([
            'Foto' => 'nullable|array',
            'Foto.*' => 'image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'departemen_supervisor_id' => 'required|exists:departemen_supervisors,id',
            'kategori_masalah' => 'required|string',
            'deskripsi_masalah' => 'required|string',
            'tenggat_waktu' => 'required|date',
            'status' => 'required|string',
        ], $messages);

        // Cari laporan berdasarkan ID
        $laporan = laporan::findOrFail($id);
        
        // Simpan data awal sebelum perubahan
        $oldData = [
            'departemen_supervisor_id' => $laporan->departemen_supervisor_id,
            'kategori_masalah' => $laporan->kategori_masalah,
            'deskripsi_masalah' => $laporan->deskripsi_masalah,
            'tenggat_waktu' => $laporan->tenggat_waktu,
            'status' => $laporan->status,
        ];
        
        // Simpan nama departemen lama untuk perbandingan
        $oldDepartemen = $laporan->departemenSupervisor ? $laporan->departemenSupervisor->departemen : '-';

        $existingPhotos = $request->input('existing_photos', []);
        $newlyUploadedPhotos = [];

        if ($request->hasFile('Foto')) {
            foreach ($request->file('Foto') as $file) {
                $fileName = 'foto_' . time() . '_' . uniqid() . '.' . $file->extension();
                $file->move(public_path('images'), $fileName);
                $newlyUploadedPhotos[] = $fileName;
            }
        }

        $allPhotos = array_merge($existingPhotos, $newlyUploadedPhotos);
        
        // Hapus file foto lama yang tidak ada di `existing_photos`
        $oldPhotos = $laporan->Foto ?: []; // Model sudah cast ke array
        $photosToDelete = array_diff($oldPhotos, $existingPhotos);
        foreach ($photosToDelete as $photo) {
            if (file_exists(public_path('images/' . $photo))) {
                unlink(public_path('images/' . $photo));
            }
        }

        // Perbarui data di database
        $laporan->update([
            'Foto' => $allPhotos,
            'departemen_supervisor_id' => $request->departemen_supervisor_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => $request->status,
        ]);
        
        // Lacak perubahan yang terjadi
        $perubahan = $this->detectChanges($oldData, [
            'departemen_supervisor_id' => $request->departemen_supervisor_id,
            'kategori_masalah' => $request->kategori_masalah,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'tenggat_waktu' => $request->tenggat_waktu,
            'status' => $request->status,
        ], $oldDepartemen);
        
        // Reload laporan untuk mendapatkan data relasi terbaru
        $laporan = laporan::with('departemenSupervisor')->find($id);

        // Kirim notifikasi perubahan jika ada perubahan
        if (!empty($perubahan)) {
            $this->sendEditNotifications($laporan, $perubahan);
        }

        // Kirim notifikasi jika status ditugaskan (tetap pertahankan logika ini)
        if ($request->status == 'Ditugaskan') {
            $this->sendSupervisorNotifications($laporan);
        }

        // Redirect dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        try {
            $laporan = laporan::findOrFail($id);
            
            // Hapus file foto jika ada
            if (!empty($laporan->Foto) && is_array($laporan->Foto)) {
                foreach ($laporan->Foto as $foto) {
                    $filePath = public_path('images/' . $foto);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }
            
            // Hapus penyelesaian terkait jika ada
            if ($laporan->penyelesaian) {
                // Hapus file foto penyelesaian jika ada
                if (!empty($laporan->penyelesaian->Foto) && is_array($laporan->penyelesaian->Foto)) {
                    foreach ($laporan->penyelesaian->Foto as $foto) {
                        $filePath = public_path('images/' . $foto);
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                    }
                }
                
                $laporan->penyelesaian->delete();
            }
            
            // Hapus laporan
            $laporan->delete();
            
            $referer = $request->input('ref', 'dashboard');
            $message = 'Laporan berhasil dihapus.';
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }
            
            return redirect()->route($referer)->with('success', $message);
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function dashboard()
    {
        // Hitung total laporan
        $totalLaporan = laporan::count();
        $laporanDitugaskan = laporan::where('status', 'Ditugaskan')->count();
        $laporanSelesai = laporan::where('status', 'Selesai')->count();

        // Get all departments for filter
        $departemens = DepartemenSupervisor::all();

        return view('walkandtalk.dashboard', compact(
            'totalLaporan',
            'laporanDitugaskan',
            'laporanSelesai',
            'departemens'
        ));
    }

    public function tindakan($id)
    {
        $laporan = laporan::findOrFail($id);
        return view('walkandtalk.tindakan', compact('laporan'));
    }

    public function storeTindakan(Request $request, $id)
    {
        $rules = [
            'status' => 'required|in:Ditugaskan,Selesai'
        ];

        $messages = [
            'status.required' => 'Status laporan harus dipilih.',
            'status.in' => 'Status harus Ditugaskan atau Selesai.'
        ];

        if ($request->status === 'Selesai') {
            $rules['Tanggal'] = 'required|date';
            $rules['deskripsi_penyelesaian'] = 'required|string';
            
            $messages['Tanggal.required'] = 'Tanggal penyelesaian harus diisi untuk status Selesai.';
            $messages['deskripsi_penyelesaian.required'] = 'Deskripsi penyelesaian harus diisi untuk status Selesai.';
        }

        $request->validate($rules, $messages);

        $laporan = laporan::findOrFail($id);
        
        if ($request->status === 'Selesai') {
            // Proses untuk status Selesai
            $fotoFileNames = [];
            if ($request->hasFile('Foto')) {
                foreach ($request->file('Foto') as $file) {
                    $fileName = 'Foto-' . uniqid() . '.' . $file->extension();
                    $file->move(public_path('images'), $fileName);
                    $fotoFileNames[] = $fileName;
                }
            }
            
            // Buat atau update record penyelesaian
            if ($laporan->penyelesaian) {
                $laporan->penyelesaian->update([
                    'Tanggal' => $request->Tanggal,
                    'Foto' => $fotoFileNames,
                    'deskripsi_penyelesaian' => $request->deskripsi_penyelesaian,
                ]);
            } else {
                Penyelesaian::create([
                    'laporan_id' => $laporan->id,
                    'Tanggal' => $request->Tanggal,
                    'Foto' => $fotoFileNames,
                    'deskripsi_penyelesaian' => $request->deskripsi_penyelesaian,
                ]);
            }
        }

        $laporan->update(['status' => $request->status]);

        return redirect()->route('dashboard')->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function dashboardDatatables(Request $request)
    {
        $query = laporan::with(['departemenSupervisor', 'penyelesaian'])
            ->where('status', '!=', 'Selesai');

        $query = $this->applyFilters($request, $query);

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('foto', function ($row) {
                $photos = $row->Foto; // Ini sudah array karena casting di model
                if (!empty($photos) && is_array($photos)) {
                    $firstPhotoUrl = asset('images/' . $photos[0]);
                    $photoUrls = array_map(function($photo) {
                        return asset('images/' . $photo);
                    }, $photos);
                    $photosJson = htmlspecialchars(json_encode($photoUrls), ENT_QUOTES, 'UTF-8');

                    return '<img src="' . $firstPhotoUrl . '" alt="Foto Laporan" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalFotoFull" data-photos=\'' . $photosJson . '\'>';
                }
                return '<img src="' . asset('images/nophoto.jpg') . '" alt="Foto tidak tersedia" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">';
            })
            ->addColumn('departemen', function ($row) {
                return $row->departemenSupervisor->departemen ?? '-';
            })
            ->editColumn('Tanggal', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
            })
            ->addColumn('status', function ($row) {
                $class = 'bg-secondary';
                if ($row->status == 'Ditugaskan') $class = 'bg-warning text-dark';
                if ($row->status == 'Proses') $class = 'bg-primary';
                if ($row->status == 'Selesai') $class = 'bg-success';
                return '<span class="badge ' . $class . '">' . $row->status . '</span>';
            })
            ->addColumn('penyelesaian', function ($row) {
                return '<a href="' . route('laporan.tindakan', $row->id) . '" class="btn btn-purple btn-sm">Tindakan</a>';
            })
            ->addColumn('aksi', function ($row) {
                $editBtn = '<a href="/edit' . $row->id . '" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>';
                $deleteBtn = '<button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '" data-delete-url="/laporan/' . $row->id . '/delete" data-return-url="' . url()->current() . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['foto', 'departemen', 'status', 'penyelesaian', 'aksi'])
            ->make(true);
    }

    public function sejarahDatatables(Request $request)
    {
        $query = laporan::with(['departemenSupervisor', 'penyelesaian'])
            ->where('status', 'Selesai');
        
        $query = $this->applyFilters($request, $query);

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('foto', function ($row) {
                $photos = $row->Foto; // Ini sudah array karena casting di model
                if (!empty($photos) && is_array($photos)) {
                    $firstPhotoUrl = asset('images/' . $photos[0]);
                    $photoUrls = array_map(function($photo) {
                        return asset('images/' . $photo);
                    }, $photos);
                    $photosJson = htmlspecialchars(json_encode($photoUrls), ENT_QUOTES, 'UTF-8');

                    return '<img src="' . $firstPhotoUrl . '" alt="Foto Laporan" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#modalFotoFull" data-photos=\'' . $photosJson . '\'>';
                }
                return '<img src="' . asset('images/nophoto.jpg') . '" alt="Foto tidak tersedia" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">';
            })
            ->editColumn('Tanggal', function ($row) {
                return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
            })
            ->addColumn('departemen', function ($row) {
                return $row->departemenSupervisor->departemen ?? '-';
            })
            ->addColumn('status', function ($row) {
                $class = 'bg-secondary';
                if ($row->status == 'Selesai') {
                    $class = 'bg-success';
                }
                return '<span class="badge ' . $class . '">' . $row->status . '</span>';
            })
            ->addColumn('penyelesaian', function ($row) {
                if ($row->penyelesaian) {
                    return '<button type="button" class="btn btn-info btn-sm lihat-penyelesaian-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#modalPenyelesaian">Lihat</button>';
                }
                return '-';
            })
            ->addColumn('aksi', function ($row) {
                $editBtn = '<a href="' . route('laporan.edit', $row->id) . '" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fas fa-edit"></i></a>';
                $deleteBtn = '<button type="button" class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '" data-delete-url="' . route('laporan.destroy', ['id' => $row->id, 'ref' => 'sejarah']) . '" title="Hapus"><i class="fas fa-trash"></i></button>';
                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['foto', 'status', 'penyelesaian', 'aksi'])
            ->make(true);
    }

    public function getSupervisor($id)
    {
        $departemen = DepartemenSupervisor::find($id);
        
        if (!$departemen) {
            return response()->json([
                'supervisor' => '-',
                'is_group' => false,
                'group_members' => []
            ]);
        }
        
        if ($departemen->is_group) {
            // Untuk departemen grup (seperti Manufaktur, LV, QC), tampilkan daftar group_members
            if (!empty($departemen->group_members) && is_array($departemen->group_members)) {
                $supervisorList = implode(', ', $departemen->group_members);
                return response()->json([
                    'supervisor' => $supervisorList,
                    'is_group' => true,
                    'group_members' => $departemen->group_members
                ]);
            }
        }
        
        return response()->json([
            'supervisor' => $departemen->supervisor,
            'is_group' => false,
            'group_members' => []
        ]);
    }

    public function getPenyelesaian($id)
    {
        $laporan = \App\Models\laporan::with('penyelesaian')->find($id);
        if (!$laporan || !$laporan->penyelesaian) {
            return response()->json(['success' => false, 'message' => 'Data penyelesaian tidak ditemukan.']);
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
            'Tanggal' => $penyelesaian->Tanggal ? Carbon::parse($penyelesaian->Tanggal)->format('d F Y') : 'N/A',
            'deskripsi_penyelesaian' => $penyelesaian->deskripsi_penyelesaian,
            'Foto' => $fotoUrls, // Kirim sebagai array URL yang sudah benar
        ]);
    }

    // Tambahkan method baru
    public function downloadSejarah(Request $request)
    {
        try {
            // Buat query dasar
            $query = laporan::with(['departemenSupervisor', 'penyelesaian'])
                      ->where('status', 'Selesai');
        
            // Terapkan filter jika ada
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            }
        
            if ($request->filled('departemen')) {
                $query->where('departemen_supervisor_id', $request->departemen);
            }
        
            if ($request->filled('kategori')) {
                $query->where('kategori_masalah', $request->kategori);
            }
        
            if ($request->filled('tenggat_bulan')) {
                $query->whereMonth('tenggat_waktu', $request->tenggat_bulan);
            }
        
            // Ambil data laporan
            $laporan = $query->orderBy('created_at', 'desc')->get();
        
            // Jika tidak ada data, tampilkan pesan
            if ($laporan->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data laporan selesai yang sesuai dengan filter.');
            }
        
            // Proses foto laporan - pastikan semua path valid
            foreach ($laporan as $item) {
                // Proses foto laporan
                $validPhotos = [];
                if ($item->Foto && is_array($item->Foto)) {
                    foreach ($item->Foto as $index => $foto) {
                        $photoPath = public_path('images/' . $foto);
                        if (file_exists($photoPath)) {
                            $validPhotos[] = $foto;
                        }
                    }
                }
                $item->validPhotos = $validPhotos;
                
                // Proses foto penyelesaian
                $validSolutionPhotos = [];
                if ($item->penyelesaian && $item->penyelesaian->Foto && is_array($item->penyelesaian->Foto)) {
                    foreach ($item->penyelesaian->Foto as $foto) {
                        $photoPath = public_path('images/' . $foto);
                        if (file_exists($photoPath)) {
                            $validSolutionPhotos[] = $foto;
                        }
                    }
                }
                if ($item->penyelesaian) {
                    $item->penyelesaian->validPhotos = $validSolutionPhotos;
                }
            }
            
            // Tentukan periode untuk nama file
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startFormatted = Carbon::parse($request->start_date)->format('d-m-Y');
                $endFormatted = Carbon::parse($request->end_date)->format('d-m-Y');
                // Gunakan 's/d' untuk tampilan di dalam PDF
                $periode = $startFormatted . ' s/d ' . $endFormatted;
                // Gunakan '_sd_' untuk nama file (hindari karakter ilegal)
                $periodeFileName = $startFormatted . '_sd_' . $endFormatted;
            } else {
                $periode = Carbon::now()->format('d-m-Y');
                $periodeFileName = $periode;
            }
        
            // Deteksi jika request berasal dari perangkat mobile
            $userAgent = $request->header('User-Agent');
            $isMobile = preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $userAgent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($userAgent, 0, 4));
        
            // Pilih template berdasarkan device
            $template = $isMobile ? 'walkandtalk.pdf.laporan-selesai-mobile' : 'walkandtalk.pdf.laporan-selesai';
            
            // Buat PDF dengan memastikan path disalve
            $pdf = PDF::loadView($template, compact('laporan', 'periode'));
            
            // Set opsi PDF untuk memastikan gambar bisa ditampilkan
            $pdf->setOptions([
                'isRemoteEnabled' => true, 
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'chroot' => public_path(),
                'defaultFont' => 'sans-serif',
                'dpi' => 120,
                'debugCss' => false,
                'enable_php' => true,
                'enable_javascript' => true,
                'images' => true,
            ]);
        
            if ($isMobile) {
                $pdf->setPaper('a4', 'portrait');
            } else {
                $pdf->setPaper('a4', 'landscape');
            }
            
            // Download file dengan nama yang sudah dimodifikasi
            return $pdf->download('Laporan_Safety_Walk_and_Talk_' . $periodeFileName . '.pdf');
        
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('PDF Download Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunduh laporan: ' . $e->getMessage());
        }
    }

    // Helper function untuk menerapkan filter pada query
    private function applyFilters(Request $request, $query)
    {
        // Filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        // Filter departemen
        if ($request->filled('departemen')) {
            $query->where('departemen_supervisor_id', $request->departemen);
        }
        
        // Filter kategori masalah
        if ($request->filled('kategori')) {
            $query->where('kategori_masalah', $request->kategori);
        }
        
        // Filter status (hanya pada dashboard)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter tenggat waktu berdasarkan bulan
        if ($request->filled('tenggat_bulan')) {
            $month = $request->tenggat_bulan;
            $query->whereMonth('tenggat_waktu', $month);
        }
        
        return $query;
    }

    /**
     * Helper method to send notifications to supervisors
     */
    private function sendSupervisorNotifications($laporan)
    {
        $supervisor = $laporan->departemenSupervisor;
        if (!$supervisor) {
            return;
        }

        if ($supervisor->is_group) {
            // Send emails to all supervisors in the group
            foreach ($supervisor->group_members as $member) {
                if (!empty($member['email'])) {
                    try {
                        Mail::to($member['email'])->send(new LaporanDitugaskanSupervisor($laporan));
                    } catch (\Exception $e) {
                        // Log error if email fails
                        \Log::error("Failed to send notification email to {$member['email']}: " . $e->getMessage());
                    }
                }
            }
        } else {
            // Send email to the single supervisor
            if ($supervisor->email) {
                try {
                    Mail::to($supervisor->email)->send(new LaporanDitugaskanSupervisor($laporan));
                } catch (\Exception $e) {
                    // Log error jika pengiriman email gagal
                    \Log::error("Gagal mengirim email notifikasi: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Deteksi perubahan yang terjadi pada laporan
     * 
     * @param array $oldData Data laporan lama
     * @param array $newData Data laporan baru
     * @param string $oldDepartemen Nama departemen lama
     * @return array
     */
    private function detectChanges(array $oldData, array $newData, string $oldDepartemen): array
    {
        $perubahan = [];
        
        // Buat nama-nama field yang lebih user-friendly
        $fieldNames = [
            'departemen_supervisor_id' => 'Departemen',
            'kategori_masalah' => 'Kategori Masalah',
            'deskripsi_masalah' => 'Deskripsi Masalah',
            'tenggat_waktu' => 'Tenggat Waktu',
            'status' => 'Status',
        ];
        
        // Periksa perubahan departemen (perlu query untuk mendapatkan nama departemen)
        if ($oldData['departemen_supervisor_id'] != $newData['departemen_supervisor_id']) {
            $newDepartemen = DepartemenSupervisor::find($newData['departemen_supervisor_id'])->departemen ?? '-';
            $perubahan[$fieldNames['departemen_supervisor_id']] = [
                'old' => $oldDepartemen,
                'new' => $newDepartemen
            ];
        }
        
        // Periksa perubahan pada field lainnya
        foreach (['kategori_masalah', 'deskripsi_masalah', 'status'] as $field) {
            if ($oldData[$field] != $newData[$field]) {
                $perubahan[$fieldNames[$field]] = [
                    'old' => $oldData[$field],
                    'new' => $newData[$field]
                ];
            }
        }
        
        // Periksa perubahan tanggal (format agar lebih mudah dibaca)
        if ($oldData['tenggat_waktu'] != $newData['tenggat_waktu']) {
            $perubahan[$fieldNames['tenggat_waktu']] = [
                'old' => \Carbon\Carbon::parse($oldData['tenggat_waktu'])->format('d-m-Y'),
                'new' => \Carbon\Carbon::parse($newData['tenggat_waktu'])->format('d-m-Y')
            ];
        }
        
        return $perubahan;
    }

    /**
     * Helper method to send notifications about edited reports
     * 
     * @param Laporan $laporan
     * @param array $perubahan
     */
    private function sendEditNotifications($laporan, array $perubahan)
    {
        $supervisor = $laporan->departemenSupervisor;
        if (!$supervisor) {
            return;
        }

        try {
            if ($supervisor->is_group) {
                // Jika supervisor adalah grup, kirim email ke alamat departemen
                if (!empty($supervisor->email)) {
                    Mail::to($supervisor->email)
                        ->send(new \App\Mail\LaporanDieditSupervisor($laporan, $perubahan));
                }
            } else {
                // Jika supervisor individual, kirim email ke supervisor
                if (!empty($supervisor->email)) {
                    Mail::to($supervisor->email)
                        ->send(new \App\Mail\LaporanDieditSupervisor($laporan, $perubahan));
                }
            }
        } catch (\Exception $e) {
            // Log error tapi jangan gagalkan proses utama
            \Log::error('Gagal mengirim email notifikasi edit: ' . $e->getMessage());
        }
    }
}