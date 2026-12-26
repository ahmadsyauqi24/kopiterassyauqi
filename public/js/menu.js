let cart = {};

function updateCart(nama, harga, change, id) {
    let qtySpan = document.getElementById('qty-' + id);
    if (!qtySpan) return;
    
    let currentQty = parseInt(qtySpan.innerText) || 0;
    let newQty = currentQty + change;
    
    if (newQty < 0) newQty = 0;
    
    if (newQty === 0) {
        delete cart[id];
    } else {
        cart[id] = {
            id: id,
            nama: nama,
            harga: harga,
            qty: newQty
        };
    }
    
    qtySpan.innerText = newQty;
    updateTotal();
}

function updateTotal() {
    let total = 0;
    let totalItems = 0;
    
    for (let key in cart) {
        total += cart[key].harga * cart[key].qty;
        totalItems += cart[key].qty;
    }
    
    let displayTotal = document.getElementById('displayTotal');
    if (displayTotal) {
        displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }
    
    let orderBar = document.getElementById('bottomBar');
    if (orderBar) {
        if (totalItems > 0) {
            orderBar.classList.add('show');
        } else {
            orderBar.classList.remove('show');
        }
    }
    
    let badge = document.getElementById('cartBadge');
    if (badge) {
        if (totalItems > 0) {
            badge.innerText = totalItems;
            badge.style.display = 'inline-flex';
        } else {
            badge.style.display = 'none';
        }
    }
}

function getCartArray() {
    return Object.values(cart);
}

function proceedToCheckout() {
    let namaPelanggan = document.getElementById('custName').value.trim();
    let nomorMeja = document.getElementById('custTable').value.trim();
    
    if (namaPelanggan === '') {
        alert('❌ Nama pelanggan harus diisi!');
        document.getElementById('custName').focus();
        return false;
    }
    
    if (nomorMeja === '') {
        alert('❌ Nomor meja harus diisi!');
        document.getElementById('custTable').focus();
        return false;
    }
    
    let cartItems = getCartArray();
    
    if (cartItems.length === 0) {
        alert('❌ Belum ada menu yang dipesan!');
        return false;
    }
    
    let cartJson = encodeURIComponent(JSON.stringify(cartItems));
    let namaEncoded = encodeURIComponent(namaPelanggan);
    let mejaEncoded = encodeURIComponent(nomorMeja);

    let baseUrl = window.baseUrl.replace(/\/+$/, '');
    window.location.href = baseUrl + '/checkout?nama=' + namaEncoded + '&meja=' + mejaEncoded + '&cart_data=' + cartJson;
}

function filterCategory(category, btnElement) {
    let catBtns = document.querySelectorAll('.cat-btn');
    catBtns.forEach(btn => btn.classList.remove('active'));
    btnElement.classList.add('active');
    
    let menuItems = document.querySelectorAll('.menu-item-bubble');
    menuItems.forEach(item => {
        let itemCategory = item.getAttribute('data-category');
        if (category === 'semua' || itemCategory === category) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    let orderBar = document.getElementById('bottomBar');
    if (orderBar) {
        orderBar.classList.remove('show');
    }
    
    let searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let menuItems = document.querySelectorAll('.menu-item-bubble');
            
            menuItems.forEach(item => {
                let itemName = item.getAttribute('data-name');
                if (itemName && itemName.includes(searchValue)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
    let catBtns = document.querySelectorAll('.cat-btn');
    catBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            let category = this.getAttribute('data-category');
            filterCategory(category, this);
        });
    });
});