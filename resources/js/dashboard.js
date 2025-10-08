
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const content = document.querySelector('.content');
    const navbar = document.querySelector('.navbar');

    
    if (!sidebar && !sidebarToggle) {
        return; 
    }

    
    let sidebarState = localStorage.getItem('sidebarState') || 'expanded';
    
    
    if (window.innerWidth > 768) {
        if (sidebarState === 'collapsed' && sidebar) {
            sidebar.classList.add('collapsed');
            document.body.classList.add('sidebar-collapsed');
        } else if (sidebarState === 'hidden' && sidebar) {
            sidebar.classList.add('hidden');
            document.body.classList.add('sidebar-hidden');
        }
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                
                if (sidebar) sidebar.classList.toggle('show');
                if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
            } else {
                
                
                document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
                
                if (sidebar && sidebar.classList.contains('hidden')) {
                    
                    sidebar.classList.remove('hidden');
                    sidebar.classList.remove('collapsed');
                    sidebarState = 'expanded';
                } else if (sidebar && sidebar.classList.contains('collapsed')) {
                    
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.add('hidden');
                    document.body.classList.add('sidebar-hidden');
                    sidebarState = 'hidden';
                } else if (sidebar) {
                    
                    sidebar.classList.add('collapsed');
                    sidebar.classList.remove('hidden');
                    document.body.classList.add('sidebar-collapsed');
                    sidebarState = 'collapsed';
                }
                
                
                localStorage.setItem('sidebarState', sidebarState);
            }
        });
    }

    
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            
            if (sidebar) sidebar.classList.remove('collapsed', 'hidden');
            if (sidebar) sidebar.classList.remove('show');
            if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
        } else {
            
            if (sidebar) sidebar.classList.remove('show');
            if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            const savedState = localStorage.getItem('sidebarState') || 'expanded';
            if (sidebar) sidebar.classList.remove('collapsed', 'hidden');
            document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
            
            if (savedState === 'collapsed') {
                if (sidebar) sidebar.classList.add('collapsed');
                document.body.classList.add('sidebar-collapsed');
            } else if (savedState === 'hidden') {
                if (sidebar) sidebar.classList.add('hidden');
                document.body.classList.add('sidebar-hidden');
            }
        }
    });

    
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('show')) {
            if (!sidebar.contains(event.target) && sidebarToggle && !sidebarToggle.contains(event.target)) {
                sidebar.classList.remove('show');
                if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            }
        }
    });

    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            if (sidebar) sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
});
