let currentSchedules = [];
let timerInterval;
let toastTimeout;

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    const toastIcon = document.getElementById('toastIcon');

    toast.className = 'fixed top-5 right-5 z-[60] transform transition-all duration-500 flex items-center p-3 bg-white rounded-xl shadow-xl border-l-4';
    
    if (type === 'success') {
        toast.classList.add('border-green-500', 'text-gray-700');
        toastIcon.innerHTML = '<i class="bi bi-check-circle-fill text-green-500 text-lg"></i>';
    } else if (type === 'error') {
        toast.classList.add('border-red-500', 'text-gray-700');
        toastIcon.innerHTML = '<i class="bi bi-x-circle-fill text-red-500 text-lg"></i>';
    } else {
        toast.classList.add('border-primary', 'text-gray-700');
        toastIcon.innerHTML = '<i class="bi bi-info-circle-fill text-primary text-lg"></i>';
    }

    toastMessage.textContent = message;

    toast.classList.remove('translate-x-full', 'opacity-0');
    toast.classList.add('translate-x-0', 'opacity-100');

    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toast.classList.remove('translate-x-0', 'opacity-100');
        toast.classList.add('translate-x-full', 'opacity-0');
    }, 3000);
}

function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') { input.type = 'text'; icon.classList.replace('bi-eye-slash', 'bi-eye'); }
    else { input.type = 'password'; icon.classList.replace('bi-eye', 'bi-eye-slash'); }
}

function switchView(view) {
    document.getElementById('loginPage').classList.add('hidden');
    document.getElementById('loginPage').classList.remove('flex');
    document.getElementById('studentPage').classList.add('hidden');
    document.getElementById('adminPage').classList.add('hidden');
    document.getElementById('btnGuruSwitch').classList.add('hidden');

    if (view === 'login') {
        document.getElementById('mainNav').classList.add('hidden'); 
        document.getElementById('mainFooter').classList.add('hidden'); 
        document.getElementById('loginPage').classList.remove('hidden');
        document.getElementById('loginPage').classList.add('flex');
    } else {
        document.getElementById('mainNav').classList.remove('hidden'); 
        document.getElementById('mainFooter').classList.remove('hidden'); 
        
        if (view === 'student') {
            document.getElementById('studentPage').classList.remove('hidden');
            
            if (sessionStorage.getItem('isLoggedIn') === 'true') {
                document.getElementById('btnNavLogin').classList.add('hidden');
                document.getElementById('btnLogout').classList.remove('hidden');
                document.getElementById('userInfo').classList.remove('hidden');
                if (sessionStorage.getItem('role') === 'admin' || sessionStorage.getItem('role') === 'guru') {
                    document.getElementById('btnGuruSwitch').classList.remove('hidden');
                    document.getElementById('guruSwitchText').innerText = 'Mode Kelola';
                }
            } else {
                document.getElementById('btnNavLogin').classList.remove('hidden');
                document.getElementById('btnLogout').classList.add('hidden');
                document.getElementById('userInfo').classList.add('hidden');
            }
            loadClasses();
            loadPublicSchedules();
        } else if (view === 'admin') {
            document.getElementById('adminPage').classList.remove('hidden');
            document.getElementById('btnNavLogin').classList.add('hidden');
            document.getElementById('btnLogout').classList.remove('hidden');
            document.getElementById('userInfo').classList.remove('hidden');
            document.getElementById('btnGuruSwitch').classList.remove('hidden');
            document.getElementById('guruSwitchText').innerText = 'Mode Siswa';
            
            if (sessionStorage.getItem('role') === 'admin') {
                document.getElementById('masterDataSection').classList.remove('hidden');
                loadPendingTeachers();
            } else {
                document.getElementById('masterDataSection').classList.add('hidden');
            }
            
            loadClasses();
            loadGuruData(); 
            refreshAdminTable();
        }
    }
}

function toggleGuruView() {
    const currentView = document.getElementById('adminPage').classList.contains('hidden') ? 'student' : 'admin';
    if (currentView === 'student') switchView('admin'); else switchView('student');
}

