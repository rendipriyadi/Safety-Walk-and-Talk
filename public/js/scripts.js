document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const layoutSidenav = document.getElementById('layoutSidenav');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidenavNav = document.getElementById('layoutSidenav_nav');
    const content = document.getElementById('layoutSidenav_content');
    const body = document.body;
    let windowWidth = window.innerWidth;
    
    
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    
    function initSidebar() {
        if (windowWidth < 768) {
            
            body.classList.remove('sb-sidenav-toggled');
        } else {
            
            const savedState = localStorage.getItem('sb|sidebar-toggle');
            if (savedState === 'true') {
                body.classList.add('sb-sidenav-toggled');
            } else {
                body.classList.remove('sb-sidenav-toggled');
            }
        }
    }

    
    function toggleSidebar() {
        const isMobile = windowWidth < 768;
        
        if (isMobile) {
            
            if (body.classList.contains('sb-sidenav-toggled')) {
                body.classList.remove('sb-sidenav-toggled');
            } else {
                body.classList.add('sb-sidenav-toggled');
            }
        } else {
            
            if (body.classList.contains('sb-sidenav-toggled')) {
                body.classList.remove('sb-sidenav-toggled');
                localStorage.setItem('sb|sidebar-toggle', 'false');
            } else {
                body.classList.add('sb-sidenav-toggled');
                localStorage.setItem('sb|sidebar-toggle', 'true');
            }
        }
    }

    initSidebar();

    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (windowWidth < 768) {
                body.classList.remove('sb-sidenav-toggled');
            } else {
                body.classList.add('sb-sidenav-toggled');
                localStorage.setItem('sb|sidebar-toggle', 'true');
            }
        });
    }

    
    overlay.addEventListener('click', function() {
        if (windowWidth < 768 && body.classList.contains('sb-sidenav-toggled')) {
            body.classList.remove('sb-sidenav-toggled');
        }
    });

    
    window.addEventListener('resize', function() {
        const oldWidth = windowWidth;
        windowWidth = window.innerWidth;
        
        
        if (oldWidth >= 768 && windowWidth < 768) {
            body.classList.remove('sb-sidenav-toggled');
        } 
        
        else if (oldWidth < 768 && windowWidth >= 768) {
            const savedState = localStorage.getItem('sb|sidebar-toggle');
            if (savedState === 'true') {
                body.classList.add('sb-sidenav-toggled');
            } else {
                body.classList.remove('sb-sidenav-toggled');
            }
        }
    });

    
    function updateDateTime() {
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };

        const now = new Date();
        const dateTimeString = now.toLocaleDateString('id-ID', options)
            .replace(/\./g, ':')
            .replace('pukul', '');
        
        const datetimeElement = document.querySelector('.datetime');
        if (datetimeElement) {
            datetimeElement.textContent = dateTimeString;
        }
    }

    
    if (document.querySelector('.datetime')) {
        updateDateTime();
        setInterval(updateDateTime, 1000);
    }

    
    setTimeout(function() {
        window.scrollTo(0, 0);
    }, 100);
});