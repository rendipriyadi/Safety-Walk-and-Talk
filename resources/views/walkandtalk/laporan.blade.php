@extends('layouts.main')

@section('title', 'Buat Laporan Baru')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Laporan</h1>
    <div class="card p-4">
        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="Foto" class="form-label">Unggah Foto:</label>
                <input type="file" class="form-control @error('Foto.*') is-invalid @enderror" id="Foto" name="Foto[]" accept="image/*" multiple>
                @error('Foto.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="foto-preview-container" class="mt-2 d-flex flex-wrap gap-2"></div>
                <button type="button" class="btn btn-secondary mt-2" id="openCameraBtn">Ambil Foto</button>
                <div id="cameraContainer" style="display:none; margin-top:10px;">
                    <video id="video" autoplay playsinline style="width:100%; max-width:350px; border:1px solid #ccc; border-radius:8px;"></video>
                    <canvas id="canvas" style="display:none;"></canvas>
                    <div class="mt-2">
                        <button type="button" class="btn btn-success" id="captureBtn">Gunakan Foto</button>
                        <button type="button" class="btn btn-danger" id="closeCameraBtn">Tutup Kamera</button>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="departemen" class="form-label">Target Inspection:</label>
                <select class="form-select @error('departemen_supervisor_id') is-invalid @enderror" id="departemen" name="departemen_supervisor_id" required>
                    <option value="">Pilih Target Inspection</option>
                    <optgroup label="Area">
                        @foreach($departemens->where('is_group', true) as $dept)
                            @if(strpos($dept->departemen, 'LV') === false)
                                <option value="{{ $dept->id }}" {{ old('departemen_supervisor_id') == $dept->id ? 'selected' : '' }}>{{ $dept->departemen }}</option>
                            @endif
                        @endforeach
                    </optgroup>
                    <optgroup label="Station">
                        @foreach($departemens->where('is_group', false) as $dept)
                            @if(strpos($dept->departemen, 'LV') === false)
                                <option value="{{ $dept->id }}" {{ old('departemen_supervisor_id') == $dept->id ? 'selected' : '' }}>{{ $dept->departemen }}</option>
                            @endif
                        @endforeach
                    </optgroup>
                </select>
                @error('departemen_supervisor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="supervisor" class="form-label">Penanggung Jawab:</label>
                <input type="text" class="form-control" id="supervisor" name="supervisor" readonly>
            </div>

            <div class="mb-3">
                <label for="kategori_masalah" class="form-label">Kategori Masalah:</label>
                <select class="form-select @error('kategori_masalah') is-invalid @enderror" id="kategori_masalah" name="kategori_masalah" required>
                    <option value="">Pilih Kategori Masalah</option>
                    <option value="Safety: Potensi Bahaya" {{ old('kategori_masalah') == 'Safety: Potensi Bahaya' ? 'selected' : '' }}>Safety: Potensi Bahaya</option>
                    <option value="5S: Ringkas, Rapi, Resik, Rawat, dan Rajin" {{ old('kategori_masalah') == '5S: Ringkas, Rapi, Resik, Rawat, dan Rajin' ? 'selected' : '' }}>5S: Ringkas, Rapi, Resik, Rawat, dan Rajin</option>
                </select>
                @error('kategori_masalah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi_masalah" class="form-label">Deskripsi Masalah:</label>
                <textarea class="form-control @error('deskripsi_masalah') is-invalid @enderror" id="deskripsi_masalah" name="deskripsi_masalah" rows="3" required>{{ old('deskripsi_masalah') }}</textarea>
                @error('deskripsi_masalah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tenggat_waktu" class="form-label">Tenggat Waktu:</label>
                <input type="date" class="form-control @error('tenggat_waktu') is-invalid @enderror" id="tenggat_waktu" name="tenggat_waktu" value="{{ old('tenggat_waktu') }}" required>
                @error('tenggat_waktu')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary mt-4">Submit</button>
        </form>
    </div>
</div>

@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    let errorMessages = @json($errors->all());
    let formattedErrors = errorMessages.map(msg => `• ${msg}`).join('<br>');
    
    let toastBody = document.getElementById('mainToastBody');
    let toastEl = document.getElementById('mainToast');
    let toastIcon = document.getElementById('mainToastIcon');
    
    if (toastBody && toastEl && toastIcon) {
        toastBody.innerHTML = formattedErrors;
        toastEl.classList.remove('bg-success', 'bg-info', 'bg-warning');
        toastEl.classList.add('bg-danger');
        toastIcon.innerHTML = '<i class="fas fa-exclamation-circle text-danger fs-5"></i>';
        
        let toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
});
</script>
@endif

@if (session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    let toastBody = document.getElementById('mainToastBody');
    let toastEl = document.getElementById('mainToast');
    let toastIcon = document.getElementById('mainToastIcon');
    
    if (toastBody && toastEl && toastIcon) {
        toastBody.innerHTML = '{{ session('success') }}';
        toastEl.classList.remove('bg-danger', 'bg-info', 'bg-warning');
        toastEl.classList.add('bg-success');
        toastIcon.innerHTML = '<i class="fas fa-check-circle text-success fs-5"></i>';
        
        let toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
});
</script>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Elements ---
    const fotoInput = document.getElementById('Foto');
    const previewContainer = document.getElementById('foto-preview-container');
    const openCameraBtn = document.getElementById('openCameraBtn');
    const cameraContainer = document.getElementById('cameraContainer');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const closeCameraBtn = document.getElementById('closeCameraBtn');
    
    // --- State ---
    let fileStore = []; // The single source of truth for all files
    let stream = null;

    // --- File Input Handling ---
    fotoInput.addEventListener('change', function(event) {
        const newFiles = Array.from(event.target.files);
        // When user selects files, it replaces existing ones from the input,
        // so we combine our camera files with the new selection.
        const cameraFiles = fileStore.filter(f => f.name.startsWith('camera-'));
        addFiles([...cameraFiles, ...newFiles], true);
    });

    // --- Camera Handling ---
    openCameraBtn.addEventListener('click', async function () {
        cameraContainer.style.display = 'block';
        openCameraBtn.style.display = 'none';
        
        try {
            // Pertama coba gunakan kamera belakang
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: "environment" } 
            });
        } catch (e) {
            try {
                // Jika kamera belakang tidak tersedia, gunakan kamera depan
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: true 
                });
            } catch (err) {
                alert('Tidak dapat mengakses kamera. Pastikan Anda memberikan izin.');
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
    function addFiles(newFiles, isReplacement = false) {
        let combined = isReplacement ? newFiles : [...fileStore, ...newFiles];

        fileStore = combined;
        updateFileInput();
        renderPreviews();

        openCameraBtn.style.display = 'inline-block';
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        video.srcObject = null;
        cameraContainer.style.display = 'none';
        openCameraBtn.style.display = 'inline-block';
    }

    function renderPreviews() {
        previewContainer.innerHTML = '';
        fileStore.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewWrapper = document.createElement('div');
                previewWrapper.className = 'position-relative d-inline-block';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                img.className = 'img-thumbnail';

                const removeBtn = document.createElement('button');
                removeBtn.innerHTML = '&times;';
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 d-flex justify-content-center align-items-center';
                removeBtn.style.width = '20px';
                removeBtn.style.height = '20px';
                removeBtn.style.lineHeight = '1';
                removeBtn.onclick = function() {
                    fileStore.splice(index, 1);
                    updateFileInput();
                    renderPreviews();
                    
                    openCameraBtn.style.display = 'inline-block';
                };

                previewWrapper.appendChild(img);
                previewWrapper.appendChild(removeBtn);
                previewContainer.appendChild(previewWrapper);
            }
            reader.readAsDataURL(file);
        });
    }

    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        fileStore.forEach(file => dataTransfer.items.add(file));
        fotoInput.files = dataTransfer.files;
    }
});
</script>
@endpush