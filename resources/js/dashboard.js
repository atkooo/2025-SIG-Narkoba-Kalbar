
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const content = document.querySelector('.content');
    const navbar = document.querySelector('.navbar');

    // Only run dashboard functionality if we're on a dashboard page
    if (!sidebar && !sidebarToggle) {
        return; // Exit early if not on dashboard page
    }

    // Initialize sidebar state
    let sidebarState = localStorage.getItem('sidebarState') || 'expanded';
    
    // Apply saved state on page load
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
                // Mobile behavior - just toggle show/hide
                if (sidebar) sidebar.classList.toggle('show');
                if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
            } else {
                // Desktop behavior - cycle through states
                // Remove all body classes first
                document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
                
                if (sidebar && sidebar.classList.contains('hidden')) {
                    // Hidden -> Expanded
                    sidebar.classList.remove('hidden');
                    sidebar.classList.remove('collapsed');
                    sidebarState = 'expanded';
                } else if (sidebar && sidebar.classList.contains('collapsed')) {
                    // Collapsed -> Hidden
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.add('hidden');
                    document.body.classList.add('sidebar-hidden');
                    sidebarState = 'hidden';
                } else if (sidebar) {
                    // Expanded -> Collapsed
                    sidebar.classList.add('collapsed');
                    sidebar.classList.remove('hidden');
                    document.body.classList.add('sidebar-collapsed');
                    sidebarState = 'collapsed';
                }
                
                // Save state to localStorage
                localStorage.setItem('sidebarState', sidebarState);
            }
        });
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            // Mobile - remove desktop classes and hide sidebar
            if (sidebar) sidebar.classList.remove('collapsed', 'hidden');
            if (sidebar) sidebar.classList.remove('show');
            if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
        } else {
            // Desktop - apply saved state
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

    // Close sidebar on mobile when clicking outside or on overlay
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('show')) {
            if (!sidebar.contains(event.target) && sidebarToggle && !sidebarToggle.contains(event.target)) {
                sidebar.classList.remove('show');
                if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            }
        }
    });

    // Close sidebar when clicking on overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            if (sidebar) sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
});
