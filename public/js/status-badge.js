/**
 * Helper functions to standardize status badges throughout the application
 */
document.addEventListener('DOMContentLoaded', function() {
    
    function initStatusBadges() {
        document.querySelectorAll('.badge[data-status]').forEach(badge => {
            const status = badge.getAttribute('data-status').toLowerCase();
            
            
            badge.classList.remove(
                'badge-primary', 
                'badge-success', 
                'badge-info', 
                'badge-warning', 
                'badge-danger',
                'badge-ditugaskan',
                'badge-selesai',
                'badge-pending'
            );
            
            
            switch(status) {
                case 'ditugaskan':
                    badge.classList.add('badge-ditugaskan');
                    break;
                case 'selesai':
                    badge.classList.add('badge-selesai');
                    break;
                case 'pending':
                    badge.classList.add('badge-pending');
                    break;
                case 'danger':
                case 'critical':
                    badge.classList.add('badge-danger');
                    break;
                default:
                    badge.classList.add('badge-secondary');
            }
        });
    }

    
    window.createStatusBadge = function(status) {
        const statusLC = status.toLowerCase();
        let badgeClass = 'badge-secondary';
        
        switch(statusLC) {
            case 'ditugaskan':
                badgeClass = 'badge-ditugaskan';
                break;
            case 'selesai':
                badgeClass = 'badge-selesai';
                break;
            case 'pending':
                badgeClass = 'badge-pending';
                break;
            case 'danger':
            case 'critical':
                badgeClass = 'badge-danger';
                break;
        }
        
        return `<span class="badge ${badgeClass}" data-status="${statusLC}">${status}</span>`;
    }

    
    initStatusBadges();
    
    
    if (typeof $.fn.dataTable !== 'undefined') {
        $(document).on('draw.dt', function() {
            initStatusBadges();
        });
    }
});