function toggleAuthForm(type) {
    if (type === 'register') {
        document.getElementById('formLogin').classList.add('hidden');
        document.getElementById('formRegister').classList.remove('hidden');
    } else {
        document.getElementById('formRegister').classList.add('hidden');
        document.getElementById('formLogin').classList.remove('hidden');
    }
}

async function prosesAuth(e, type) {
    e.preventDefault();
    const url = 'api/api_auth.php';
    let data = { action: type };

    if (type === 'login') {
        data.email = document.getElementById('loginEmail').value;
        data.password = document.getElementById('loginPassword').value;
        document.getElementById('btnLogin').innerHTML = '<span class="loader"></span>';
    } else {
        data.nama = document.getElementById('regNama').value;
        data.email = document.getElementById('regEmail').value;
        data.password = document.getElementById('regPassword').value;
        data.mapel = document.getElementById('regMapel').value;
        data.tipe_akun = 'guru';
        document.getElementById('btnRegister').innerHTML = '<span class="loader"></span>';
    }

    try {
        const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
        const result = await res.json();
        
        if (result.status === 'success') {
            let pesanSukses = result.message;
            if (type === 'login' && (!pesanSukses || pesanSukses.trim() === '')) {
                pesanSukses = 'Berhasil masuk';
            } else if (type === 'register' && (!pesanSukses || pesanSukses.trim() === '')) {
                pesanSukses = 'Pendaftaran berhasil';
            }
            
            showToast(pesanSukses, 'success');

            if (type === 'login') {
                sessionStorage.setItem('isLoggedIn', 'true');
                sessionStorage.setItem('role', result.role);
                sessionStorage.setItem('nama', result.nama);
                document.getElementById('headerRole').innerText = result.role === 'admin' ? 'ADMIN' : 'GURU';
                document.getElementById('headerName').innerText = result.nama;
                
                if (result.role === 'calon_guru') {
                    showToast("Akun sedang ditinjau Admin.", "info");
                    logout(false);
                } else {
                    switchView('admin');
                }
            } else {
                toggleAuthForm('login');
            }
        } else {
            showToast(result.message || "Gagal memproses permintaan.", 'error');
        }
    } catch (err) {
        showToast("Terjadi kesalahan server.", "error");
    } finally {
        if (type === 'login') document.getElementById('btnLogin').innerText = 'MASUK';
        else document.getElementById('btnRegister').innerText = 'DAFTAR';
    }
}

function logout(showMsg = true) {
    if(!sessionStorage.getItem('isLoggedIn')) return;
    sessionStorage.clear();
    if(showMsg) showToast("Berhasil keluar", "success");
    switchView('student');
}

async function loadClasses() {
    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify({ action: 'get_classes' }) });
        const result = await res.json();
        if (result.status === 'success') {
            let optionsStudent = '<option value="" disabled selected>Pilih Kelas</option>';
            let optionsAdmin = '<option value="" disabled selected>Pilih Kelas</option>'; 
            
            result.data.forEach(kelas => { 
                let row = `<option value="${kelas}">${kelas}</option>`;
                optionsStudent += row; 
                optionsAdmin += row;
            });
            
            document.getElementById('filterKelas').innerHTML = optionsStudent;
            document.getElementById('adminFilterKelas').innerHTML = optionsAdmin;
        }
    } catch (err) { console.error(err); }
}

async function loadGuruData() {
    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify({ action: 'get_guru_dropdown' }) });
        const result = await res.json();
        if (result.status === 'success') {
            let options = '<option value="" disabled selected>Pilih Guru</option>';
            result.data.forEach(guru => {
                let combined = `${guru.mapel} - ${guru.nama}`;
                options += `<option value="${combined}">${combined}</option>`;
            });
            document.getElementById('inputCombined').innerHTML = options;
        }
    } catch (err) { console.error(err); }
}

