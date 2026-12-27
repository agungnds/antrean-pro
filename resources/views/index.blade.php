<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Admin Antrean Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .status-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Full Height Grid for Public Mode */
        #publicDashboardGrid { 
            flex: 1; 
            min-height: 0; 
        }

        .transition-all-300 { transition: all 0.3s ease; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen transition-all-300">

    <!-- Section 1: Halaman Login Utama -->
    <div id="loginSection" class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md glass p-8 rounded-3xl shadow-2xl border border-white">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-slate-800">Antrean Pro</h1>
                <p class="text-slate-500 mt-2">Masuk ke Panel Kontrol</p>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Operator</label>
                    <input type="email" id="email" class="w-full p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="operator@email.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" class="w-full p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="••••••••">
                </div>
                <button onclick="handleLogin()" id="loginBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-200">
                    Masuk ke Sistem
                </button>
                
                <!-- Fitur Tambah Akun Baru -->
                <div class="text-center pt-2">
                    <p class="text-sm text-slate-500">Belum memiliki akun? 
                        <a href="javascript:void(0)" onclick="showRegisterModal()" class="text-blue-600 font-bold hover:underline">Daftar Akun Baru</a>
                    </p>
                </div>

                <div class="relative py-4">
                    <div class="absolute inset-0 flex items-center"><span class="w-full border-t border-slate-200"></span></div>
                    <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-2 text-slate-400">Atau</span></div>
                </div>
                <button onclick="showPublicDashboardLogin()" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 rounded-xl transition">
                    Buka Monitor Saja (Publik)
                </button>
            </div>
        </div>
    </div>

    <!-- Section 1.3: Modal Registrasi Akun Baru -->
    <div id="registerModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-2xl border border-slate-100 scale-95 transition-transform duration-300">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Daftar Akun Baru</h2>
                <p class="text-slate-500 mt-1">Buat email dan password untuk operator baru</p>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Baru</label>
                    <input type="email" id="regEmail" class="w-full p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="operator@email.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" id="regPassword" class="w-full p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="••••••••">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="hideAll(); document.getElementById('loginSection').classList.remove('hidden');" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl transition">
                        Batal
                    </button>
                    <button id="regBtn" onclick="handleRegister()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-lg">
                        Daftar Akun
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 1.4: Modal Konfirmasi Clear Data -->
    <div id="clearDataModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-red-900/20 backdrop-blur-sm">
        <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-2xl border border-red-100">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h2 id="clearDataTitle" class="text-2xl font-bold text-slate-800">Hapus Semua Data?</h2>
                <p id="clearDataDesc" class="text-slate-500 mt-2 text-sm">Tindakan ini akan menghapus seluruh riwayat antrean Anda secara permanen di database. Apakah Anda yakin?</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button onclick="document.getElementById('clearDataModal').classList.add('hidden')" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl transition">
                    Batal
                </button>
                <button id="confirmClearBtn" onclick="handleClearData()" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition shadow-lg">
                    Ya, Hapus Data
                </button>
            </div>
        </div>
    </div>

    <!-- Section 1.5: Modal Input Email Monitor Publik (Kustom) -->
    <div id="publicLoginModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-2xl border border-slate-100 scale-95 transition-transform duration-300">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Akses Monitor</h2>
                <p class="text-slate-500 mt-1">Masukkan email operator untuk menampilkan antrean</p>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email Operator</label>
                    <input type="email" id="publicEmailInput" class="w-full p-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-slate-800 outline-none transition" placeholder="operator@email.com">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="hideAll(); document.getElementById('loginSection').classList.remove('hidden');" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3 rounded-xl transition">
                        Batal
                    </button>
                    <button onclick="submitPublicDashboardLogin()" class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 rounded-xl transition shadow-lg">
                        Buka Monitor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Dashboard Monitor Publik (Full Screen Mode) -->
    <div id="publicDashboardSection" class="hidden h-screen transition-all-300 p-6 md:p-10 flex flex-col overflow-hidden bg-slate-100 text-slate-800">
        <div class="flex justify-between items-center mb-6 shrink-0">
            <div class="flex items-center gap-4">
                <h2 class="text-2xl md:text-3xl font-black tracking-tighter" id="publicTitle">MONITOR PUBLIK</h2>
                <div class="bg-green-500/20 text-green-600 px-3 py-1 rounded-full text-xs font-bold uppercase flex items-center gap-2" id="liveTag">
                    <span class="w-2 h-2 bg-green-500 rounded-full status-pulse"></span> LIVE
                </div>
            </div>
            <div class="flex items-center gap-3">
                <!-- Toggle Dark Mode Button -->
                <button onclick="toggleDarkMode()" class="p-2 rounded-xl transition-all-300 bg-slate-200 text-slate-600 hover:bg-slate-300" id="themeToggleBtn">
                    <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9h-1m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M14.5 12a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                    <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>
                <button onclick="logout()" class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-xl text-sm font-bold transition" id="exitBtn">Keluar</button>
            </div>
        </div>
        <div id="publicDashboardGrid" class="grid gap-6 items-stretch content-center">
            <!-- Konten dinamis fullscreen -->
        </div>
    </div>

    <!-- Section 3: PANEL ADMIN (Split View: Monitor + Kontrol) -->
    <div id="adminPanelSection" class="hidden min-h-screen flex flex-col lg:flex-row">
        
        <!-- SISI KIRI: Monitor Antrean Internal -->
        <div class="lg:w-1/2 bg-white border-r border-slate-200 p-6 flex flex-col shadow-inner">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Monitor Antrean</h2>
                    <p id="adminDashEmail" class="text-xs text-slate-400 truncate max-w-[200px]"></p>
                </div>
                <div class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full status-pulse"></span> LIVE
                </div>
            </div>
            
            <div id="adminDashboardGrid" class="flex-grow grid gap-4 content-start overflow-y-auto pr-2">
                <div class="text-center py-20 text-slate-300 italic">Memuat data...</div>
            </div>
        </div>

        <!-- SISI KANAN: Kontrol Operator -->
        <div class="lg:w-1/2 p-6 md:p-10 flex flex-col bg-slate-50/50">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-xl font-bold text-slate-800">Panel Kontrol</h2>
                
                <!-- Group Tombol Aksi di Header Panel Kontrol -->
                <div class="flex items-center gap-3">
                    <button onclick="showClearDataModal()" class="text-slate-400 hover:text-red-500 flex items-center gap-1 text-sm font-semibold transition bg-slate-100/50 hover:bg-red-50 px-3 py-1.5 rounded-lg border border-transparent hover:border-red-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Clear Data
                    </button>
                    <div class="w-px h-4 bg-slate-200"></div>
                    <button onclick="logout()" class="text-slate-400 hover:text-red-500 text-sm font-semibold transition">Logout</button>
                </div>
            </div>

            <!-- Bagian Pilih Prefix -->
            <div id="prefixAction" class="space-y-6">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-slate-800">Pilih Jalur Counter</h3>
                    <p class="text-slate-500">Pilih kode antrean yang akan dikelola</p>
                </div>
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-3" id="prefixGrid"></div>
            </div>

            <!-- Bagian Counter Control -->
            <div id="counterAction" class="hidden flex-grow flex flex-col items-center justify-center space-y-8">
                <button onclick="backToPrefix()" class="text-blue-600 hover:underline text-sm font-medium">← Ganti Jalur Antrean</button>
                <div class="text-center">
                    <span id="activePrefixLabel" class="bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-bold uppercase">Counter A</span>
                    <div id="queueDisplay" class="text-[10rem] md:text-[12rem] font-black text-slate-900 leading-none my-4 tabular-nums">A000</div>
                    <p class="text-slate-400 font-medium">Nomor Sedang Dipanggil</p>
                </div>
                <div class="w-full max-w-sm space-y-4">
                    <button onclick="callNext()" id="nextBtn" class="w-full bg-green-500 hover:bg-green-600 text-white text-2xl font-bold py-6 rounded-2xl transition shadow-xl shadow-green-100">
                        PANGGIL BERIKUTNYA
                    </button>
                    <button onclick="repeatCall()" class="w-full bg-amber-100 hover:bg-amber-200 text-amber-700 font-bold py-4 rounded-xl transition">
                        ULANGI SUARA
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentUser = "";
        let currentPrefix = "";
        let currentRawNumber = 0;
        let dashboardEmail = "";
        let refreshInterval = null;
        let isPublicMode = false;
        let isDarkMode = false;

        // Cache data terakhir untuk mendeteksi perubahan antrean di monitor publik
        let lastDashboardData = null;

        let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        async function apiPost(url, payload) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kesalahan pada server.');
            }
            return data;
        }

        async function apiGet(url, params) {
            const query = new URLSearchParams(params).toString();
            const response = await fetch(`${url}?${query}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kesalahan pada server.');
            }
            return data;
        }

        // Inisialisasi A-Z
        const grid = document.getElementById('prefixGrid');
        "ABCDEFGHIJKLMNOPQRSTUVWXYZ".split("").forEach(letter => {
            const btn = document.createElement('button');
            btn.className = "bg-white border border-slate-200 hover:border-blue-500 hover:bg-blue-50 p-4 rounded-xl font-bold text-slate-700 transition shadow-sm text-lg";
            btn.innerText = letter;
            btn.onclick = () => selectPrefix(letter);
            grid.appendChild(btn);
        });

        function handleLogin() {
            const emailInput = document.getElementById('email').value;
            const passInput = document.getElementById('password').value;
            const btn = document.getElementById('loginBtn');
            if(!emailInput || !passInput) { alert("Masukkan email dan password"); return; }

            btn.innerText = "Memproses..."; btn.disabled = true;

            apiPost('/api/login', { email: emailInput, password: passInput })
                .then(res => {
                    btn.innerText = "Masuk ke Sistem"; btn.disabled = false;
                    if (res && res.success) {
                        currentUser = res.email;
                        dashboardEmail = res.email;
                        isPublicMode = false;
                        startApp();
                    } else {
                        alert("Login Gagal!");
                    }
                })
                .catch(err => {
                    alert("Error Server: " + err.message);
                    btn.innerText = "Masuk ke Sistem"; btn.disabled = false;
                });
        }

        function showRegisterModal() {
            hideAll();
            document.getElementById('registerModal').classList.remove('hidden');
            document.getElementById('regEmail').focus();
        }

        function handleRegister() {
            const email = document.getElementById('regEmail').value;
            const pass = document.getElementById('regPassword').value;
            const btn = document.getElementById('regBtn');
            if(!email || !pass) { alert("Email dan Password tidak boleh kosong"); return; }
            btn.innerText = "Mendaftar..."; btn.disabled = true;

            apiPost('/api/register', { email: email, password: pass })
                .then(res => {
                    btn.innerText = "Daftar Akun"; btn.disabled = false;
                    if (res.success) {
                        alert("Berhasil mendaftar! Silakan login.");
                        logout();
                    } else {
                        alert(res.message);
                    }
                })
                .catch(err => {
                    btn.innerText = "Daftar Akun"; btn.disabled = false;
                    alert("Error Server: " + err.message);
                });
        }

        function showClearDataModal() {
            const titleEl = document.getElementById('clearDataTitle');
            const descEl = document.getElementById('clearDataDesc');

            if (currentPrefix) {
                titleEl.innerText = `Hapus Data Jalur ${currentPrefix}?`;
                descEl.innerText = `Tindakan ini hanya akan menghapus riwayat antrean untuk jalur ${currentPrefix} secara permanen. Jalur lainnya tetap aman. Apakah Anda yakin?`;
            } else {
                titleEl.innerText = "Hapus Semua Data?";
                descEl.innerText = "Tindakan ini akan menghapus seluruh riwayat antrean dari semua jalur secara permanen di database. Apakah Anda yakin?";
            }

            document.getElementById('clearDataModal').classList.remove('hidden');
        }

        function handleClearData() {
            const btn = document.getElementById('confirmClearBtn');
            btn.innerText = "Menghapus..."; btn.disabled = true;

            const payload = currentPrefix
                ? { email: currentUser, prefix: currentPrefix }
                : { email: currentUser };

            apiPost('/api/clear-data', payload)
                .then(res => {
                    btn.innerText = "Ya, Hapus Data"; btn.disabled = false;
                    document.getElementById('clearDataModal').classList.add('hidden');
                    if (res.success) {
                        currentRawNumber = 0;
                        if (currentPrefix) {
                            updateDisplay(currentPrefix + "000");
                        }
                        refreshDashboard();
                    }
                })
                .catch(err => {
                    btn.innerText = "Ya, Hapus Data"; btn.disabled = false;
                    alert("Error Server: " + err.message);
                });
        }

        function showPublicDashboardLogin() {
            hideAll();
            document.getElementById('publicLoginModal').classList.remove('hidden');
            document.getElementById('publicEmailInput').focus();
        }

        function submitPublicDashboardLogin() {
            const email = document.getElementById('publicEmailInput').value;
            if (email) {
                dashboardEmail = email;
                isPublicMode = true;
                startApp();
            } else {
                alert("Silakan masukkan alamat email yang valid.");
            }
        }

        function startApp() {
            hideAll();
            // Reset cache data terakhir saat monitor baru dibuka
            lastDashboardData = null;

            if (isPublicMode) {
                document.getElementById('publicDashboardSection').classList.remove('hidden');
                updateThemeUI();
            } else {
                document.getElementById('adminPanelSection').classList.remove('hidden');
                document.getElementById('adminDashEmail').innerText = dashboardEmail;
            }

            refreshDashboard();
            if (refreshInterval) clearInterval(refreshInterval);
            refreshInterval = setInterval(refreshDashboard, 5000);
        }

        function toggleDarkMode() {
            isDarkMode = !isDarkMode;
            updateThemeUI();
            refreshDashboard();
        }

        function updateThemeUI() {
            const section = document.getElementById('publicDashboardSection');
            if (!section) return;

            const themeBtn = document.getElementById('themeToggleBtn');
            const sunIcon = document.getElementById('sunIcon');
            const moonIcon = document.getElementById('moonIcon');
            const exitBtn = document.getElementById('exitBtn');
            const publicTitle = document.getElementById('publicTitle');
            const liveTag = document.getElementById('liveTag');

            if (isDarkMode) {
                section.className = "h-screen transition-all-300 p-6 md:p-10 flex flex-col overflow-hidden bg-slate-900 text-white";
                themeBtn.className = "p-2 rounded-xl transition-all-300 bg-slate-800 text-amber-400 hover:bg-slate-700";
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
                exitBtn.className = "bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold transition";
                publicTitle.className = "text-2xl md:text-3xl font-black tracking-tighter text-white";
                liveTag.className = "bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-bold uppercase flex items-center gap-2";
            } else {
                section.className = "h-screen transition-all-300 p-6 md:p-10 flex flex-col overflow-hidden bg-slate-100 text-slate-800";
                themeBtn.className = "p-2 rounded-xl transition-all-300 bg-slate-200 text-slate-600 hover:bg-slate-300";
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
                exitBtn.className = "bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-xl text-sm font-bold transition";
                publicTitle.className = "text-2xl md:text-3xl font-black tracking-tighter text-slate-800";
                liveTag.className = "bg-green-500/20 text-green-600 px-3 py-1 rounded-full text-xs font-bold uppercase flex items-center gap-2";
            }
        }

        function refreshDashboard() {
            if (!dashboardEmail) return;
            const targetGridId = isPublicMode ? 'publicDashboardGrid' : 'adminDashboardGrid';

            apiGet('/api/dashboard', { email: dashboardEmail })
                .then(data => {
                    // Logika deteksi suara panggil antrean untuk monitor publik
                    if (isPublicMode && lastDashboardData) {
                        Object.keys(data).forEach(prefix => {
                            // Jika ada prefix baru atau nomor di prefix lama berubah
                            if (!lastDashboardData[prefix] || data[prefix] !== lastDashboardData[prefix]) {
                                // Panggil suara untuk nomor yang baru muncul
                                speak(data[prefix]);
                            }
                        });
                    }

                    // Update cache data terakhir
                    lastDashboardData = data;

                    renderDashboard(targetGridId, data);
                })
                .catch(err => {
                    console.error('Gagal memuat dashboard:', err);
                });
        }

        function renderDashboard(gridId, data) {
            const container = document.getElementById(gridId);
            if (!container) return;
            const keys = Object.keys(data).sort();
            const count = keys.length;

            if(count === 0) {
                const emptyColor = (isPublicMode && isDarkMode) ? 'text-slate-500' : 'text-slate-400';
                container.innerHTML = `<div class="col-span-full py-20 text-center ${emptyColor} italic text-2xl">Belum ada antrean yang aktif.</div>`;
                return;
            }

            let gridCols = "grid-cols-1", fontSize = "text-6xl md:text-7xl", labelSize = "text-lg";

            if (isPublicMode) {
                if (count === 1) { gridCols = "grid-cols-1"; fontSize = "text-[15rem] md:text-[22rem]"; labelSize = "text-4xl md:text-6xl"; }
                else if (count === 2) { gridCols = "grid-cols-1 md:grid-cols-2"; fontSize = "text-[12rem] md:text-[15rem]"; labelSize = "text-3xl md:text-5xl"; }
                else if (count <= 4) { gridCols = "grid-cols-2"; fontSize = "text-[8rem] md:text-[11rem]"; labelSize = "text-2xl md:text-4xl"; }
                else { gridCols = "grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"; fontSize = "text-7xl md:text-9xl"; labelSize = "text-xl md:text-2xl"; }
            } else {
                gridCols = count >= 2 ? "grid-cols-1 xl:grid-cols-2" : "grid-cols-1";
                fontSize = "text-5xl md:text-6xl";
                labelSize = "text-sm";
            }

            container.className = `grid gap-6 items-stretch content-center flex-grow ${gridCols}`;
            container.innerHTML = "";

            keys.forEach(prefix => {
                const card = document.createElement('div');
                let themeClasses = isPublicMode
                    ? (isDarkMode ? "bg-slate-800 border-slate-700 text-white shadow-none" : "bg-white border-slate-200 text-slate-800 shadow-xl")
                    : "bg-white border-slate-100 shadow-sm text-slate-800";

                card.className = `${themeClasses} p-8 rounded-[2.5rem] border-2 flex flex-col items-center justify-center transition-all-300 transform hover:scale-[1.01]`;

                const labelEl = document.createElement('div');
                labelEl.className = `text-blue-500 font-black uppercase tracking-widest mb-2 ${labelSize}`;
                labelEl.textContent = `LOKET ${prefix}`;

                const numberEl = document.createElement('div');
                numberEl.className = `font-black leading-none tabular-nums ${fontSize}`;
                numberEl.textContent = data[prefix];

                card.appendChild(labelEl);
                card.appendChild(numberEl);
                container.appendChild(card);
            });
        }

        function selectPrefix(prefix) {
            currentPrefix = prefix;
            document.getElementById('activePrefixLabel').innerText = "Counter " + prefix;
            document.getElementById('prefixAction').classList.add('hidden');
            document.getElementById('counterAction').classList.remove('hidden');

            apiGet('/api/latest-number', { email: currentUser, prefix: prefix })
                .then(res => {
                    currentRawNumber = res.number || 0;
                    updateDisplay(prefix + currentRawNumber.toString().padStart(3, '0'));
                })
                .catch(() => {
                    currentRawNumber = 0;
                    updateDisplay(prefix + "000");
                });
        }

        function callNext() {
            const btn = document.getElementById('nextBtn');
            btn.disabled = true; btn.innerText = "Memproses...";

            apiPost('/api/next-queue', { email: currentUser, prefix: currentPrefix })
                .then(res => {
                    btn.disabled = false; btn.innerText = "PANGGIL BERIKUTNYA";
                    currentRawNumber = res.number;
                    updateDisplay(res.formatted);
                    speak(res.formatted);
                    refreshDashboard();
                })
                .catch(err => {
                    btn.disabled = false; btn.innerText = "PANGGIL BERIKUTNYA";
                    alert("Error Server: " + err.message);
                });
        }

        function backToPrefix() {
            currentPrefix = null;
            document.getElementById('counterAction').classList.add('hidden');
            document.getElementById('prefixAction').classList.remove('hidden');
        }

        function hideAll() {
            if (refreshInterval) clearInterval(refreshInterval);
            document.getElementById('loginSection').classList.add('hidden');
            document.getElementById('registerModal').classList.add('hidden');
            document.getElementById('clearDataModal').classList.add('hidden');
            document.getElementById('publicLoginModal').classList.add('hidden');
            document.getElementById('publicDashboardSection').classList.add('hidden');
            document.getElementById('adminPanelSection').classList.add('hidden');
        }

        function logout() {
            if (currentUser) {
                apiPost('/api/logout', {})
                    .then(res => {
                        if (res && res.csrfToken) {
                            csrfToken = res.csrfToken;
                            document.querySelector('meta[name="csrf-token"]').setAttribute('content', csrfToken);
                        }
                    })
                    .catch(() => {});
            }
            hideAll();
            currentUser = ""; dashboardEmail = ""; isDarkMode = false; lastDashboardData = null;
            document.getElementById('email').value = ""; document.getElementById('password').value = "";
            document.getElementById('regEmail').value = ""; document.getElementById('regPassword').value = "";
            document.getElementById('publicEmailInput').value = "";
            document.getElementById('loginSection').classList.remove('hidden');
        }

        function updateDisplay(val) { document.getElementById('queueDisplay').innerText = val; }

        function speak(text) {
            if (!window.speechSynthesis) return;
            const prefix = text.charAt(0);
            const numbers = text.substring(1).split("").join(" ");
            const msg = new SpeechSynthesisUtterance(`Nomor antrean, ${prefix}, ${numbers}`);
            msg.lang = 'id-ID'; msg.rate = 0.9;
            window.speechSynthesis.speak(msg);
        }

        function repeatCall() { if(currentRawNumber > 0) speak(document.getElementById('queueDisplay').innerText); }
    </script>
</body>
</html>
