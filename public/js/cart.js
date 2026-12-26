function prosesCheckout() {
    const nama = document.getElementById('namaPelanggan').value;
    const meja = document.getElementById('nomorMeja').value;
    
    if (!nama || !meja) {
        alert("Nama ama Meja jangan dikosongin bos!");
        return;
    }

    if (cart.length === 0) {
        alert("Keranjang masih kosong, jajan dulu lah!");
        return;
    }

    // Bersihkan data cart: pastiin harga cuma angka murni
    const cleanCart = cart.map(item => ({
        nama: item.nama,
        harga: item.harga.toString().replace(/[^0-9]/g, ''), // Buang titik/Rp
        qty: item.qty
    }));

    const cartData = JSON.stringify(cleanCart);
    
    // Gabungin jadi URL
    const baseUrl = "http://localhost:8080/checkout";
    const finalUrl = `${baseUrl}?nama=${encodeURIComponent(nama)}&meja=${encodeURIComponent(meja)}&cart_data=${encodeURIComponent(cartData)}`;

    console.log("Link yang bakal dibuka: ", finalUrl); // Cek ini di Console (F12)
    
    window.location.href = finalUrl;
}