async function loadPendingTeachers() {
    try {
        const res = await fetch('api/api_admin.php', { method: 'POST', body: JSON.stringify({ action: 'get_pending' }) });
        const result = await res.json();
        const tbody = document.getElementById('tablePendingTeachers');
        if (result.status === 'success') {
            let html = '';
            if (result.data.length === 0) {
                html = `<tr><td colspan="4" class="py-5 text-center text-gray-400 font-medium text-xs anim-hidden animate-slide-up">Tidak ada pendaftaran guru baru.</td></tr>`;
            } else {
                let delayCounter = 0;
                result.data.forEach(guru => {
                    let rowDelay = delayCounter * 80;
                    html += `
                    <tr class="hover:bg-gray-50/50 transition-colors anim-hidden animate-slide-up" style="animation-delay: ${rowDelay}ms">
                        <td class="py-2.5 px-4"><div class="font-bold text-gray-900">${guru.nama}</div></td>
                        <td class="py-2.5 px-4 text-gray-500">${guru.email}</td>
                        <td class="py-2.5 px-4"><span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold">${guru.mapel}</span></td>
                        <td class="py-2.5 px-4 text-right">
                            <button onclick="verifyTeacher(${guru.id}, 'terima')" class="bg-green-50 hover:bg-green-100 text-green-600 px-2.5 py-1 rounded-md text-[10px] font-bold transition-colors mr-1">Terima</button>
                            <button onclick="verifyTeacher(${guru.id}, 'tolak')" class="bg-red-50 hover:bg-red-100 text-red-600 px-2.5 py-1 rounded-md text-[10px] font-bold transition-colors">Tolak</button>
                        </td>
                    </tr>`;
                    delayCounter++;
                });
            }
            tbody.innerHTML = html;
        }
    } catch (err) { console.error(err); }
}

async function verifyTeacher(id, keputusan) {
    if(!confirm(`Apakah Anda yakin ingin ${keputusan} pendaftar ini?`)) return;
    try {
        const res = await fetch('api/api_admin.php', { method: 'POST', body: JSON.stringify({ action: 'verify', id: id, keputusan: keputusan }) });
        const result = await res.json();
        if (result.status === 'success') { showToast(result.message, 'success'); loadPendingTeachers(); loadGuruData(); } 
        else { showToast(result.message, 'error'); }
    } catch (err) { console.error(err); }
}

function toggleMapelFields() {
    const tipe = document.getElementById('tipeSelect').value;
    if (tipe === 'Pelajaran') { document.getElementById('mapelGroup').classList.remove('hidden'); } 
    else { document.getElementById('mapelGroup').classList.add('hidden'); }
}

async function submitSchedule(e) {
    e.preventDefault();
    const id = document.getElementById('editId').value;
    const actionType = id ? 'update_schedule' : 'save_schedule';
    const tipe = document.getElementById('tipeSelect').value;
    
    let mapelCombined = tipe === 'Pelajaran' ? document.getElementById('inputCombined').value : tipe;
    const ruang = document.getElementById('inputRuang').value;

    if(tipe === 'Pelajaran' && (mapelCombined === '' || mapelCombined === null)) {
        showToast("Pilih Pelajaran & Guru terlebih dahulu!", "error");
        return;
    }

    const data = {
        action: actionType,
        id: id,
        hari: document.getElementById('inputHari').value,
        kelas: document.getElementById('inputKelasForm').value, 
        tipe: tipe,
        mapelCombined: mapelCombined,
        jamMulai: document.getElementById('inputMulai').value,
        jamSelesai: document.getElementById('inputSelesai').value,
        ruang: ruang 
    };

    document.getElementById('btnSave').innerHTML = '<span class="loader"></span>';
    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify(data) });
        const result = await res.json();
        if (result.status === 'success') {
            showToast(result.message, 'success');
            document.getElementById('scheduleForm').reset();
            cancelEdit();
            refreshAdminTable();
            loadClasses();
            if(!document.getElementById('studentPage').classList.contains('hidden')){ loadPublicSchedules(); }
        } else { showToast(result.message, 'error'); }
    } catch (err) { showToast("Gagal menyimpan jadwal", "error"); }
    finally { document.getElementById('btnSave').innerText = id ? 'Update Jadwal' : 'Simpan'; }
}

function getDayIndex(hari) {
    const days = { 'Senin': 1, 'Selasa': 2, 'Rabu': 3, 'Kamis': 4, 'Jumat': 5, 'Sabtu': 6, 'Minggu': 0 };
    return days[hari];
}

