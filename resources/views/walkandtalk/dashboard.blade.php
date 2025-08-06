@extends('layouts.main')

@section('title', 'Beranda Utama')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex align-items-center mt-4 mb-4 flex-wrap gap-2">
        <h1 class="mb-0">Dashboard</h1>
        <div class="mx-3 h1 mb-0 text-muted d-none d-md-block">|</div>
        <div class="datetime h1 mb-0"></div>
    </div>

    <!-- Filter Panel -->
    <div class="mb-3">
        @include('components.filter-panel', ['areas' => $areas, 'showStatusFilter' => true])
    </div>

    <!-- Statistik Cards -->
    <div class="dashboard-cards mb-4">
        <div class="stats-card card-blue">
            <h3>TOTAL LAPORAN</h3>
            <div class="number">{{ $totalLaporan }}</div>
        </div>
        <div class="stats-card card-yellow">
            <h3>LAPORAN DITUGASKAN</h3>
            <div class="number">{{ $laporanDitugaskan }}</div>
        </div>
        <div class="stats-card card-red">
            <h3>LAPORAN SELESAI</h3>
            <div class="number">{{ $laporanSelesai }}</div>
        </div>
    </div>

    <!-- Table -->
    <div class="card p-3">
        <div class="table-responsive">
            <table id="laporanTable" class="table table-bordered table-striped w-100" data-url="{{ route('dashboard.datatables') }}">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Foto</th>
                        <th>Area/Station</th>
                        <th>Kategori Masalah</th>
                        <th>Deskripsi Masalah</th>
                        <th>Tenggat Waktu</th>
                        <th>Status</th>
                        <th>Penyelesaian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Preview Foto Full -->
<div class="modal fade" id="modalFotoFull" tabindex="-1" aria-labelledby="modalFotoFullLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body text-center p-0">
        <div id="photoCarousel" class="carousel slide">
          <div class="carousel-inner">
            <!-- Carousel items will be injected here -->
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#photoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#photoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal untuk Deskripsi Masalah Lengkap -->
<div class="modal fade description-modal" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="descriptionModalLabel">Detail Deskripsi Masalah</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="descriptionModalBody">
        <!-- Content will be loaded dynamically -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Penyelesaian -->
<div class="modal fade" id="modalPenyelesaian" tabindex="-1" aria-labelledby="modalPenyelesaianLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPenyelesaianLabel">Detail Penyelesaian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalPenyelesaianBody">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ensureFilterButton() {
    var filterBtn = $('#filterIconBtn');
    if (filterBtn.length && $('.dataTables_filter').length) {
        if (!$.contains($('.dataTables_filter')[0], filterBtn[0])) {
            $('.dataTables_filter label').before(filterBtn.show());
        } else {
            filterBtn.show();
        }
    }
}

