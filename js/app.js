function showMainTab(tabName) {
    // Hide all tab contents
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Remove active class from all tab buttons
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab content
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked tab button
    event.target.classList.add('active');
}

// Sub tab functionality
function showSubTab(mainTab, subTab) {
    // Hide all sub-contents of this main tab
    const subContents = document.querySelectorAll(`#${mainTab} .sub-content`);
    subContents.forEach(content => content.classList.remove('active'));
    
    // Remove active class from all sub-tab buttons in this main tab
    const subTabBtns = document.querySelectorAll(`#${mainTab} .sub-tab-btn`);
    subTabBtns.forEach(btn => btn.classList.remove('active'));
    
    // Show selected sub-tab content
    document.getElementById(`${mainTab}-${subTab}`).classList.add('active');
    
    // Add active class to clicked sub-tab button
    event.target.classList.add('active');
}

// FAQ functionality
function toggleFAQ(section, faqNumber) {
    const answer = document.getElementById(`faq-${section}-${faqNumber}`);
    const icon = event.currentTarget.querySelector('.faq-icon');
    
    answer.classList.toggle('show');
    icon.classList.toggle('rotate');
}

// Queue Management System
let currentQueue = {
    type: 'A',
    number: 1,
    counter: 1
};

let queueData = [];
let totalServed = 0;
let startTime = Date.now();
let counters = [];
let onlineSystem = {
    active: false,
    activeUsers: 0,
    queueCount: 0,
    cancelCount: 0
};

// Initialize counters
function initializeCounters() {
    counters = [
        { id: 1, name: 'Loket 1', status: 'online', officer: 'Ahmad', service: 'A', current: 'A001' },
        { id: 2, name: 'Loket 2', status: 'offline', officer: 'Siti', service: 'B', current: '-' },
        { id: 3, name: 'Loket 3', status: 'online', officer: 'Budi', service: 'C', current: 'C003' },
    ];
    renderCounters();
}

function renderCounters() {
    const counterGrid = document.getElementById('counterGrid');
    if (!counterGrid) return;
    
    counterGrid.innerHTML = '';
    
    counters.forEach(counter => {
        const counterCard = document.createElement('div');
        counterCard.className = `counter-card ${counter.status === 'online' ? 'active' : ''}`;
        counterCard.innerHTML = `
            <div class="counter-header">
                <div class="counter-number">🏢 ${counter.name}</div>
                <div class="counter-status status-${counter.status}">${counter.status.toUpperCase()}</div>
            </div>
            <p><strong>Petugas:</strong> ${counter.officer}</p>
            <p><strong>Layanan:</strong> ${counter.service}</p>
            <p><strong>Saat ini:</strong> ${counter.current}</p>
            <div style="margin-top: 15px;">
                <button class="btn btn-success" onclick="toggleCounter(${counter.id})" style="font-size: 0.9em; padding: 8px 15px;">
                    ${counter.status === 'online' ? '⏸️ Pause' : '▶️ Aktifkan'}
                </button>
                <button class="btn btn-secondary" onclick="editCounter(${counter.id})" style="font-size: 0.9em; padding: 8px 15px;">✏️ Edit</button>
            </div>
        `;
        counterGrid.appendChild(counterCard);
    });
}

function toggleCounter(counterId) {
    const counter = counters.find(c => c.id === counterId);
    if (counter) {
        counter.status = counter.status === 'online' ? 'offline' : 'online';
        renderCounters();
        showNotification(`${counter.name} ${counter.status === 'online' ? 'diaktifkan' : 'dinonaktifkan'}`);
    }
}

function editCounter(counterId) {
    const counter = counters.find(c => c.id === counterId);
    if (counter) {
        const newOfficer = prompt('Nama Petugas:', counter.officer);
        if (newOfficer) {
            counter.officer = newOfficer;
            renderCounters();
            showNotification(`Petugas ${counter.name} diubah menjadi ${newOfficer}`);
        }
    }
}