async function loadPublicSchedules() {
    const kelas = document.getElementById('filterKelas').value;
    const hariFilter = document.getElementById('filterHari').value;
    
    if (kelas === "" || kelas === null) {
        document.getElementById('publicScheduleBody').innerHTML = `<tr class="anim-hidden animate-zoom-in"><td colspan="4" class="py-10 text-center text-gray-400 font-bold bg-gray-50/30 text-sm"><i class="bi bi-arrow-left-circle block text-2xl mb-1.5 text-gray-300"></i> Silakan pilih kelas di samping.</td></tr>`;
        document.getElementById('timerContainer').classList.add('hidden');
        clearInterval(timerInterval);
        return;
    }

    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify({ action: 'get_schedules', kelas: kelas }) });
        const result = await res.json();
        
        if (result.status === 'success') {
            currentSchedules = result.data.filter(item => hariFilter === '' || item.hari === hariFilter);
            const tbody = document.getElementById('publicScheduleBody');
            
            if (currentSchedules.length === 0) {
                tbody.innerHTML = `<tr class="anim-hidden animate-zoom-in"><td colspan="4" class="py-10 text-center text-gray-400 font-bold bg-gray-50/30 text-sm"><i class="bi bi-calendar-x block text-2xl mb-1.5 text-gray-300"></i> Tidak ada jadwal.</td></tr>`;
                document.getElementById('timerContainer').classList.add('hidden');
                clearInterval(timerInterval);
                return;
            }

            let html = '';
            const now = new Date();
            const currentDay = now.getDay();
            const currentTimeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
            
            let previousHari = '';
            let delayCounter = 0;

            currentSchedules.forEach(item => {
                const itemDayIndex = getDayIndex(item.hari);
                let isLive = false;
                
                if (itemDayIndex === currentDay && currentTimeStr >= item.jam_mulai && currentTimeStr <= item.jam_selesai) { isLive = true; }

                let statusBadge = isLive 
                    ? `<span class="inline-flex items-center gap-1.5 bg-green-50 text-green-600 px-2.5 py-1 rounded-md text-[10px] font-black tracking-widest uppercase status-pulse shadow-sm border border-green-100"><span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-ping"></span> Live</span>`
                    : `<span class="bg-gray-100 text-gray-400 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">Menunggu</span>`;
                
                if (itemDayIndex < currentDay || (itemDayIndex === currentDay && currentTimeStr > item.jam_selesai)) {
                    statusBadge = `<span class="bg-gray-50 text-gray-300 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider border border-gray-100">Selesai</span>`;
                }

                let iconMapel = item.tipe === 'Istirahat' ? '<i class="bi bi-cup-hot-fill text-amber-400 mr-2 text-base"></i>' : 
                              (item.tipe === 'Upacara' ? '<i class="bi bi-flag-fill text-red-400 mr-2 text-base"></i>' : '<i class="bi bi-book-half text-primary/70 mr-2 text-base"></i>');

                let rowDelay = delayCounter * 80;

                if (item.hari !== previousHari) {
                    previousHari = item.hari;
                    html += `
                        <tr class="bg-indigo-50/40 border-y border-indigo-100/50 anim-hidden animate-slide-up" style="animation-delay: ${rowDelay}ms">
                            <td colspan="4" class="px-5 py-2 text-left font-extrabold text-primary text-[10px] uppercase tracking-widest">
                                <i class="bi bi-calendar2-day-fill mr-1.5"></i> Jadwal Hari ${item.hari}
                            </td>
                        </tr>
                    `;
                    delayCounter++;
                    rowDelay = delayCounter * 80;
                }

                let ruangInfo = item.ruang && item.ruang.trim() !== '' 
                    ? `<div class="text-[10px] text-gray-400 mt-0.5 font-bold"><i class="bi bi-geo-alt-fill text-red-400 mr-1"></i> ${item.ruang}</div>` 
                    : '';

                html += `
                <tr class="${isLive ? 'bg-green-50/20' : 'hover:bg-gray-50/80'} transition-colors anim-hidden animate-slide-up" style="animation-delay: ${rowDelay}ms">
                    <td class="py-3 px-5 border-b border-gray-50">
                        <div class="font-bold text-gray-900">${item.hari}</div>
                        <div class="text-[11px] text-gray-500 font-semibold bg-gray-100 inline-block px-1.5 py-0.5 rounded mt-1">${item.jam_mulai} - ${item.jam_selesai}</div>
                    </td>
                    <td class="py-3 px-5 border-b border-gray-50">
                        <div class="font-extrabold text-gray-900 text-sm flex items-center">${iconMapel} ${item.mapel_guru}</div>
                        ${ruangInfo}
                    </td>
                    <td class="py-3 px-5 border-b border-gray-50 hidden md:table-cell"><span class="bg-gray-50 border border-gray-100 text-gray-600 px-2 py-0.5 rounded text-[11px] font-bold">${item.kelas}</span></td>
                    <td class="py-3 px-5 border-b border-gray-50 text-right">${statusBadge}</td>
                </tr>`;
                delayCounter++;
            });
            
            tbody.innerHTML = html;
            
            if (kelas !== '') { startTimer(); } 
            else { 
                document.getElementById('timerContainer').classList.add('hidden'); 
                clearInterval(timerInterval); 
            }
        }
    } catch (err) { console.error(err); }
}

