function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

function toggleSubmenu(id, btn) {
    const submenu = document.getElementById(id);
    const icon = btn.querySelector('.chevron-icon');
    
    submenu.classList.toggle('open');
    
    if (submenu.classList.contains('open')) {
        icon.classList.add('rotate-down');
    } else {
        icon.classList.remove('rotate-down');
    }
}

function confirmLogout() {
    if(confirm('Apakah Anda yakin ingin keluar dari aplikasi?')) {
        document.getElementById('logout-form').submit();
    }
}