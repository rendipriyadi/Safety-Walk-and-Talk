$(document).ready(function() {
    if ($('#laporanTable').length) {
        var table = $('#laporanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: $('#laporanTable').data('url'),
                type: 'GET',
                error: function(xhr, error, thrown) {
                    console.error('DataTables error:', error);
                    alert('Gagal memuat data. Silakan refresh halaman.');
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'Tanggal', name: 'Tanggal' },
                { data: 'foto', name: 'foto', orderable: false, searchable: false },
                { data: 'departemen', name: 'area.name' }, // Update ke area.name
                { data: 'kategori_masalah', name: 'kategori_masalah', orderable: false },
                { data: 'deskripsi_masalah', name: 'deskripsi_masalah' },
                { data: 'tenggat_waktu', name: 'tenggat_waktu' },
                { data: 'status', name: 'status' },
                { data: 'penyelesaian', name: 'penyelesaian', orderable: false, searchable: false },
                { 
                    data: 'aksi', 
                    name: 'aksi', 
                    orderable: false, 
                    searchable: false,
                    render: function(data, type, row, meta) {
                        const dropdownId = 'dropdown-' + row.id;
                        
                        return `<div class="dropdown">
                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="${dropdownId}" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="${dropdownId}">
                                <li><a class="dropdown-item" href="/edit${row.id}"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                                <li><button class="dropdown-item delete-btn" data-id="${row.id}" data-delete-url="/laporan/${row.id}/delete" data-return-url="${window.location.pathname}"><i class="fas fa-trash me-2 text-danger"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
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
            }
        });

        // Refresh modal foto setelah data dimuat
        table.on('draw', function() {
            // Reinitialize modal triggers
            $('img[data-bs-toggle="modal"]').on('click', function() {
                var imgSrc = $(this).data('img-src');
                $('#imgPreviewFull').attr('src', imgSrc);
            });
        });
    }

    // DataTables untuk halaman sejarah
    if ($('#sejarahTable').length) {
        var ajaxUrl = $('#sejarahTable').data('url');
        $('#sejarahTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: ajaxUrl,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'Tanggal', name: 'Tanggal' },
                { data: 'foto', name: 'foto', orderable: false, searchable: false },
                { data: 'departemen', name: 'area.name' },
                { data: 'kategori_masalah', name: 'kategori_masalah', orderable: false, searchable: true },
                { data: 'deskripsi_masalah', name: 'deskripsi_masalah', searchable: true },
                { data: 'tenggat_waktu', name: 'tenggat_waktu' },
                { data: 'status', name: 'status', orderable: false, searchable: true },
                { data: 'penyelesaian', name: 'penyelesaian', orderable: false, searchable: false },
                { 
                    data: 'aksi', 
                    name: 'aksi', 
                    orderable: false, 
                    searchable: false,
                    render: function(data, type, row, meta) {
                        const dropdownId = 'dropdown-' + row.id;
                        
                        return `<div class="dropdown">
                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="${dropdownId}" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i> Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="${dropdownId}">
                                <li><a class="dropdown-item" href="/edit${row.id}"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                                <li><button class="dropdown-item delete-btn" data-id="${row.id}" data-delete-url="/laporan/${row.id}/delete" data-return-url="${window.location.pathname}"><i class="fas fa-trash me-2 text-danger"></i> Hapus</button></li>
                            </ul>
                        </div>`;
                    }
                }
            ],
            order: [[1, 'desc']],
            language: {
                processing: "Memuat...",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(disaring dari _MAX_ data)",
                zeroRecords: "Tidak ditemukan data yang sesuai",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            error: function (xhr, error, thrown) {
                alert('Gagal memuat data. Silakan refresh halaman.');
            }
        });
    }

    // Modal dinamis untuk melihat penyelesaian
    $(document).on('click', '.lihat-penyelesaian-btn', function() {
        var id = $(this).data('id');
        $.get('/laporan/penyelesaian/' + id, function(res) {
            if (res.success) {
                var html = '';
                
                // Bagian Tanggal
                if (res.Tanggal) {
                    html += `<div class="mb-3">
                        <h6 class="fw-bold">Tanggal Penyelesaian:</h6>
                        <p>${res.Tanggal}</p>
                    </div>`;
                }
                
                // Bagian Foto - Ubah menjadi carousel jika ada foto
                html += '<div class="mb-3">';
                html += '<h6 class="fw-bold">Foto Penyelesaian:</h6>';
                
                if (res.Foto && Array.isArray(res.Foto) && res.Foto.length > 0) {
                    html += '<div id="penyelesaianPhotoCarousel" class="carousel slide" data-bs-ride="carousel">';
                    html += '<div class="carousel-inner">';
                    
                    res.Foto.forEach((foto, index) => {
                        html += `<div class="carousel-item ${index === 0 ? 'active' : ''}">
                            <img src="${foto}" class="d-block w-100 img-fluid rounded" alt="Foto Penyelesaian ${index+1}">
                        </div>`;
                    });
                    
                    html += '</div>';
                    
                    // Tombol navigasi carousel jika lebih dari 1 foto
                    if (res.Foto.length > 1) {
                        html += `
                            <button class="carousel-control-prev" type="button" data-bs-target="#penyelesaianPhotoCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#penyelesaianPhotoCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        `;
                    }
                    
                    html += '</div>'; // end carousel
                } else {
                    html += '<p class="text-muted">Tidak ada foto penyelesaian.</p>';
                }
                
                html += '</div>'; // end div.mb-3 for photos
                
                // Bagian Deskripsi
                if (res.deskripsi_penyelesaian) {
                    html += `<div class="mb-3">
                        <h6 class="fw-bold">Deskripsi Penyelesaian:</h6>
                        <p style="white-space: pre-line;">${res.deskripsi_penyelesaian}</p>
                    </div>`;
                }
                
                $('#modalPenyelesaianBody').html(html);
                
                // Inisialisasi carousel secara manual jika diperlukan
                if (res.Foto && res.Foto.length > 0) {
                    new bootstrap.Carousel(document.getElementById('penyelesaianPhotoCarousel'), {
                        interval: 5000
                    });
                }
            } else {
                $('#modalPenyelesaianBody').html('<div class="alert alert-danger mb-0">Data penyelesaian tidak ditemukan.</div>');
            }
        }).fail(function() {
            $('#modalPenyelesaianBody').html('<div class="alert alert-danger mb-0">Gagal mengambil data penyelesaian. Silakan coba lagi.</div>');
        });
    });
});

// Jika ada fungsi formatting tanggal di JavaScript, ubah juga:

// Contoh fungsi formatter untuk tanggal Indonesia
function formatTanggalIndonesia(tanggal) {
    if (!tanggal) return '-';
    
    // Gunakan library seperti moment.js jika tersedia
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    
    return new Date(tanggal).toLocaleDateString('id-ID', options);
}