function startTimer() {
    clearInterval(timerInterval);
    updateTimer();
    timerInterval = setInterval(updateTimer, 1000);
}

function updateTimer() {
    const now = new Date();
    const currentDay = now.getDay();
    const currentTimeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0') + ':' + now.getSeconds().toString().padStart(2, '0');
    
    let todaySch = currentSchedules.filter(item => getDayIndex(item.hari) === currentDay).sort((a,b) => a.jam_mulai.localeCompare(b.jam_mulai));
    const timerBox = document.getElementById('timerContainer');
    
    let active = todaySch.find(item => currentTimeStr >= item.jam_mulai + ':00' && currentTimeStr <= item.jam_selesai + ':00');
    let upcoming = todaySch.find(item => currentTimeStr < item.jam_mulai + ':00');

    function pad(n) { return n < 10 ? '0'+n : n; }

    if (active) {
        timerBox.classList.remove('hidden');
        document.getElementById('nextSubject').innerText = active.mapel_guru;
        document.getElementById('timerStatus').innerText = "SEDANG BERLANGSUNG";
        document.getElementById('countdownLabel').innerText = "Berakhir Dalam";
        document.getElementById('timerIcon').className = `bi bi-play-circle-fill text-green-400 text-2xl drop-shadow-md animate-pulse`;
        
        let ruangText = active.ruang ? `<i class="bi bi-geo-alt-fill text-primary text-[10px]"></i> ${active.ruang}` : `<i class="bi bi-geo-alt-fill text-primary text-[10px]"></i> ${active.kelas}`;
        document.getElementById('timerSubtext').innerHTML = ruangText;

        let end = new Date(); let [eh, em] = active.jam_selesai.split(':'); end.setHours(eh, em, 0);
        let diff = end - now;
        
        if(diff > 0) {
            let h = Math.floor((diff%(1000*60*60*24))/(1000*60*60)); let m = Math.floor((diff%(1000*60*60))/(1000*60)); let s = Math.floor((diff%(1000*60))/1000);
            document.getElementById('cd-hours').innerText = pad(h); document.getElementById('cd-minutes').innerText = pad(m); document.getElementById('cd-seconds').innerText = pad(s);
        }
    } else if (upcoming) {
        timerBox.classList.remove('hidden');
        document.getElementById('nextSubject').innerText = upcoming.mapel_guru;
        document.getElementById('timerStatus').innerText = "SELANJUTNYA";
        document.getElementById('countdownLabel').innerText = "Dimulai Dalam";
        document.getElementById('timerIcon').className = `bi bi-clock-history text-white text-2xl drop-shadow-md`;
        
        let ruangText = upcoming.ruang ? `<i class="bi bi-geo-alt-fill text-primary text-[10px]"></i> ${upcoming.ruang}` : `<i class="bi bi-geo-alt-fill text-primary text-[10px]"></i> ${upcoming.kelas}`;
        document.getElementById('timerSubtext').innerHTML = ruangText;

        let start = new Date(); let [sh, sm] = upcoming.jam_mulai.split(':'); start.setHours(sh, sm, 0);
        let diff = start - now;

        if(diff > 0) {
            let h = Math.floor((diff%(1000*60*60*24))/(1000*60*60)); let m = Math.floor((diff%(1000*60*60))/(1000*60)); let s = Math.floor((diff%(1000*60))/1000);
            document.getElementById('cd-hours').innerText = pad(h); document.getElementById('cd-minutes').innerText = pad(m); document.getElementById('cd-seconds').innerText = pad(s);
        }
    } else {
        if (todaySch.length > 0) {
            timerBox.classList.remove('hidden');
            document.getElementById('nextSubject').innerText = "Selesai"; 
            document.getElementById('timerStatus').innerText = "INFO HARI INI"; 
            document.getElementById('countdownLabel').innerText = "STATUS";
            document.getElementById('cd-hours').innerText = "--"; document.getElementById('cd-minutes').innerText = "--"; document.getElementById('cd-seconds').innerText = "--";
            document.getElementById('timerIcon').className = `bi bi-check-circle-fill text-green-400 text-2xl drop-shadow-md`;
            document.getElementById('timerSubtext').innerHTML = `<i class="bi bi-info-circle-fill text-secondary text-[10px] mr-1"></i>Sampai jumpa besok`;
        } else { timerBox.classList.add('hidden'); }
    }
}

