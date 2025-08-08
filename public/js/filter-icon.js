document.addEventListener('DOMContentLoaded', function() {
    const filterBtn = document.getElementById('filterIconBtn');
    const filterPanel = document.getElementById('floatingFilterPanel');
    const closeBtn = document.getElementById('closeFilterPanelBtn');

    
    let overlay = document.querySelector('.floating-filter-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'floating-filter-overlay';
        document.body.appendChild(overlay);
    }

    function openPanel() {
        filterPanel.style.display = 'block';
        overlay.style.display = 'block';
        if (closeBtn) closeBtn.style.display = 'block';
        
        if (window.innerWidth < 600) window.scrollTo({top: 0, behavior: 'smooth'});
    }
    function closePanel() {
        filterPanel.style.display = 'none';
        overlay.style.display = 'none';
        if (closeBtn) closeBtn.style.display = 'none';
    }

    if (filterBtn && filterPanel) {
        filterBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (filterPanel.style.display === 'block') {
                closePanel();
            } else {
                openPanel();
            }
        });
        overlay.addEventListener('click', closePanel);
        
        document.addEventListener('click', function(e) {
            if (!filterPanel.contains(e.target) && e.target !== filterBtn) {
                closePanel();
            }
        });
        if (closeBtn) {
            closeBtn.addEventListener('click', closePanel);
        }
    }

    
    function ensureFilterButton() {
        var filterBtn = $('#filterIconBtn');
        if (filterBtn.length && $('.dataTables_filter').length) {
            
            if (!$.contains($('.dataTables_filter')[0], filterBtn[0])) {
                $('.dataTables_filter').prepend(filterBtn.show());
            } else {
                filterBtn.show();
            }
        }
    }

    ensureFilterButton();
});