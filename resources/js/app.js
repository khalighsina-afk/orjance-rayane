import 'bootstrap/dist/js/bootstrap.bundle.min.js';

window.openSidebar = function() {
    document.getElementById('adminSidebar').classList.add('show');
};

window.closeSidebar = function() {
    document.getElementById('adminSidebar').classList.remove('show');
}