async function refreshAdminTable() {
    const kelas = document.getElementById('adminFilterKelas').value;
    const hari = document.getElementById('adminFilterHari').value;
    
    if (kelas === "" || kelas === null) {
        document.getElementById('adminScheduleBody').innerHTML = `<tr class="anim-hidden animate-zoom-in"><td colspan="4" class="py-10 text-center text-gray-400 font-bold bg-gray-50/30 text-sm"><i class="bi bi-arrow-left-circle block text-2xl mb-1.5 text-gray-300"></i> Silakan pilih kelas.</td></tr>`;
        return;
    }

    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify({ action: 'get_schedules', kelas: kelas }) });
        const result = await res.json();
        
        if (result.status === 'success') {
            let filtered = result.data.filter(item => hari === '' || item.hari === hari);
            const tbody = document.getElementById('adminScheduleBody');
            let html = '';
            
            if(filtered.length === 0){
                html = `<tr class="anim-hidden animate-zoom-in"><td colspan="4" class="py-10 text-center text-gray-400 font-medium text-sm">Belum ada data jadwal.</td></tr>`;
            } else {
                let previousHariAdmin = '';
                let delayCounter = 0;

                filtered.forEach(item => {
                    let rowDelay = delayCounter * 80;

                    if (item.hari !== previousHariAdmin) {
                        previousHariAdmin = item.hari;
                        html += `
                            <tr class="bg-gray-100/80 border-y border-gray-200 anim-hidden animate-slide-up" style="animation-delay: ${rowDelay}ms">
                                <td colspan="4" class="px-4 py-2 text-left font-extrabold text-gray-700 text-[10px] uppercase tracking-widest">
                                    <i class="bi bi-calendar2-day-fill mr-1.5"></i> Jadwal Hari ${item.hari}
                                </td>
                            </tr>
                        `;
                        delayCounter++;
                        rowDelay = delayCounter * 80;
                    }

                    let ruangInfoAdmin = item.ruang && item.ruang.trim() !== '' 
                        ? `<div class="text-[10px] text-gray-400 mt-0.5 font-bold"><i class="bi bi-geo-alt-fill text-red-400 mr-1"></i> ${item.ruang}</div>` 
                        : '';

                    html += `
                    <tr class="hover:bg-gray-50/80 transition-colors anim-hidden animate-slide-up" style="animation-delay: ${rowDelay}ms">
                        <td class="py-2.5 px-4"><div class="font-bold text-gray-900">${item.hari}</div><div class="text-[11px] text-gray-500">${item.jam_mulai} - ${item.jam_selesai}</div></td>
                        <td class="py-2.5 px-4">
                            <div class="font-bold text-gray-800">${item.mapel_guru} <span class="text-[9px] bg-gray-100 px-1.5 py-0.5 rounded text-gray-500 ml-1 border border-gray-200">${item.tipe}</span></div>
                            ${ruangInfoAdmin}
                        </td>
                        <td class="py-2.5 px-4"><span class="bg-white border border-gray-200 shadow-sm text-gray-700 px-2 py-0.5 rounded text-[11px] font-bold">${item.kelas}</span></td>
                        <td class="py-2.5 px-4 text-right">
                            <button onclick='editSchedule(${JSON.stringify(item)})' class="bg-amber-50 hover:bg-amber-100 text-amber-600 px-2 py-1 rounded-md text-xs transition-colors mr-1" title="Edit"><i class="bi bi-pencil-square"></i></button>
                            <button onclick="deleteSchedule(${item.id})" class="bg-red-50 hover:bg-red-100 text-red-600 px-2 py-1 rounded-md text-xs transition-colors" title="Hapus"><i class="bi bi-trash3-fill"></i></button>
                        </td>
                    </tr>`;
                    delayCounter++;
                });
            }
            tbody.innerHTML = html;
        }
    } catch (err) { console.error(err); }
}