function addNewCounter() {
    const newId = Math.max(...counters.map(c => c.id)) + 1;
    const newCounter = {
        id: newId,
        name: `Loket ${newId}`,
        status: 'offline',
        officer: 'Belum Ditentukan',
        service: 'A',
        current: '-'
    };
    counters.push(newCounter);
    renderCounters();
    showNotification(`${newCounter.name} berhasil ditambahkan`);
}

function resetAllCounters() {
    if (confirm('Yakin ingin reset semua loket?')) {
        counters.forEach(counter => {
            counter.status = 'offline';
            counter.current = '-';
        });
        renderCounters();
        showNotification('Semua loket berhasil direset');
    }
}

// Online Queue System
function toggleOnlineQueue() {
    onlineSystem.active = !onlineSystem.active;
    
    const statusElement = document.getElementById('onlineStatus');
    const toggleBtn = document.getElementById('toggleOnlineBtn');
    
    if (onlineSystem.active) {
        statusElement.textContent = '🟢 ONLINE';
        statusElement.className = 'activation-status status-active';
        toggleBtn.textContent = '⏹️ Nonaktifkan Antrian Online';
        toggleBtn.className = 'btn btn-secondary';
        
        // Simulate online users
        onlineSystem.activeUsers = Math.floor(Math.random() * 25) + 5;
        onlineSystem.queueCount = Math.floor(Math.random() * 100) + 20;
        
        showNotification('🌐 Sistem antrian online berhasil diaktifkan!', 'success');
    } else {
        statusElement.textContent = '⚫ OFFLINE';
        statusElement.className = 'activation-status status-inactive';
        toggleBtn.textContent = '🚀 Aktifkan Antrian Online';
        toggleBtn.className = 'btn btn-success';
        
        onlineSystem.activeUsers = 0;
        
        showNotification('⏹️ Sistem antrian online dinonaktifkan', 'warning');
    }
    
    updateOnlineStats();
}

function updateOnlineConfig() {
    const maxQueue = document.getElementById('maxOnlineQueue').value;
    const allowCancel = document.getElementById('allowOnlineCancel').checked;
    
    showNotification(`Konfigurasi disimpan: Max ${maxQueue} antrian, Pembatalan ${allowCancel ? 'diizinkan' : 'tidak diizinkan'}`);
}

function updateOnlineStats() {
    document.getElementById('onlineActiveUsers').textContent = onlineSystem.activeUsers;
    document.getElementById('onlineQueueCount').textContent = onlineSystem.queueCount;
    document.getElementById('onlineCancelCount').textContent = onlineSystem.cancelCount;
}

// Initialize dengan beberapa nomor antrian
function initializeQueue() {
    for (let i = 1; i <= 5; i++) {
        queueData.push({
            id: `${currentQueue.type}${String(i).padStart(3, '0')}`,
            type: currentQueue.type,
            number: i,
            status: i === 1 ? 'current' : 'waiting',
            timestamp: Date.now() - (5-i) * 60000
        });
    }
    updateDisplay();
}

function callNext() {
    if (queueData.length === 0) {
        showNotification('Tidak ada antrian!', 'warning');
        return;
    }

    // Tandai antrian saat ini sebagai selesai
    const current = queueData.find(q => q.status === 'current');
    if (current) {
        current.status = 'served';
        totalServed++;
    }

    // Cari antrian selanjutnya
    const next = queueData.find(q => q.status === 'waiting');
    if (next) {
        next.status = 'current';
        currentQueue.number = next.number;
        document.getElementById('currentNumber').textContent = next.id;
        document.getElementById('currentNumber').classList.add('pulse');
        setTimeout(() => {
            document.getElementById('currentNumber').classList.remove('pulse');
        }, 2000);
        
        showNotification(`Sekarang melayani: ${next.id} di Loket ${currentQueue.counter}`);
        
        // Simulasi suara panggilan
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(`Nomor antrian ${next.id}, silakan menuju loket ${currentQueue.counter}`);
            utterance.lang = 'id-ID';
            speechSynthesis.speak(utterance);
        }
    } else {
        showNotification('Semua antrian sudah selesai!', 'success');
    }

    updateDisplay();
}

