<div id="adminPage" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 pt-6 w-full">
    <div id="masterDataSection" class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 mb-6 hidden anim-hidden animate-slide-down anim-delay-100">
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-50 border border-amber-100 text-amber-500 rounded-xl flex items-center justify-center"><i class="bi bi-person-vcard-fill text-lg"></i></div>
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900 m-0 leading-tight">Verifikasi Guru</h2>
                    <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wider mt-0.5">Pendaftaran Baru</p>
                </div>
            </div>
            <button onclick="loadPendingTeachers()" class="text-xs bg-gray-50 hover:bg-gray-100 text-gray-700 px-3 py-2 rounded-lg font-bold transition-all duration-300 flex items-center gap-1.5 border border-gray-200 hover:scale-105"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50/80 text-gray-500 text-[10px] font-bold uppercase tracking-widest border-y border-gray-100">
                        <th class="py-2 px-4">Nama Lengkap</th>
                        <th class="py-2 px-4">Email</th>
                        <th class="py-2 px-4">Mapel</th>
                        <th class="py-2 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tablePendingTeachers" class="divide-y divide-gray-50"></tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">
        <div class="w-full lg:w-[300px] xl:w-[340px] shrink-0 lg:sticky lg:top-20 anim-hidden animate-slide-right anim-delay-200">
            <div class="bg-white p-5 rounded-2xl shadow-md border border-gray-100" id="formContainer">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-primary/10 border border-primary/20 text-primary rounded-xl flex items-center justify-center"><i id="formIcon" class="bi bi-calendar-plus-fill text-lg"></i></div>
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900 m-0 leading-tight" id="formTitle">Tambah Jadwal</h2>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mt-0.5" id="formSubtitle">Form Data Baru</p>
                    </div>
                </div>
                
                <form id="scheduleForm" onsubmit="submitSchedule(event)" class="space-y-4">
                    <input type="hidden" id="editId" value="">
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Hari</label>
                            <select id="inputHari" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" required>
                                <option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Kelas</label>
                            <select id="inputKelasForm" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" required>
                                <option value="" disabled selected>Pilih</option>
                                <optgroup label="Kelas X">
                                    <option value="X AKL">X AKL</option><option value="X BR">X BR</option><option value="X MP">X MP</option><option value="X PPLG">X PPLG</option><option value="X DKV">X DKV</option>
                                </optgroup>
                                <optgroup label="Kelas XI">
                                    <option value="XI AKL">XI AKL</option><option value="XI BR 1">XI BR 1</option><option value="XI BR 2">XI BR 2</option><option value="XI MP">XI MP</option><option value="XI PPLG 1">XI PPLG 1</option><option value="XI PPLG 2">XI PPLG 2</option><option value="XI DKV">XI DKV</option>
                                </optgroup>
                                <optgroup label="Kelas XII">
                                    <option value="XII AKL">XII AKL</option><option value="XII BR">XII BR</option><option value="XII MP">XII MP</option><option value="XII PPLG">XII PPLG</option><option value="XII DKV">XII DKV</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Tipe Kegiatan</label>
                        <select id="tipeSelect" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" onchange="toggleMapelFields()">
                            <option value="Pelajaran">Pelajaran</option><option value="Istirahat">Istirahat</option><option value="Upacara">Upacara</option>
                        </select>
                    </div>

                    <div id="mapelGroup">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Pelajaran & Guru</label>
                        <select id="inputCombined" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300">
                            <option value="" disabled selected>Memuat Data...</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5"><i class="bi bi-geo-alt-fill mr-1"></i> Ruang</label>
                        <input type="text" id="inputRuang" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" placeholder="Lab Komputer">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Mulai</label>
                            <input type="time" id="inputMulai" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Selesai</label>
                            <input type="time" id="inputSelesai" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-primary/20 focus:bg-white rounded-lg outline-none font-bold text-xs transition-all duration-300" required>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex gap-2">
                        <button type="submit" id="btnSave" class="flex-1 bg-gray-900 text-white hover:bg-gray-800 font-extrabold py-2.5 rounded-lg transition-all duration-300 shadow-md text-xs hover:-translate-y-0.5 transform">Simpan</button>
                        <button type="button" id="btnCancelEdit" onclick="cancelEdit()" class="hidden bg-red-50 border border-red-100 text-red-600 font-extrabold py-2.5 px-4 rounded-lg hover:bg-red-100 transition-all duration-300 text-xs">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="flex-1 w-full anim-hidden animate-slide-left anim-delay-300">
            <div class="bg-white p-5 rounded-2xl shadow-md border border-gray-100">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900 m-0">Data Jadwal</h2>
                        <p class="text-[11px] text-gray-500 font-bold mt-0.5">Kelola database jadwal sekolah</p>
                    </div>
                    <div class="flex gap-2 w-full sm:w-auto text-gray-800">
                        <select id="adminFilterKelas" onchange="refreshAdminTable()" class="appearance-none px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg outline-none font-bold text-xs w-full sm:w-auto cursor-pointer focus:ring-2 focus:ring-primary/20 transition-all duration-300">
                            <option value="" disabled selected>Pilih Kelas</option>
                        </select>
                        <select id="adminFilterHari" onchange="refreshAdminTable()" class="appearance-none px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg outline-none font-bold text-xs w-full sm:w-auto cursor-pointer focus:ring-2 focus:ring-primary/20 transition-all duration-300">
                            <option value="">Semua Hari</option><option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option>
                        </select>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50/80 text-gray-500 text-[10px] font-bold uppercase tracking-widest border-y border-gray-100">
                                <th class="py-2.5 px-4 whitespace-nowrap">Hari & Jam</th>
                                <th class="py-2.5 px-4">Kegiatan / Pelajaran</th>
                                <th class="py-2.5 px-4">Kelas</th>
                                <th class="py-2.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="adminScheduleBody" class="divide-y divide-gray-50 font-medium">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>