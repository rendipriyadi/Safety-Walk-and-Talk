document.addEventListener('DOMContentLoaded', function() {
    console.log('modal-handlers.js loaded');
    
    
    const descModal = document.getElementById('descriptionModal');
    console.log('Description modal found:', descModal ? 'yes' : 'no');
    
    
    const modalHandlers = {
        activeModals: [],
        
        
        register: function(modalId) {
            if (!this.activeModals.includes(modalId)) {
                this.activeModals.push(modalId);
                console.log(`Modal registered: ${modalId}`, this.activeModals);
            }
        },
        
        
        unregister: function(modalId) {
            this.activeModals = this.activeModals.filter(id => id !== modalId);
            console.log(`Modal unregistered: ${modalId}`, this.activeModals);
            
            
            if (this.activeModals.length === 0) {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                $('body').css('padding-right', '');
            }
        }
    };

    
    function fixBackdropIssue() {
        
        const bodyObserver = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'class') {
                    
                    if (document.body.classList.contains('modal-open') && document.querySelectorAll('.modal.show').length === 0) {
                        console.log('Detected modal-open but no visible modal, cleaning up...');
                        document.body.classList.remove('modal-open');
                        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                        document.body.style.paddingRight = '';
                        document.body.style.overflow = '';
                    }
                }
            });
        });
        
        bodyObserver.observe(document.body, { attributes: true });
        
        
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal') || 
                e.target.classList.contains('btn-close') || 
                e.target.getAttribute('data-bs-dismiss') === 'modal') {
                setTimeout(function() {
                    if (document.querySelectorAll('.modal.show').length === 0) {
                        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                        document.body.classList.remove('modal-open');
                        document.body.style.paddingRight = '';
                        document.body.style.overflow = '';
                    }
                }, 300); 
            }
        });
        
        
        document.body.addEventListener('hidden.bs.modal', function(e) {
            setTimeout(function() {
                if (document.querySelectorAll('.modal.show').length === 0) {
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.paddingRight = '';
                    document.body.style.overflow = '';
                }
            }, 50);
        }, true);
    }
    
    
    fixBackdropIssue();

    
    $(document).on('click', '.view-description', function(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('View description clicked');
        
        
        const description = $(this).data('description');
        console.log('Description data:', description);
        
        
        const modal = document.getElementById('descriptionModal');
        if (!modal) {
            console.error('Modal element not found!');
            alert('Modal untuk detail deskripsi tidak ditemukan!');
            return;
        }
        
        
        const modalBody = document.getElementById('descriptionModalBody');
        if (!modalBody) {
            console.error('Modal body element not found!');
            alert('Element body modal tidak ditemukan!');
            return;
        }
        
        
        modalBody.textContent = description;
        
        
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        
        
        modalHandlers.register('descriptionModal');
    });

    
    $(document).on('click', 'img[data-bs-toggle="modal"][data-bs-target="#modalFotoFull"]', function() {
        const photosData = $(this).data('photos');
        console.log('Photos data:', photosData);
        
        const carouselInner = $('#photoCarousel .carousel-inner');
        carouselInner.empty(); 
        
        const modal = document.getElementById('modalFotoFull');
        modalHandlers.register('modalFotoFull');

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
            
            carouselInner.append(`
                <div class="carousel-item active">
                    <img src="/images/nophoto.jpg" class="d-block w-100 img-fluid rounded" alt="Foto tidak tersedia">
                </div>
            `);
        }
        
        
        $('#photoCarousel .carousel-control-prev, #photoCarousel .carousel-control-next').toggle(photosData && photosData.length > 1);
    });

    
    $(document).on('click', '.lihat-penyelesaian-btn', function() {
        var id = $(this).data('id');
        var modalBody = $('#modalPenyelesaianBody');
        
        modalBody.html('<div class="text-center my-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Memuat data...</p></div>');
        modalHandlers.register('modalPenyelesaian');
        
        $.get('/laporan/penyelesaian/' + id, function(res) {
            if (res.success) {
                var html = '';
                
                
                if (res.Tanggal) {
                    html += `<div class="mb-3">
                        <h6 class="fw-bold">Tanggal Penyelesaian:</h6>
                        <p>${res.Tanggal}</p>
                    </div>`;
                }
                
                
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
                    
                    html += '</div>'; 
                } else {
                    html += '<p class="text-muted">Tidak ada foto penyelesaian.</p>';
                }
                
                html += '</div>'; 
                
                
                if (res.deskripsi_penyelesaian) {
                    html += `<div class="mb-3">
                        <h6 class="fw-bold">Deskripsi Penyelesaian:</h6>
                        <p style="white-space: pre-line;">${res.deskripsi_penyelesaian}</p>
                    </div>`;
                }
                
                modalBody.html(html);
                
                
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
    
    
    $(document).on('hidden.bs.modal', '.modal', function(e) {
        const modalId = this.id;
        console.log(`Modal hidden: ${modalId}`);
        
        
        modalHandlers.unregister(modalId);
    });
});