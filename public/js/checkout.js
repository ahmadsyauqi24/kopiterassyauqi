// File: public/js/checkout.js

let isProcessing = false;

document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('pay-button');
    if (!payButton) return;

    payButton.addEventListener('click', function(e) {
        e.preventDefault();

        const token = payButton.dataset.token || '';
        if (!token) {
            alert('Error: Token pembayaran tidak valid. Periksa konfigurasi kunci Midtrans.');
            return;
        }

        if (typeof triggerMidtrans === 'function') {
            triggerMidtrans(
                token,
                payButton.dataset.baseUrl,
                payButton.dataset.name,
                payButton.dataset.table,
                payButton.dataset.total,
                payButton.dataset.cart
            );
        } else {
            console.error('Function triggerMidtrans not found');
            alert('Error: Sistem pembayaran belum siap. Silakan hubungi admin.');
        }
    });
});

function triggerMidtrans(token, baseUrl, namaPelanggan, nomorMeja, totalBayar, cartData) {
    if (isProcessing) {
        return;
    }
    
    isProcessing = true;
    
    baseUrl = baseUrl.replace(/\/+$/, '');

    snap.pay(token, {
        onSuccess: function(result) {
            window.location.href = baseUrl + '/checkout/finish?order_id=' + result.order_id;
        },
        onPending: function(result) {
            window.location.href = baseUrl + '/checkout/finish?order_id=' + result.order_id;
        },
        onError: function(result) {
            isProcessing = false;
            alert("❌ Pembayaran gagal: " + (result.status_message || "Silakan coba lagi"));
            // Tetap di halaman checkout, refresh token
            location.reload();
        },
        onClose: function() {
            isProcessing = false;
            
            // Tampilkan pilihan ke user
            let userChoice = confirm(
                "⚠️ PEMBAYARAN BELUM SELESAI\n\n" +
                "Klik OK untuk mencoba membayar lagi\n" +
                "Klik Cancel untuk kembali ke menu dan edit pesanan"
            );
            
            if (userChoice) {
                // User mau coba bayar lagi → refresh halaman (dapat token baru)
                location.reload();
            } else {
                // User mau edit pesanan → kembali ke menu
                window.location.href = baseUrl + '/menu?msg=Silakan pesan ulang';
            }
        }
    });
}