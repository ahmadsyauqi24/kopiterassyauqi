// ========================================================
// MODAL HANDLER
// ========================================================
function openModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.add('open');
}

function closeModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
});

var flashMsg = document.getElementById('flashMsg');
if (flashMsg) {
    setTimeout(function() {
        flashMsg.style.transition = 'opacity 0.5s';
        flashMsg.style.opacity = '0';
        setTimeout(function() { flashMsg.remove(); }, 500);
    }, 3000);
}

// ========================================================
// RESEP MULTI ITEM
// ========================================================
let resepRowCount = 0;

function addResepRow() {
    let container = document.getElementById('resepContainer');
    let template = document.getElementById('resepTemplate');
    let newRow = template.cloneNode(true);
    
    newRow.style.display = 'block';
    newRow.id = 'resepRow_' + resepRowCount;
    
    let selects = newRow.querySelectorAll('select');
    let inputs = newRow.querySelectorAll('input');
    selects.forEach(select => select.value = '');
    inputs.forEach(input => input.value = '');
    
    let removeBtn = newRow.querySelector('.btn-remove-resep');
    if (removeBtn) {
        removeBtn.onclick = function() {
            newRow.remove();
        };
    }
    
    container.appendChild(newRow);
    resepRowCount++;
}

function openResepModal(id, nama) {
    document.getElementById('resep_menu_id').value = id;
    document.getElementById('resep_title').innerHTML = '<i class="fas fa-flask"></i> Resep: ' + nama;
    
    let container = document.getElementById('resepContainer');
    let rows = container.querySelectorAll('.resep-row:not(#resepTemplate)');
    rows.forEach(row => row.remove());
    resepRowCount = 0;
    
    loadExistingResep(id);
    openModal('modalResep');
}

function loadExistingResep(menuId) {
    fetch('<?= base_url("admin/get_resep/") ?>' + menuId)
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                data.forEach(resep => {
                    addResepRow();
                    let rows = document.querySelectorAll('#resepContainer .resep-row:not(#resepTemplate)');
                    let lastRow = rows[rows.length - 1];
                    if (lastRow) {
                        let select = lastRow.querySelector('select[name="bahan_id[]"]');
                        let input = lastRow.querySelector('input[name="jumlah_pakai[]"]');
                        if (select) select.value = resep.bahan_id;
                        if (input) input.value = resep.jumlah_pakai;
                    }
                });
            } else {
                addResepRow();
            }
        })
        .catch(() => {
            addResepRow();
        });
}

// ========================================================
// LOADING SPINNER
// ========================================================
function showLoading() {
    let spinner = document.getElementById('loadingSpinner');
    if (spinner) spinner.style.display = 'block';
}

function hideLoading() {
    let spinner = document.getElementById('loadingSpinner');
    if (spinner) spinner.style.display = 'none';
}

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', showLoading);
});

document.querySelectorAll('.btn-lunas, .btn-trash, .btn-print').forEach(btn => {
    btn.addEventListener('click', showLoading);
});

// ========================================================
// NOTIFIKASI SUARA + BROWSER NOTIFICATION (FINAL)
// ========================================================
let soundEnabled = false;

function playNotificationSound() {
    if (!soundEnabled) return;
    let audio = new Audio('/sounds/nada_dering.mp3');
    audio.volume = 0.7;
    audio.play().catch(e => console.log('Suara gagal:', e));
}

document.addEventListener('DOMContentLoaded', function() {
    if (Notification.permission !== 'granted' && Notification.permission !== 'denied') {
        let notifBtn = document.createElement('button');
        notifBtn.innerHTML = '🔔 Izinkan Notifikasi & Suara';
        notifBtn.style.cssText = 'position:fixed; bottom:80px; right:20px; z-index:9999; background:#007bff; color:white; border:none; border-radius:50px; padding:10px 20px; font-weight:bold; cursor:pointer; box-shadow:0 2px 10px rgba(0,0,0,0.2);';
        notifBtn.onclick = function() {
            Notification.requestPermission().then(perm => {
                if (perm === 'granted') {
                    soundEnabled = true;
                    playNotificationSound();
                    alert('✅ Notifikasi & suara aktif!');
                }
            });
            this.remove();
        };
        document.body.appendChild(notifBtn);
    } else if (Notification.permission === 'granted') {
        soundEnabled = true;
    }
});

