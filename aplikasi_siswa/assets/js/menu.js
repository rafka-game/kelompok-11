 
// Fungsi untuk toggle menu cepat
function setupQuickMenu() {
    const menuCards = document.querySelectorAll('.quick-menu-card');
    
    menuCards.forEach(card => {
        const header = card.querySelector('.quick-menu-header');
        
        if (header) {
            header.addEventListener('click', function() {
                card.classList.toggle('expanded');
            });
        }
    });
}

// Fungsi untuk toggle sidebar di mobile
function setupSidebarToggle() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
        });
    }
}

// Fungsi untuk menandai menu aktif
function setActiveMenu() {
    const currentPath = window.location.pathname;
    const menuLinks = document.querySelectorAll('.sidebar-menu a');
    
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href)) {
            link.classList.add('active');
        }
    });
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    setupQuickMenu();
    setupSidebarToggle();
    setActiveMenu();
});