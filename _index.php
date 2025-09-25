<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Manager - Sistem Manajemen Antrian</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .tab-navigation {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 15px;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .tab-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 15px 30px;
            border-radius: 30px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            min-width: 180px;
            text-align: center;
        }

        .tab-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        .tab-btn.active {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            border-color: white;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
        }

        .sub-navigation {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .sub-tab-btn {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 0.9em;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sub-tab-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .sub-tab-btn.active {
            background: rgba(255, 255, 255, 0.8);
            color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }

        .card h2 {
            color: #4a5568;
            margin-bottom: 20px;
            font-size: 1.5em;
            text-align: center;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .queue-display {
            text-align: center;
            padding: 40px 0;
        }

        .current-number {
            font-size: 4em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .queue-info {
            font-size: 1.1em;
            color: #666;
            margin-bottom: 30px;
        }

        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            margin: 5px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
        }

        .btn-secondary:hover {
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.6);
        }

        .btn-success {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
        }

        .btn-success:hover {
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.6);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            color: #333;
            box-shadow: 0 4px 15px rgba(252, 182, 159, 0.4);
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
        }

        .input-group input, .input-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1em;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-group input:focus, .input-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            color: #666;
            margin-top: 5px;
        }

        .queue-list {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 20px;
        }

        .queue-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            margin: 5px 0;
            background: #f7fafc;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .queue-item.current {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-left-color: #fff;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #48bb78;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .notification.show {
            transform: translateX(0);
        }

        .installation-step {
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 15px 0;
            border-left: 5px solid #667eea;
        }

        .installation-step h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .code-block {
            background: #1a202c;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
            overflow-x: auto;
            font-size: 0.9em;
        }

        .faq-item {
            background: #f8f9ff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin: 15px 0;
            overflow: hidden;
        }

        .faq-question {
            background: #667eea;
            color: white;
            padding: 15px 20px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:hover {
            background: #5a6fd8;
        }

        .faq-answer {
            padding: 20px;
            display: none;
            line-height: 1.6;
        }

        .faq-answer.show {
            display: block;
        }

        .faq-icon {
            transition: transform 0.3s ease;
        }

        .faq-icon.rotate {
            transform: rotate(180deg);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .feature-item {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }

        .feature-item h4 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .online-queue-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            margin: 20px 0;
        }

        .online-queue-card h3 {
            font-size: 1.8em;
            margin-bottom: 15px;
        }

        .activation-status {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            margin: 10px 5px;
        }

        .status-active {
            background: #48bb78;
        }

        .status-inactive {
            background: #f56565;
        }

        .counter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .counter-card {
            background: #f8f9ff;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .counter-card:hover {
            border-color: #667eea;
            transform: translateY(-3px);
        }

        .counter-card.active {
            border-color: #48bb78;
            background: #f0fff4;
        }

        .counter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .counter-number {
            font-size: 1.5em;
            font-weight: bold;
            color: #667eea;
        }

        .counter-status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .status-online {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-offline {
            background: #fed7d7;
            color: #742a2a;
        }

        @media (max-width: 768px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            
            .current-number {
                font-size: 3em;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .tab-navigation, .sub-navigation {
                flex-direction: column;
                align-items: center;
            }

            .tab-btn, .sub-tab-btn {
                width: 90%;
                max-width: 300px;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎫 Queue Manager</h1>
            <p>Sistem Manajemen Antrian Digital</p>
        </div>

        <!-- Main Navigation Tabs -->
        <div class="tab-navigation">
            <button class="tab-btn active" onclick="showMainTab('simulasi')">🎮 Simulasi</button>
            <button class="tab-btn" onclick="showMainTab('panduan')">📚 Panduan</button>
            <button class="tab-btn" onclick="showMainTab('faq')">❓ FAQ</button>
        </div>

        <!-- SIMULASI TAB -->
        <div id="simulasi" class="tab-content active">
            <!-- Sub Navigation for Simulasi -->
            <div class="sub-navigation">
                <button class="sub-tab-btn active" onclick="showSubTab('simulasi', 'management-antrian')">📋 Management Antrian</button>
                <button class="sub-tab-btn" onclick="showSubTab('simulasi', 'management-loket')">🏢 Management Loket</button>
                <button class="sub-tab-btn" onclick="showSubTab('simulasi', 'aktivasi-online')">🌐 Aktivasi Antrian Online</button>
            </div>

            <!-- Management Antrian -->
            <div id="simulasi-management-antrian" class="sub-content active">
                <div class="main-grid">
                    <!-- Display Antrian -->
                    <div class="card">
                        <h2>📺 Display Antrian</h2>
                        <div class="queue-display">
                            <div class="current-number" id="currentNumber">A001</div>
                            <div class="queue-info">Nomor antrian saat ini</div>
                            <button class="btn btn-success" onclick="callNext()">📢 Panggil Nomor Selanjutnya</button>
                            <button class="btn btn-secondary" onclick="repeatCall()">🔄 Ulangi Panggilan</button>
                        </div>
                    </div>

                    <!-- Setting Antrian -->
                    <div class="card">
                        <h2>⚙️ Pengaturan Antrian</h2>
                        <div class="input-group">
                            <label for="queueType">Jenis Layanan:</label>
                            <select id="queueType" onchange="updateQueueType()">
                                <option value="A">Layanan Umum (A)</option>
                                <option value="B">Layanan Prioritas (B)</option>
                                <option value="C">Layanan Khusus (C)</option>
                            </select>
                        </div>
                        
                        <div class="input-group">
                            <label for="startNumber">Nomor Mulai:</label>
                            <input type="number" id="startNumber" value="1" min="1">
                        </div>
                        
                        <div class="input-group">
                            <label for="counterNumber">Nomor Loket:</label>
                            <input type="number" id="counterNumber" value="1" min="1" max="10">
                        </div>
                        
                        <button class="btn" onclick="resetQueue()">🔄 Reset Antrian</button>
                        <button class="btn btn-success" onclick="addNewTicket()">➕ Tambah Tiket Baru</button>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" id="totalServed">0</div>
                        <div class="stat-label">Total Dilayani</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="waitingCount">0</div>
                        <div class="stat-label">Menunggu</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="avgWaitTime">0 min</div>
                        <div class="stat-label">Rata-rata Tunggu</div>
                    </div>
                </div>

                <!-- Daftar Antrian -->
                <div class="card">
                    <h2>📋 Daftar Antrian</h2>
                    <div class="queue-list" id="queueList">
                        <!-- Queue items akan ditambahkan secara dinamis -->
                    </div>
                </div>
            </div>

            <!-- Management Loket -->
            <div id="simulasi-management-loket" class="sub-content">
                <div class="card">
                    <h2>🏢 Management Loket</h2>
                    <p style="text-align: center; margin-bottom: 30px; font-size: 1.1em; color: #666;">
                        Kelola dan monitor status loket pelayanan
                    </p>

                    <div class="counter-grid" id="counterGrid">
                        <!-- Counter cards akan di-generate -->
                    </div>

                    <div style="text-align: center; margin-top: 30px;">
                        <button class="btn btn-success" onclick="addNewCounter()">➕ Tambah Loket Baru</button>
                        <button class="btn btn-warning" onclick="resetAllCounters()">🔄 Reset Semua Loket</button>
                    </div>
                </div>
            </div>

            <!-- Aktivasi Online -->
            <div id="simulasi-aktivasi-online" class="sub-content">
                <div class="online-queue-card">
                    <h3>🌐 Antrian Online System</h3>
                    <p>Aktifkan layanan antrian online untuk memudahkan pengunjung mengambil nomor antrian dari smartphone</p>
                    
                    <div style="margin: 30px 0;">
                        <span class="activation-status status-inactive" id="onlineStatus">⚫ OFFLINE</span>
                    </div>

                    <button class="btn btn-success" onclick="toggleOnlineQueue()" id="toggleOnlineBtn">🚀 Aktifkan Antrian Online</button>
                </div>

                <div class="card">
                    <h2>📱 Konfigurasi Antrian Online</h2>
                    
                    <div class="input-group">
                        <label for="onlineQRCode">QR Code untuk Akses:</label>
                        <div style="text-align: center; padding: 20px; background: #f8f9ff; border-radius: 10px; margin: 10px 0;">
                            <div id="qrCodeDisplay" style="font-size: 4em;">📱</div>
                            <p>Scan QR Code ini untuk akses antrian online</p>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="onlineURL">URL Antrian Online:</label>
                        <input type="text" id="onlineURL" value="https://queue.example.com/online" readonly>
                    </div>

                    <div class="input-group">
                        <label for="maxOnlineQueue">Maksimal Antrian Online:</label>
                        <input type="number" id="maxOnlineQueue" value="50" min="10" max="200">
                    </div>

                    <div class="input-group">
                        <label>
                            <input type="checkbox" id="allowOnlineCancel" checked> 
                            Izinkan pembatalan antrian online
                        </label>
                    </div>

                    <button class="btn" onclick="updateOnlineConfig()">💾 Simpan Konfigurasi</button>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" id="onlineActiveUsers">0</div>
                        <div class="stat-label">Pengguna Online Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="onlineQueueCount">0</div>
                        <div class="stat-label">Antrian Online Hari Ini</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="onlineCancelCount">0</div>
                        <div class="stat-label">Pembatalan Online</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANDUAN TAB -->
        <div id="panduan" class="tab-content">
            <!-- Sub Navigation for Panduan -->
            <div class="sub-navigation">
                <button class="sub-tab-btn active" onclick="showSubTab('panduan', 'kasubag')">👔 Kasubag/Admin</button>
                <button class="sub-tab-btn" onclick="showSubTab('panduan', 'petugas')">👨‍💼 Petugas Loket</button>
                <button class="sub-tab-btn" onclick="showSubTab('panduan', 'pengguna')">👤 Pengguna Online</button>
            </div>

            <!-- Panduan Kasubag -->
            <div id="panduan-kasubag" class="sub-content active">
                <div class="card">
                    <h2>👔 Panduan untuk Kasubag/Administrator</h2>
                    
                    <div class="installation-step">
                        <h3>📦 Instalasi Aplikasi</h3>
                        <p><strong>Langkah-langkah instalasi sistem:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Download file aplikasi Queue Manager</li>
                            <li>Upload ke web server atau jalankan di komputer lokal</li>
                            <li>Pastikan browser mendukung HTML5 dan JavaScript</li>
                            <li>Konfigurasi jaringan untuk akses multi-device</li>
                        </ol>
                        <div class="code-block">
# Struktur file instalasi:
queue-manager/
├── index.html (file utama)
├── assets/ (jika ada file tambahan)
├── config/ (konfigurasi sistem)
└── backup/ (backup data)</div>
                    </div>

                    <div class="installation-step">
                        <h3>🏢 Setting Loket dan Konfigurasi</h3>
                        <p><strong>Mengatur loket pelayanan:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Masuk ke tab "Simulasi" → "Management Loket"</li>
                            <li>Klik "Tambah Loket Baru" untuk menambah counter</li>
                            <li>Atur nama loket, jenis layanan, dan petugas</li>
                            <li>Aktifkan/nonaktifkan loket sesuai kebutuhan</li>
                            <li>Monitor status real-time semua loket</li>
                        </ol>
                    </div>

                    <div class="installation-step">
                        <h3>👨‍💼 Manajemen Petugas Loket</h3>
                        <p><strong>Mengelola petugas dan akses:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Buat akun untuk setiap petugas loket</li>
                            <li>Assign loket spesifik untuk setiap petugas</li>
                            <li>Set jadwal kerja dan shift</li>
                            <li>Monitor performa dan statistik petugas</li>
                            <li>Backup data harian secara otomatis</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>🌐 Aktivasi Sistem Online</h3>
                        <p><strong>Mengaktifkan antrian online:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Masuk ke tab "Simulasi" → "Aktivasi Antrian Online"</li>
                            <li>Klik "Aktifkan Antrian Online"</li>
                            <li>Sesuaikan konfigurasi (max antrian, pembatalan, dll)</li>
                            <li>Generate QR Code untuk akses public</li>
                            <li>Test system dengan smartphone</li>
                            <li>Distribute QR Code ke area publik</li>
                        </ol>
                    </div>

                    <div class="installation-step">
                        <h3>📊 Monitoring dan Laporan</h3>
                        <p><strong>Dashboard administrator:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Monitor real-time semua loket</li>
                            <li>Lihat statistik harian/mingguan/bulanan</li>
                            <li>Export data ke Excel/PDF</li>
                            <li>Set alert untuk antrian panjang</li>
                            <li>Backup otomatis ke cloud storage</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Panduan Petugas -->
            <div id="panduan-petugas" class="sub-content">
                <div class="card">
                    <h2>👨‍💼 Panduan untuk Petugas Loket</h2>
                    
                    <div class="installation-step">
                        <h3>🚀 Memulai Shift Kerja</h3>
                        <p><strong>Langkah sebelum mulai melayani:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Login dengan akun petugas yang diberikan admin</li>
                            <li>Pilih loket yang akan dioperasikan</li>
                            <li>Klik "Aktifkan Loket" untuk mulai menerima antrian</li>
                            <li>Test speaker/audio untuk panggilan</li>
                            <li>Pastikan aplikasi berjalan lancar</li>
                        </ol>
                    </div>

                    <div class="installation-step">
                        <h3>📢 Memanggil Antrian</h3>
                        <p><strong>Cara memanggil nomor antrian:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li><strong>Otomatis:</strong> Klik "Panggil Nomor Selanjutnya"</li>
                            <li><strong>Keyboard Shortcut:</strong> Tekan Enter atau Spacebar</li>
                            <li><strong>Ulangi Panggilan:</strong> Klik "Ulangi Panggilan" atau tekan R</li>
                            <li>Sistem akan otomatis mengumumkan nomor dan loket</li>
                            <li>Tunggu pengunjung datang ke loket Anda</li>
                        </ol>
                    </div>

                    <div class="installation-step">
                        <h3>⚙️ Pengaturan Loket</h3>
                        <p><strong>Konfigurasi yang bisa diatur petugas:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Ubah jenis layanan (A, B, C) sesuai kebutuhan</li>
                            <li>Atur nomor mulai jika ada reset</li>
                            <li>Tambah tiket baru jika diperlukan</li>
                            <li>Pause loket saat istirahat</li>
                            <li>Resume loket setelah istirahat</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>📊 Monitoring Performa</h3>
                        <p><strong>Pantau statistik pelayanan:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Lihat total pengunjung yang sudah dilayani</li>
                            <li>Monitor jumlah antrian yang menunggu</li>
                            <li>Cek rata-rata waktu tunggu</li>
                            <li>Target: maksimal 5 menit per pelayanan</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>🛠️ Troubleshooting Umum</h3>
                        <p><strong>Mengatasi masalah teknis:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li><strong>Suara tidak keluar:</strong> Cek volume, refresh browser</li>
                            <li><strong>Antrian macet:</strong> Reset antrian atau hubungi admin</li>
                            <li><strong>Browser freeze:</strong> Refresh halaman (F5)</li>
                            <li><strong>Nomor salah:</strong> Gunakan "Ulangi Panggilan"</li>
                            <li><strong>Darurat:</strong> Hubungi admin atau IT support</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>⏰ Mengakhiri Shift</h3>
                        <p><strong>Langkah sebelum selesai kerja:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Pastikan semua antrian sudah dilayani</li>
                            <li>Klik "Nonaktifkan Loket"</li>
                            <li>Catat total pelayanan hari ini</li>
                            <li>Logout dari sistem</li>
                            <li>Laporkan kendala (jika ada) ke admin</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Panduan Pengguna -->
            <div id="panduan-pengguna" class="sub-content">
                <div class="card">
                    <h2>👤 Panduan untuk Pengguna Antrian Online</h2>
                    
                    <div class="installation-step">
                        <h3>📱 Cara Mengambil Nomor Antrian Online</h3>
                        <p><strong>Langkah mudah ambil antrian dari smartphone:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Scan QR Code yang tersedia di lokasi pelayanan</li>
                            <li>Atau buka link: <code>https://queue.example.com/online</code></li>
                            <li>Pilih jenis layanan yang dibutuhkan</li>
                            <li>Klik "Ambil Nomor Antrian"</li>
                            <li>Simpan nomor antrian Anda</li>
                        </ol>
                    </div>

                    <div class="installation-step">
                        <h3>⏰ Memantau Status Antrian</h3>
                        <p><strong>Cara cek posisi antrian Anda:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Buka aplikasi antrian online di browser</li>
                            <li>Masukkan nomor antrian Anda</li>
                            <li>Lihat estimasi waktu tunggu</li>
                            <li>Aplikasi akan mengirim notifikasi saat hampir giliran</li>
                            <li>Refresh halaman untuk update terbaru</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>🔔 Notifikasi dan Peringatan</h3>
                        <p><strong>Jenis notifikasi yang akan Anda terima:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li><strong>Konfirmasi:</strong> Nomor antrian berhasil diambil</li>
                            <li><strong>Update Posisi:</strong> Sisa berapa nomor lagi</li>
                            <li><strong>Peringatan 5 menit:</strong> Bersiap menuju loket</li>
                            <li><strong>Panggilan Final:</strong> Nomor Anda sedang dipanggil</li>
                            <li><strong>Timeout Alert:</strong> Jika tidak hadir dalam 10 menit</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>❌ Membatalkan Antrian</h3>
                        <p><strong>Jika tidak bisa datang:</strong></p>
                        <ol style="margin-left: 20px; margin-top: 10px;">
                            <li>Buka aplikasi antrian online</li>
                            <li>Masukkan nomor antrian Anda</li>
                            <li>Klik tombol "Batalkan Antrian"</li>
                            <li>Konfirmasi pembatalan</li>
                            <li>Nomor akan dibebaskan untuk orang lain</li>
                        </ol>
                        <p style="color: #f56565; margin-top: 10px;"><strong>⚠️ Penting:</strong> Batalkan antrian jika tidak bisa datang agar tidak mengganggu sistem.</p>
                    </div>

                    <div class="installation-step">
                        <h3>💡 Tips Penggunaan Optimal</h3>
                        <p><strong>Agar pengalaman antrian lebih baik:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Ambil antrian saat sudah siap datang ke lokasi</li>
                            <li>Aktifkan notifikasi browser untuk update real-time</li>
                            <li>Datang 5-10 menit sebelum giliran Anda</li>
                            <li>Siapkan dokumen yang diperlukan</li>
                            <li>Jika terlambat >10 menit, ambil nomor baru</li>
                        </ul>
                    </div>

                    <div class="installation-step">
                        <h3>❓ Bantuan dan Dukungan</h3>
                        <p><strong>Jika mengalami kendala:</strong></p>
                        <ul style="margin-left: 20px; margin-top: 10px;">
                            <li>Hubungi petugas di lokasi pelayanan</li>
                            <li>Gunakan tombol "Help" di aplikasi</li>
                            <li>Refresh browser jika aplikasi tidak responsif</li>
                            <li>Pastikan koneksi internet stabil</li>
                            <li>Untuk bantuan teknis: hubungi IT support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ TAB -->
        <div id="faq" class="tab-content">
            <!-- Sub Navigation for FAQ -->
            <div class="sub-navigation">
                <button class="sub-tab-btn active" onclick="showSubTab('faq', 'petugas')">👨‍💼 FAQ Petugas</button>
                <button class="sub-tab-btn" onclick="showSubTab('faq', 'pengguna')">👤 FAQ Pengguna</button>
            </div>

            <!-- FAQ Petugas -->
            <div id="faq-petugas" class="sub-content active">
                <div class="card">
                    <h2>👨‍💼 FAQ untuk Petugas</h2>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 1)">
                            <span>🔊 Suara panggilan antrian tidak keluar, bagaimana solusinya?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-1">
                            <p><strong>Langkah troubleshooting:</strong></p>
                            <ol>
                                <li>Periksa volume speaker dan sistem</li>
                                <li>Pastikan browser memiliki izin audio</li>
                                <li>Refresh halaman (F5) dan izinkan akses audio</li>
                                <li>Coba browser lain (Chrome/Firefox)</li>
                                <li>Restart komputer jika perlu</li>
                            </ol>
                            <p><strong>Jika masih bermasalah:</strong> Hubungi admin IT atau gunakan pengeras suara manual.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 2)">
                            <span>⚡ Bagaimana cara menangani antrian yang macet atau error?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-2">
                            <p><strong>Solusi cepat:</strong></p>
                            <ul>
                                <li><strong>Refresh Browser:</strong> Tekan F5 untuk reload</li>
                                <li><strong>Reset Antrian:</strong> Gunakan tombol "Reset Antrian"</li>
                                <li><strong>Manual Override:</strong> Tambah tiket baru jika diperlukan</li>
                                <li><strong>Hubungi Admin:</strong> Jika error berlanjut</li>
                            </ul>
                            <p><strong>Pencegahan:</strong> Jangan menutup browser saat operasional.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 3)">
                            <span>📊 Bagaimana cara melihat performa dan statistik harian?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-3">
                            <p><strong>Dashboard statistik:</strong></p>
                            <ul>
                                <li><strong>Total Dilayani:</strong> Jumlah pengunjung hari ini</li>
                                <li><strong>Menunggu:</strong> Sisa antrian aktif</li>
                                <li><strong>Rata-rata Tunggu:</strong> Waktu tunggu per pengunjung</li>
                            </ul>
                            <p><strong>Target KPI:</strong></p>
                            <ul>
                                <li>Minimal 30 pengunjung per hari</li>
                                <li>Maksimal 5 menit waktu tunggu</li>
                                <li>Zero complaint dari pengunjung</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 4)">
                            <span>⏰ Apa yang harus dilakukan saat jam istirahat?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-4">
                            <p><strong>Prosedur istirahat:</strong></p>
                            <ol>
                                <li>Selesaikan antrian yang sedang dilayani</li>
                                <li>Informasikan ke pengunjung menunggu tentang jadwal istirahat</li>
                                <li>Set status loket menjadi "Istirahat" (jika tersedia)</li>
                                <li>Jangan menutup aplikasi, hanya minimize</li>
                                <li>Kembali tepat waktu dan resume pelayanan</li>
                            </ol>
                            <p><strong>Durasi istirahat standar:</strong> 15 menit (10:00-10:15, 15:00-15:15)</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 5)">
                            <span>🔄 Kapan perlu melakukan reset antrian?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-5">
                            <p><strong>Kondisi yang memerlukan reset:</strong></p>
                            <ul>
                                <li>Awal hari kerja (pagi)</li>
                                <li>Setelah maintenance sistem</li>
                                <li>Jika terjadi error atau bug</li>
                                <li>Pergantian jenis layanan</li>
                                <li>Atas instruksi admin/supervisor</li>
                            </ul>
                            <p><strong>⚠️ Perhatian:</strong> Reset akan menghapus semua data antrian aktif!</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('petugas', 6)">
                            <span>🏢 Bagaimana koordinasi dengan loket lain?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-petugas-6">
                            <p><strong>Koordinasi antar loket:</strong></p>
                            <ul>
                                <li>Komunikasi via radio/intercom jika tersedia</li>
                                <li>Pantau status loket lain di dashboard admin</li>
                                <li>Koordinasi saat ada antrian menumpuk</li>
                                <li>Bantu redirect pengunjung ke loket yang kosong</li>
                                <li>Laporkan kendala sistem ke supervisor</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Pengguna -->
            <div id="faq-pengguna" class="sub-content">
                <div class="card">
                    <h2>👤 FAQ untuk Pengguna</h2>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 1)">
                            <span>📱 Bagaimana cara mengambil nomor antrian online?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-1">
                            <p><strong>Langkah mudah:</strong></p>
                            <ol>
                                <li>Scan QR Code di area tunggu dengan kamera smartphone</li>
                                <li>Atau ketik URL: <code>https://queue.example.com/online</code></li>
                                <li>Pilih jenis layanan (A/B/C)</li>
                                <li>Klik "Ambil Nomor Antrian"</li>
                                <li>Screenshot atau catat nomor Anda</li>
                            </ol>
                            <p><strong>💡 Tips:</strong> Ambil nomor saat sudah dalam perjalanan ke lokasi.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 2)">
                            <span>⏰ Berapa lama waktu tunggu rata-rata?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-2">
                            <p><strong>Estimasi waktu tunggu:</strong></p>
                            <ul>
                                <li><strong>Layanan Umum (A):</strong> 5-10 menit per nomor</li>
                                <li><strong>Layanan Prioritas (B):</strong> 3-7 menit per nomor</li>
                                <li><strong>Layanan Khusus (C):</strong> 10-15 menit per nomor</li>
                            </ul>
                            <p><strong>Waktu sibuk:</strong> 08:00-10:00 dan 13:00-15:00 (tunggu lebih lama)</p>
                            <p><strong>Waktu optimal:</strong> 10:00-12:00 dan 15:00-16:00 (lebih cepat)</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 3)">
                            <span>🔔 Bagaimana cara mendapat notifikasi giliran?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-3">
                            <p><strong>Sistem notifikasi otomatis:</strong></p>
                            <ul>
                                <li><strong>Browser Notification:</strong> Aktifkan izin notifikasi</li>
                                <li><strong>Audio Alert:</strong> Suara panggilan di area tunggu</li>
                                <li><strong>Display Board:</strong> Monitor nomor di layar utama</li>
                                <li><strong>Mobile Alert:</strong> Refresh aplikasi untuk update</li>
                            </ul>
                            <p><strong>⚠️ Penting:</strong> Datang maksimal 10 menit setelah nomor dipanggil.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 4)">
                            <span>❌ Bagaimana cara membatalkan antrian online?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-4">
                            <p><strong>Cara pembatalan:</strong></p>
                            <ol>
                                <li>Buka kembali aplikasi antrian online</li>
                                <li>Masukkan nomor antrian Anda</li>
                                <li>Klik tombol "Batalkan Antrian"</li>
                                <li>Konfirmasi pembatalan</li>
                                <li>Nomor akan dihapus dari sistem</li>
                            </ol>
                            <p><strong>🙏 Etika:</strong> Harap batalkan jika tidak bisa datang agar tidak mengganggu sistem.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 5)">
                            <span>📍 Apa yang harus dilakukan saat tiba di lokasi?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-5">
                            <p><strong>Checklist saat tiba:</strong></p>
                            <ol>
                                <li>Cek posisi nomor Anda di display board</li>
                                <li>Jika hampir giliran, siap-siap ke area loket</li>
                                <li>Siapkan dokumen yang diperlukan</li>
                                <li>Perhatikan pengumuman audio</li>
                                <li>Datang ke loket sesuai nomor yang dipanggil</li>
                            </ol>
                            <p><strong>⏰ Toleransi:</strong> Maksimal 10 menit setelah nomor dipanggil.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 6)">
                            <span>🔧 Aplikasi tidak berfungsi, apa yang harus dilakukan?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-6">
                            <p><strong>Troubleshooting mandiri:</strong></p>
                            <ul>
                                <li>Refresh browser (tarik ke bawah di mobile)</li>
                                <li>Pastikan koneksi internet stabil</li>
                                <li>Coba buka di browser lain</li>
                                <li>Clear cache browser</li>
                                <li>Restart aplikasi/browser</li>
                            </ul>
                            <p><strong>Jika masih bermasalah:</strong></p>
                            <ul>
                                <li>Ambil nomor antrian konvensional di mesin tiket</li>
                                <li>Tanyakan ke petugas di lokasi</li>
                                <li>Hubungi helpdesk IT (jika tersedia)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ('pengguna', 7)">
                            <span>🏃‍♂️ Bagaimana jika terlambat dan nomor sudah terlewat?</span>
                            <span class="faq-icon">▼</span>
                        </div>
                        <div class="faq-answer" id="faq-pengguna-7">
                            <p><strong>Jika terlambat >10 menit:</strong></p>
                            <ol>
                                <li>Nomor Anda akan hangus otomatis</li>
                                <li>Ambil nomor antrian baru</li>
                                <li>Atau tanyakan ke petugas untuk solusi</li>
                                <li>Beberapa kasus urgent bisa diprioritaskan</li>
                            </ol>
                            <p><strong>🎯 Saran:</strong> Datang 5-10 menit sebelum estimasi giliran untuk menghindari keterlambatan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification -->
        <div class="notification" id="notification"></div>
    </div>

    <script>
        // Main tab functionality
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
    </script>
</body>
</html>