$(document).ready(function() {
    const originalUrl = $('#laporanTable').data('url');
    
    window.refreshTable = function(filters = null) {
        if ($.fn.DataTable.isDataTable('#laporanTable')) {
            $('#laporanTable').DataTable().destroy();
        }
        let ajaxUrl = originalUrl;
        if (filters) {
            const params = new URLSearchParams();
            if (filters.start_date) params.append('start_date', filters.start_date);
            if (filters.end_date) params.append('end_date', filters.end_date);
            if (filters.area_id) params.append('area_id', filters.area_id);
            if (filters.penanggung_jawab_id) params.append('penanggung_jawab_id', filters.penanggung_jawab_id);
            if (filters.kategori) params.append('kategori', filters.kategori);
            if (filters.status) params.append('status', filters.status);
            if (filters.tenggat_bulan) params.append('tenggat_bulan', filters.tenggat_bulan);
            ajaxUrl = `${originalUrl}?${params.toString()}`;
        }
        var table = $('#laporanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: ajaxUrl,
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'Tanggal', name: 'Tanggal'},
                {data: 'foto', name: 'foto', orderable: false, searchable: false},
                {data: 'departemen', name: 'area.name'}, // Ubah ini ke area.name
                {data: 'kategori_masalah', name: 'kategori_masalah', orderable: false},
                {
                    data: 'deskripsi_masalah', 
                    name: 'deskripsi_masalah',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            if (data.length > 50) {
                                // Untuk tampilan, potong teks dan tambahkan tombol lihat detail
                                var shortText = data.substr(0, 50) + '...';
                                return '<div class="description-cell">' +
                                       '<span class="text-truncate-custom custom-tooltip">' + 
                                       shortText +
                                       '<span class="tooltip-text">' + data + '</span>' +
                                       '</span>' +
                                       '</div>';
                            } else {
                                return data;
                            }
                        }
                        return data; // Untuk sorting/filtering, gunakan teks asli
                    }
                },
                {data: 'tenggat_waktu', name: 'tenggat_waktu'},
                {data: 'status', name: 'status'},
                {data: 'penyelesaian', name: 'penyelesaian', orderable: false, searchable: false, className: 'text-center align-middle'},
                {
                    data: 'aksi', 
                    name: 'aksi', 
                    orderable: false, 
                    searchable: false,
                    className: 'text-center align-middle',
                    render: function(data, type, row, meta) {
                        let editUrl = `/edit${row.id}`;
                        let deleteUrl = `/laporan/${row.id}/delete`;
                        
                        let editBtn = `<a href="${editUrl}" class="btn btn-sm btn-warning me-1 action-btn" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>`;
                        
                        let deleteBtn = `<button type="button" 
                            class="btn btn-sm btn-danger delete-btn action-btn"
                            data-id="${row.id}"
                            data-delete-url="${deleteUrl}"
                            data-return-url="${window.location.pathname}"
                            title="Hapus">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>`;
                        
                        return `<div class="d-flex justify-content-center action-btn-container">${editBtn}${deleteBtn}</div>`;
                    }
                }
            ],
            columnDefs: [
                {
                    targets: -1, // Kolom terakhir (Aksi)
                    className: 'dt-center',
                    width: '150px'
                },
                {
                    targets: 5, // Kolom deskripsi masalah (index 5)
                    className: 'description-column',
                    width: '200px'
                }
            ],
            order: [[1, 'desc']],
            language: {
                processing: "Memuat...",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data yang ditampilkan",
                infoFiltered: "(difilter dari _MAX_ total data)",
                zeroRecords: "Tidak ada data yang sesuai pencarian",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>rtip'
        });

        table.off('draw.dt'); // Hapus event handler lama untuk menghindari duplikasi
        table.on('draw.dt', function() {
            // Pindahkan event handler klik ke body untuk delegasi
            ensureFilterButton();
        });
    };

    // Gunakan event delegation untuk modal
    $(document).on('click', 'img[data-bs-toggle="modal"][data-bs-target="#modalFotoFull"]', function() {
        const photos = $(this).data('photos');
        const carouselInner = $('#photoCarousel .carousel-inner');
        carouselInner.empty(); // Hapus foto lama

        if (photos && Array.isArray(photos) && photos.length > 0) {
            photos.forEach((photoUrl, index) => {
                const activeClass = index === 0 ? 'active' : '';
                carouselInner.append(`
                    <div class="carousel-item ${activeClass}">
                        <img src="${photoUrl}" class="d-block w-100 img-fluid rounded shadow" style="max-height:80vh; object-fit: contain;" alt="Foto Laporan">
                    </div>
                `);
            });
        } else {
            // Fallback jika tidak ada data foto
            carouselInner.append(`
                <div class="carousel-item active">
                    <img src="{{ url('images/nophoto.jpg') }}" class="d-block w-100" alt="Foto tidak tersedia">
                </div>
            `);
        }
        // Tampilkan/sembunyikan tombol navigasi carousel
        $('#photoCarousel .carousel-control-prev, #photoCarousel .carousel-control-next').toggle(photos && photos.length > 1);
    });
    
    // Event handler untuk melihat deskripsi lengkap
    $(document).on('click', '.view-description', function(e) {
        e.preventDefault();
        var description = $(this).data('description');
        $('#descriptionModalBody').text(description);
        var descriptionModal = new bootstrap.Modal(document.getElementById('descriptionModal'));
        descriptionModal.show();
    });

    refreshTable(); // Panggil untuk memuat tabel pertama kali
    ensureFilterButton();
    $('.dataTables_filter').addClass('d-flex align-items-center gap-2');
    $('.dataTables_filter label').addClass('mb-0');
});

// Tambahkan di akhir script yang sudah ada
// Debug modal penyelesaian
$(document).on('click', '.lihat-penyelesaian-btn', function() {
    console.log('Tombol Lihat Penyelesaian diklik, ID:', $(this).data('id'));
});

// Debug modal foto
$(document).on('click', 'img[data-bs-toggle="modal"]', function() {
    console.log('Foto diklik, Photos data:', $(this).data('photos'));
});
</script>
@endpush

<style>
.filter-body {
    padding: 1rem;
    transition: max-height 0.3s ease, padding 0.3s;
    overflow: hidden;
    max-height: 1000px;
}
.filter-panel.collapsed .filter-body {
    max-height: 0 !important;
    padding: 0 !important;
    overflow: hidden;
}
@media (max-width: 767.98px) {
    .filter-panel .filter-body {
        max-height: 0;
        padding: 0;
        display: none;
    }
    .filter-panel.expanded .filter-body {
        display: block;
        max-height: 1000px;
        padding: 1rem;
    }
}
</style>