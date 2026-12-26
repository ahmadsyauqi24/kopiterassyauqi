// Efek Notifikasi Halus
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.querySelector('.alert');
    if(alert) {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    }
});

// Animasi Sederhana saat hover tombol
const buttons = document.querySelectorAll('.btn-gold');
buttons.forEach(btn => {
    btn.addEventListener('mouseenter', () => console.log('Luxury Touch!'));
});

