@extends('layouts.main')

@section('title', 'Perbarui Laporan')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Laporan</h1>
    <div class="card p-4">
        <form action="{{ route('laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="Foto" class="form-label">Tambah Foto Baru:</label>
                <input type="file" class="form-control @error('Foto.*') is-invalid @enderror" id="Foto" name="Foto[]" multiple>
                @error('Foto.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @error('Foto')
                     <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                
                <div id="foto-preview-container" class="mt-2 d-flex flex-wrap gap-2"></div>
                <button type="button" class="btn btn-secondary mt-2" id="openCameraBtn">Ambil Foto</button>
                <div id="cameraContainer" style="display:none; margin-top:10px;">
                    <div class="camera-wrapper">
                        <video id="video" autoplay playsinline style="width: 100%; max-width: 500px; border-radius: 8px;"></video>
                        <canvas id="canvas" style="display: none;"></canvas>
                        <div class="d-flex justify-content-between mt-2">
                            <button type="button" class="btn btn-danger" id="closeCameraBtn">Tutup Kamera</button>
                            <button type="button" class="btn btn-success" id="captureBtn">Ambil Foto</button>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3">
                    <label class="form-label">Foto Saat Ini:</label>
                    <div id="current-photos" class="d-flex flex-wrap gap-2">
                        @if($laporan->Foto && is_array($laporan->Foto))
                            @forelse($laporan->Foto as $foto)
                                <div class="position-relative">
                                    <img src="{{ url('images/' . $foto) }}" alt="Foto" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                    <input type="hidden" name="existing_photos[]" value="{{ $foto }}">
                                    <button type="button" class="btn btn-danger btn-sm remove-photo" style="position:absolute; top:0; right:0;">&times;</button>
                                </div>
                            @empty
                                <p>Tidak ada foto yang diunggah.</p>
                            @endforelse
                        @endif
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="departemen" class="form-label">Target Inspection:</label>
                <select class="form-select" id="departemen" name="departemen_supervisor_id" required>
                    <option value="">Pilih Target Inspection</option>
                    <optgroup label="Area">
                        <option value="1" {{ $laporan->departemen_supervisor_id == 1 ? 'selected' : '' }}>Manufaktur</option>
                        <option value="2" {{ $laporan->departemen_supervisor_id == 2 ? 'selected' : '' }}>QC</option>
                        <option value="3" {{ $laporan->departemen_supervisor_id == 3 ? 'selected' : '' }}>Warehouse</option>
                    </optgroup>
                    <optgroup label="Station">
                        <option value="4" {{ $laporan->departemen_supervisor_id == 4 ? 'selected' : '' }}>LV Assembly</option>
                        <option value="5" {{ $laporan->departemen_supervisor_id == 5 ? 'selected' : '' }}>LV Box</option>
                        <option value="6" {{ $laporan->departemen_supervisor_id == 6 ? 'selected' : '' }}>LV Module</option>
                        <option value="7" {{ $laporan->departemen_supervisor_id == 7 ? 'selected' : '' }}>MV Assembly</option>
                        <option value="8" {{ $laporan->departemen_supervisor_id == 8 ? 'selected' : '' }}>Prefabrication</option>
                        <option value="9" {{ $laporan->departemen_supervisor_id == 9 ? 'selected' : '' }}>Packing</option>
                        <option value="10" {{ $laporan->departemen_supervisor_id == 10 ? 'selected' : '' }}>Tool Store</option>
                        <option value="11" {{ $laporan->departemen_supervisor_id == 11 ? 'selected' : '' }}>QC LV</option>
                        <option value="12" {{ $laporan->departemen_supervisor_id == 12 ? 'selected' : '' }}>QC MV</option>
                        <option value="13" {{ $laporan->departemen_supervisor_id == 13 ? 'selected' : '' }}>IQC</option>
                    </optgroup>
                </select>
            </div>

            <div class="mb-3">
                <label for="supervisor" class="form-label">Penanggung Jawab:</label>
                <input type="text" class="form-control" id="supervisor" value="{{ $laporan->departemenSupervisor->supervisor }}" readonly>
            </div>

            <div class="mb-3">
                <label for="kategori_masalah" class="form-label">Kategori Masalah:</label>
                <select class="form-select" id="kategori_masalah" name="kategori_masalah" required>
                    <option value="">Pilih Kategori Masalah</option>
                    <option value="Safety: Potensi Bahaya" {{ $laporan->kategori_masalah == 'Safety: Potensi Bahaya' ? 'selected' : '' }}>Safety: Potensi Bahaya</option>
                    <option value="5S: Ringkas, Rapi, Resik, Rawat, dan Rajin" {{ $laporan->kategori_masalah == '5S: Ringkas, Rapi, Resik, Rawat, dan Rajin' ? 'selected' : '' }}>5S: Ringkas, Rapi, Resik, Rawat, dan Rajin</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="deskripsi_masalah" class="form-label">Deskripsi Masalah:</label>
                <textarea class="form-control" id="deskripsi_masalah" name="deskripsi_masalah" rows="3" required>{{ $laporan->deskripsi_masalah }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tenggat_waktu" class="form-label">Tenggat Waktu:</label>
                <input type="date" class="form-control" id="tenggat_waktu" name="tenggat_waktu" value="{{ $laporan->tenggat_waktu }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status:</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Ditugaskan" {{ $laporan->status == 'Ditugaskan' ? 'selected' : '' }}>Ditugaskan</option>
                    <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Update</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Elements ---
    const fotoInput = document.getElementById('Foto');
    const previewContainer = document.getElementById('foto-preview-container');
    const currentPhotosContainer = document.getElementById('current-photos');
    const openCameraBtn = document.getElementById('openCameraBtn');
    const cameraContainer = document.getElementById('cameraContainer');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const closeCameraBtn = document.getElementById('closeCameraBtn');
    
    // --- State ---
    let fileStore = []; // Store untuk file baru
    let existingPhotos = []; // Store untuk foto yang sudah ada
    let stream = null;
    
    // Inisialisasi existing photos
    document.querySelectorAll('input[name="existing_photos[]"]').forEach(input => {
        existingPhotos.push(input.value);
    });
    
    // --- File Input Handling ---
    fotoInput.addEventListener('change', function(event) {
        const newFiles = Array.from(event.target.files);
        // Saat user memilih file, kombinasikan dengan file dari kamera
        const cameraFiles = fileStore.filter(f => f.name.startsWith('camera-'));
        addFiles([...cameraFiles, ...newFiles], true);
    });

    // --- Camera Handling ---
    openCameraBtn.addEventListener('click', async function () {
        cameraContainer.style.display = 'block';
        openCameraBtn.style.display = 'none';
        
        try {
            // Coba gunakan kamera belakang terlebih dahulu
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: "environment" } 
            });
        } catch (e) {
            try {
                // Fallback ke kamera depan jika kamera belakang tidak tersedia
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: true 
                });
            } catch (err) {
                alert('Tidak dapat mengakses kamera. Pastikan kamera diaktifkan dan izin diberikan.');
                stopCamera();
                return;
            }
        }
        
        if (stream) {
            video.srcObject = stream;
        }
    });

    captureBtn.addEventListener('click', function () {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function (blob) {
            const newFile = new File([blob], `camera-${Date.now()}.jpg`, { type: 'image/jpeg' });
            addFiles([newFile]); // Add camera photo to fileStore
        }, 'image/jpeg', 0.95);
    });

    closeCameraBtn.addEventListener('click', stopCamera);

    // --- Helper Functions ---
    function getTotalPhotos() {
        return fileStore.length + existingPhotos.length;
    }
    
    function addFiles(newFiles, isReplacement = false) {
        let combined = isReplacement ? newFiles : [...fileStore, ...newFiles];

        fileStore = combined;
        updateFileInput();
        renderPreviews();
        
        // Tombol kamera selalu tampil
        openCameraBtn.style.display = 'inline-block';
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        video.srcObject = null;
        cameraContainer.style.display = 'none';
        
        // Tombol kamera selalu tampil
        openCameraBtn.style.display = 'inline-block';
    }

    function renderPreviews() {
        previewContainer.innerHTML = '';
        fileStore.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgContainer = document.createElement('div');
                imgContainer.className = 'position-relative';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                
                const removeBtn = document.createElement('button');
                removeBtn.className = 'btn btn-danger btn-sm position-absolute';
                removeBtn.style.top = '0';
                removeBtn.style.right = '0';
                removeBtn.innerHTML = '&times;';
                removeBtn.type = 'button';
                removeBtn.addEventListener('click', function() {
                    fileStore = fileStore.filter((_, i) => i !== index);
                    updateFileInput();
                    renderPreviews();
                    
                    // Tombol kamera selalu tampil
                    openCameraBtn.style.display = 'inline-block';
                });
                
                imgContainer.appendChild(img);
                imgContainer.appendChild(removeBtn);
                previewContainer.appendChild(imgContainer);
            }
            reader.readAsDataURL(file);
        });
    }

    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        fileStore.forEach(file => dataTransfer.items.add(file));
        fotoInput.files = dataTransfer.files;
    }

    // Hapus foto yang ada
    document.querySelectorAll('.remove-photo').forEach(button => {
        button.addEventListener('click', function() {
            const photoContainer = this.closest('.position-relative');
            const fotoName = photoContainer.querySelector('input[type="hidden"]').value;

            // Hapus dari array existingPhotos
            existingPhotos = existingPhotos.filter(name => name !== fotoName);
            
            // Hapus dari DOM
            photoContainer.remove();
            
            // Tambah input hidden untuk foto yang dihapus
            const deletedPhotosInput = document.getElementById('deleted-photos');
            if (deletedPhotosInput) {
                deletedPhotosInput.value += `${fotoName},`;
            } else {
                const newDeletedPhotosInput = document.createElement('input');
                newDeletedPhotosInput.type = 'hidden';
                newDeletedPhotosInput.name = 'deleted_photos';
                newDeletedPhotosInput.id = 'deleted-photos';
                newDeletedPhotosInput.value = `${fotoName},`;
                document.querySelector('form').appendChild(newDeletedPhotosInput);
            }
            
            // Tombol kamera selalu tampil
            openCameraBtn.style.display = 'inline-block';
        });
    });
});
</script>
@endpush