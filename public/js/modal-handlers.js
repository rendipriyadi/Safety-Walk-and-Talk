document.addEventListener('DOMContentLoaded', function() {
    console.log('modal-handlers.js loaded');
    
    // Event delegation untuk foto modal
    $(document).on('click', 'img[data-bs-toggle="modal"][data-bs-target="#modalFotoFull"]', function() {
        const photosData = $(this).data('photos');
        console.log('Photos data:', photosData);
        
        const carouselInner = $('#photoCarousel .carousel-inner');
        carouselInner.empty(); // Hapus foto lama

        if (photosData && Array.isArray(photosData) && photosData.length > 0) {
            photosData.forEach((photoUrl, index) => {
                const activeClass = index === 0 ? 'active' : '';
                carouselInner.append(`
                    <div class="carousel-item ${activeClass}">
                        <img src="${photoUrl}" class="d-block w-100 img-fluid rounded" alt="Foto ${index+1}">
                    </div>
                `);
            });
        } else {
            // Fallback jika tidak ada data foto
            carouselInner.append(`
                <div class="carousel-item active">
                    <img src="/images/nophoto.jpg" class="d-block w-100 img-fluid rounded" alt="Foto tidak tersedia">
                </div>
            `);
        }
        
        // Tampilkan/sembunyikan tombol navigasi carousel
        $('#photoCarousel .carousel-control-prev, #photoCarousel .carousel-control-next').toggle(photosData && photosData.length > 1);
    });

    // Event delegation untuk modal penyelesaian
    $(document).on('click', '.lihat-penyelesaian-btn', function() {
        var id = $(this).data('id');
        var modalBody = $('#modalPenyelesaianBody');
        
        modalBody.html('<div class="text-center my-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Memuat data...</p></div>');
        
        $.get('/laporan/penyelesaian/' + id, function(res) {
            console.log('Response:', res); // Debug response
            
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
                        html += `<button class="carousel-control-prev" type="button" data-bs-target="#penyelesaianPhotoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#penyelesaianPhotoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>`;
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
                
                modalBody.html(html);
                
                // Inisialisasi carousel secara manual
                if (res.Foto && res.Foto.length > 0) {
                    new bootstrap.Carousel(document.getElementById('penyelesaianPhotoCarousel'), {
                        interval: 5000
                    });
                }
            } else {
                modalBody.html('<div class="alert alert-danger mb-0">Data penyelesaian tidak ditemukan.</div>');
            }
        }).fail(function(xhr, status, error) {
            console.error('Error:', error);
            modalBody.html('<div class="alert alert-danger mb-0">Gagal mengambil data penyelesaian. Silakan coba lagi.</div>');
        });
    });
    
    // SOLUSI UTAMA: Satu event handler terpusat untuk deskripsi modal
    // Hapus semua event handler duplikat dan gunakan hanya ini
    $(document).on('click', '.view-description', function(e) {
        e.preventDefault();
        console.log('View description clicked - Centralized handler');
        
        // Ambil deskripsi dari data attribute
        const description = $(this).data('description');
        console.log('Description data:', description);
        
        // Cari modal body
        const modalBody = document.getElementById('descriptionModalBody');
        if (modalBody) {
            modalBody.textContent = description;
            
            // Buka modal secara manual jika perlu
            const descModal = new bootstrap.Modal(document.getElementById('descriptionModal'));
            descModal.show();
        } else {
            console.error('Description modal body element not found!');
        }
    });
    
    // Pemeriksaan kondisi modal setelah ditutup - implementasi tunggal
    $(document).on('hidden.bs.modal', '.modal', function(e) {
        console.log('Modal hidden:', this.id);
        
        // Hanya bersihkan jika ini adalah modal terakhir yang tertutup
        if ($('.modal:visible').length === 0) {
            // Hapus backdrop modal dan kembalikan body ke normal
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
            console.log('Cleaned up modal elements');
        }
    });
    
    // Memastikan dropdown di aksi kolom bekerja dengan benar
    $(document).on('shown.bs.dropdown', '.dropdown', function() {
        // Memastikan dropdown tidak terpotong di tepi layar
        const dropdownMenu = $(this).find('.dropdown-menu');
        const rect = dropdownMenu[0].getBoundingClientRect();
        
        // Jika dropdown terpotong di sisi kanan
        if (rect.right > window.innerWidth) {
            dropdownMenu.addClass('dropdown-menu-end');
        }
        
        // Jika dropdown terpotong di bagian bawah
        if (rect.bottom > window.innerHeight) {
            const adjustment = rect.bottom - window.innerHeight + 10;
            dropdownMenu.css('transform', `translateY(-${adjustment}px)`);
        }
    });
});