function repeatCall() {
    const current = queueData.find(q => q.status === 'current');
    if (current) {
        showNotification(`Mengulangi panggilan: ${current.id}`);
        if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(`Nomor antrian ${current.id}, silakan menuju loket ${currentQueue.counter}`);
            utterance.lang = 'id-ID';
            speechSynthesis.speak(utterance);
        }
    } else {
        showNotification('Tidak ada antrian yang sedang dipanggil!', 'warning');
    }
}

function addNewTicket() {
    const maxNumber = Math.max(...queueData.filter(q => q.type === currentQueue.type).map(q => q.number), 0);
    const newNumber = maxNumber + 1;
    const newTicket = {
        id: `${currentQueue.type}${String(newNumber).padStart(3, '0')}`,
        type: currentQueue.type,
        number: newNumber,
        status: 'waiting',
        timestamp: Date.now()
    };
    
    queueData.push(newTicket);
    showNotification(`Tiket baru ditambahkan: ${newTicket.id}`);
    updateDisplay();
}

function resetQueue() {
    if (confirm('Yakin ingin reset antrian? Semua data akan hilang.')) {
        queueData = [];
        totalServed = 0;
        startTime = Date.now();
        const startNum = parseInt(document.getElementById('startNumber').value) || 1;
        currentQueue.number = startNum;
        currentQueue.type = document.getElementById('queueType').value;
        currentQueue.counter = parseInt(document.getElementById('counterNumber').value) || 1;
        
        document.getElementById('currentNumber').textContent = `${currentQueue.type}${String(startNum).padStart(3, '0')}`;
        showNotification('Antrian berhasil direset!');
        updateDisplay();
    }
}

function updateQueueType() {
    currentQueue.type = document.getElementById('queueType').value;
    const startNum = parseInt(document.getElementById('startNumber').value) || 1;
    document.getElementById('currentNumber').textContent = `${currentQueue.type}${String(startNum).padStart(3, '0')}`;
}

function updateDisplay() {
    // Update statistics
    document.getElementById('totalServed').textContent = totalServed;
    document.getElementById('waitingCount').textContent = queueData.filter(q => q.status === 'waiting').length;
    
    const avgWait = totalServed > 0 ? Math.round((Date.now() - startTime) / totalServed / 1000 / 60) : 0;
    document.getElementById('avgWaitTime').textContent = `${avgWait} min`;

    // Update queue list
    const queueList = document.getElementById('queueList');
    if (queueList) {
        queueList.innerHTML = '';
        
        queueData.slice(-10).forEach(queue => {
            const item = document.createElement('div');
            item.className = `queue-item ${queue.status}`;
            item.innerHTML = `
                <span><strong>${queue.id}</strong></span>
                <span>${queue.status === 'current' ? '🔔 Sedang Dilayani' : 
                       queue.status === 'waiting' ? '⏳ Menunggu' : '✅ Selesai'}</span>
            `;
            queueList.appendChild(item);
        });
    }
}

function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.className = `notification ${type}`;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Initialize aplikasi
document.addEventListener('DOMContentLoaded', function() {
    initializeQueue();
    initializeCounters();
    updateOnlineStats();
    
    // Update counter number
    const counterNumberInput = document.getElementById('counterNumber');
    if (counterNumberInput) {
        counterNumberInput.addEventListener('change', function() {
            currentQueue.counter = parseInt(this.value) || 1;
        });
    }

    // Simulate online activity
    if (onlineSystem.active) {
        setInterval(() => {
            onlineSystem.activeUsers = Math.max(0, onlineSystem.activeUsers + (Math.random() > 0.5 ? 1 : -1));
            if (Math.random() > 0.9) {
                onlineSystem.queueCount++;
            }
            if (Math.random() > 0.95) {
                onlineSystem.cancelCount++;
            }
            updateOnlineStats();
        }, 5000);
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Only work when dashboard is active
    if (document.getElementById('simulasi-management-antrian').classList.contains('active')) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            callNext();
        } else if (e.key === 'r' || e.key === 'R') {
            e.preventDefault();
            repeatCall();
        }
    }
});