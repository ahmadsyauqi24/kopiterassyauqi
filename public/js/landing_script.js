// Fungsi untuk mensimulasikan data live (Detik ini juga jalan)
function updateWarkopStatus() {
    console.log("Memperbarui status warkop...");

    const statusLight = document.getElementById('status-light');
    const statusText = document.getElementById('status-text');
    const mejaTersediaElem = document.getElementById('meja-tersedia');
    const antreanDapurElem = document.getElementById('antrean-dapur');

    // 1. Simulasikan jumlah meja tersedia (Misal total meja ada 15)
    const totalMeja = 15;
    const mejaTerisi = Math.floor(Math.random() * (totalMeja + 1)); // Angka acak 0-15
    const mejaTersedia = totalMeja - mejaTerisi;

    // 2. Simulasikan antrean dapur (Angka acak 0-10)
    const antreanDapur = Math.floor(Math.random() * 11);

    // Update Angka di HTML
    mejaTersediaElem.innerText = mejaTersedia;
    antreanDapurElem.innerText = antreanDapur + " Pesanan";

    // 3. Tentukan Status Berdasarkan Logika
    // Reset kelas warna lampunya dulu
    statusLight.className = '';

    if (mejaTersedia >= 5 && antreanDapur <= 3) {
        // KONDISI SEPI
        statusLight.classList.add('light-green');
        statusText.innerText = "Lega Bos! Gas Nongkrong.";
    } 
    else if (mejaTersedia > 0 && mejaTersedia < 5 || antreanDapur > 3 && antreanDapur <= 7) {
        // KONDISI AGAK RAME
        statusLight.classList.add('light-yellow');
        statusText.innerText = "Agak Rame, Tapi Masih Muat.";
    } 
    else {
        // KONDISI PENUH / DAPUR SIBUK
        statusLight.classList.add('light-red');
        statusText.innerText = "Penuh Banget / Dapur Antre Lama.";
    }
}

// Jalankan fungsi pertama kali saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    updateWarkopStatus();

    // Set interval untuk memperbarui status setiap 30 detik (30000 ms)
    setInterval(updateWarkopStatus, 30000);
});

// Efek Smooth Scroll untuk Navbar (Opsional tapi keren)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
}); 