async function deleteSchedule(id) {
    if(!confirm('Yakin ingin menghapus jadwal ini?')) return;
    try {
        const res = await fetch('api/api_jadwal.php', { method: 'POST', body: JSON.stringify({ action: 'delete_schedule', id: id }) });
        const result = await res.json();
        if (result.status === 'success') { showToast(result.message, 'success'); refreshAdminTable(); loadClasses(); } 
        else { showToast(result.message, 'error'); }
    } catch (err) { console.error(err); }
}

function editSchedule(item) {
    document.getElementById('editId').value = item.id;
    document.getElementById('inputHari').value = item.hari;
    document.getElementById('inputKelasForm').value = item.kelas;
    document.getElementById('tipeSelect').value = item.tipe;
    
    document.getElementById('inputRuang').value = item.ruang || '';

    toggleMapelFields();
    if(item.tipe === 'Pelajaran') { document.getElementById('inputCombined').value = item.mapel_guru; }

    document.getElementById('inputMulai').value = item.jam_mulai;
    document.getElementById('inputSelesai').value = item.jam_selesai;
    
    document.getElementById('formTitle').innerText = 'Edit Jadwal';
    document.getElementById('formSubtitle').innerText = 'Ubah data jadwal terpilih';
    document.getElementById('formIcon').className = 'bi bi-pencil-square text-lg';
    document.getElementById('btnSave').innerText = 'Update';
    document.getElementById('btnCancelEdit').classList.remove('hidden');
    
    document.getElementById('formContainer').scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.getElementById('formContainer').classList.add('ring-4', 'ring-primary/20', 'transform', 'scale-[1.01]', 'transition-all');
    setTimeout(() => { document.getElementById('formContainer').classList.remove('ring-4', 'ring-primary/20', 'transform', 'scale-[1.01]'); }, 1000);
}

function cancelEdit() {
    document.getElementById('scheduleForm').reset();
    document.getElementById('editId').value = '';
    document.getElementById('formTitle').innerText = 'Tambah Jadwal';
    document.getElementById('formSubtitle').innerText = 'Form Data Baru';
    document.getElementById('formIcon').className = 'bi bi-calendar-plus-fill text-lg';
    document.getElementById('btnSave').innerText = 'Simpan';
    document.getElementById('btnCancelEdit').classList.add('hidden');
    toggleMapelFields();
}

window.onload = () => {
    if (sessionStorage.getItem('isLoggedIn') === 'true') {
        document.getElementById('headerRole').innerText = sessionStorage.getItem('role') === 'admin' ? 'ADMIN' : 'GURU';
        document.getElementById('headerName').innerText = sessionStorage.getItem('nama');
        switchView(sessionStorage.getItem('role') === 'admin' ? 'admin' : 'student'); 
    } else {
        switchView('student');
    }
};