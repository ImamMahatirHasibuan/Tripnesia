import './bootstrap';

// Global CSRF setup for AJAX
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(el => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert?.close();
        });
    }, 5000);
});