function showBrowserNotification(message) {
    if (Notification.permission === 'granted') {
        new Notification('📢 Pesanan Baru!', {
            body: message,
            icon: '/favicon.ico',
            requireInteraction: true,
            silent: false
        });
    }
}

// ========================================================
// PUSHER REAL-TIME NOTIFICATION
// ========================================================
if (typeof Pusher !== 'undefined') {
    Pusher.logToConsole = true;

    var pusher = new Pusher('e8867b7e96ebf4f5109a', {
        cluster: 'ap1'
    });

    var channel = pusher.subscribe('my-channel');

    channel.bind('my-event', function(data) {
        console.log('Pesanan baru:', data);
        
        playNotificationSound();
        showBrowserNotification(data.message);
        showToast(data.message);
        updateNotificationBadge();
        
        if (data.order_id) {
            autoPrintStruk(data.order_id);
        }
        
        setTimeout(function() {
            location.reload();
        }, 2000);
    });
    
} else {
    console.log('Pusher library not loaded');
}

// ========================================================
// FUNGSI AUTO PRINT STRUK
// ========================================================
function autoPrintStruk(orderId) {
    console.log('🖨️ Auto print struk untuk order:', orderId);
    
    fetch('/admin/auto_print/' + orderId)
        .then(response => {
            if (!response.ok) throw new Error('Gagal mengambil data struk');
            return response.text();
        })
        .then(html => {
            var iframe = document.createElement('iframe');
            iframe.style.position = 'absolute';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = 'none';
            document.body.appendChild(iframe);
            
            var iframeDoc = iframe.contentWindow.document;
            iframeDoc.open();
            iframeDoc.write(html);
            iframeDoc.close();
            
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
            
            setTimeout(function() {
                iframe.remove();
            }, 3000);
        })
        .catch(e => {
            console.log('Auto print gagal:', e);
            window.open('/admin/print/' + orderId, '_blank');
        });
}

// ========================================================
// FUNGSI TOAST NOTIFICATION
// ========================================================
function showToast(message) {
    let oldToast = document.querySelector('.pusher-toast');
    if (oldToast) oldToast.remove();
    
    let toast = document.createElement('div');
    toast.className = 'pusher-toast pusher-toast-success';
    toast.innerHTML = `
        <div class="pusher-toast-icon">
            <i class="fas fa-bell"></i>
        </div>
        <div class="pusher-toast-content">
            <div class="pusher-toast-title">📢 Pesanan Baru!</div>
            <div class="pusher-toast-message">${message}</div>
        </div>
        <button class="pusher-toast-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => { if (toast) toast.remove(); }, 5000);
}

// ========================================================
// UPDATE BADGE NOTIFIKASI
// ========================================================
function updateNotificationBadge() {
    let badge = document.querySelector('.notification-badge');
    if (badge) {
        let count = parseInt(badge.innerText) || 0;
        badge.innerText = count + 1;
        badge.style.display = 'inline-flex';
    }
}

// ========================================================
// CSS UNTUK TOAST
// ========================================================
if (!document.querySelector('#pusherToastStyle')) {
    var style = document.createElement('style');
    style.id = 'pusherToastStyle';
    style.textContent = `
        .pusher-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            min-width: 320px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            padding: 15px;
            z-index: 9999;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            border-left: 5px solid #28a745;
        }
        .pusher-toast.show { transform: translateX(0); }
        .pusher-toast-success { border-left-color: #28a745; }
        .pusher-toast-icon {
            background: #28a745;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 20px;
        }
        .pusher-toast-content { flex: 1; }
        .pusher-toast-title { font-weight: bold; font-size: 14px; margin-bottom: 4px; }
        .pusher-toast-message { font-size: 13px; color: #555; }
        .pusher-toast-close {
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: #999;
            padding: 0 5px;
        }
        .pusher-toast-close:hover { color: #333; }
    `;
    document.head.appendChild(style);
}