<div id="studentPage" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 pt-6 w-full">
    <div class="flex flex-col lg:flex-row gap-6 items-start">
        <div class="w-full lg:w-[300px] xl:w-[340px] shrink-0 lg:sticky lg:top-20 flex flex-col gap-4 anim-hidden animate-slide-right anim-delay-100">
            <div class="bg-white p-5 rounded-2xl shadow-md border border-gray-100 transition-all hover:shadow-lg duration-300">
                <div class="flex justify-between items-center mb-3">
                    <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Jadwal Kelas</h1>
                    <span class="flex items-center gap-1.5 px-2 py-1 bg-indigo-50/80 text-primary border border-indigo-100 text-[9px] font-bold uppercase tracking-wider rounded-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span> Live
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-2 w-full">
                    <div class="relative">
                        <i class="bi bi-geo-alt-fill absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                        <select id="filterKelas" onchange="loadPublicSchedules()" class="w-full appearance-none pl-8 pr-6 py-2 bg-gray-50 border border-gray-200 rounded-lg outline-none text-xs font-bold text-gray-800 cursor-pointer focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all duration-300">
                            <option value="" disabled selected>Pilih Kelas</option>
                        </select>
                        <i class="bi bi-chevron-expand absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <i class="bi bi-calendar-event absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                        <select id="filterHari" onchange="loadPublicSchedules()" class="w-full appearance-none pl-8 pr-6 py-2 bg-gray-50 border border-gray-200 rounded-lg outline-none text-xs font-bold text-gray-800 cursor-pointer focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all duration-300">
                            <option value="">Semua Hari</option><option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option>
                        </select>
                        <i class="bi bi-chevron-expand absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <div id="timerContainer" class="hidden relative overflow-hidden bg-gradient-to-br from-darkBg via-surface to-darkBg p-5 rounded-2xl shadow-xl border border-gray-800 text-center group anim-hidden animate-zoom-in">
                <div class="absolute top-0 right-0 w-40 h-40 bg-primary opacity-20 rounded-full blur-[60px] transform translate-x-1/2 -translate-y-1/2"></div>
                <div class="relative z-10 flex flex-col items-center gap-3">
                    <div class="p-3 glass-timer rounded-xl flex items-center justify-center transition-transform duration-500 group-hover:scale-110">
                        <i id="timerIcon" class="bi bi-clock-history text-2xl text-white drop-shadow-md"></i>
                    </div>
                    <div class="leading-tight">
                        <span id="timerStatus" class="inline-block px-2 py-0.5 bg-white/10 backdrop-blur-sm border border-white/10 text-white/90 font-bold text-[9px] tracking-widest uppercase rounded mb-1.5 transition-all">Mata Pelajaran Selanjutnya</span>
                        <h3 id="nextSubject" class="text-xl font-black text-white tracking-tight drop-shadow-sm truncate w-[260px] transition-all">-</h3>
                        <p id="timerSubtext" class="text-gray-400 text-xs mt-1 font-medium flex items-center justify-center gap-1.5 transition-all"><i class="bi bi-geo-alt-fill text-primary text-[10px]"></i> Kelas Terpilih</p>
                    </div>
                    <div class="w-full border-t border-gray-700/50 pt-3 mt-1">
                        <p class="text-gray-400 text-[9px] font-bold tracking-[0.2em] uppercase mb-2" id="countdownLabel">Dimulai Dalam</p>
                        <div class="flex items-center justify-center gap-2">
                            <div class="flex flex-col items-center justify-center glass-timer rounded-lg w-12 h-14 shadow-md"><span id="cd-hours" class="text-xl font-black text-white drop-shadow-sm tabular-nums">00</span><span class="text-[8px] uppercase font-bold text-gray-400 tracking-wider mt-0.5">Jam</span></div>
                            <div class="text-lg font-black text-gray-600 animate-pulse pb-3">:</div>
                            <div class="flex flex-col items-center justify-center glass-timer rounded-lg w-12 h-14 shadow-md"><span id="cd-minutes" class="text-xl font-black text-white drop-shadow-sm tabular-nums">00</span><span class="text-[8px] uppercase font-bold text-gray-400 tracking-wider mt-0.5">Mnt</span></div>
                            <div class="text-lg font-black text-gray-600 animate-pulse pb-3">:</div>
                            <div class="flex flex-col items-center justify-center glass-timer rounded-lg w-12 h-14 shadow-md relative overflow-hidden">
                                <div class="absolute inset-0 bg-primary/10 animate-pulse"></div>
                                <span id="cd-seconds" class="text-xl font-black text-primary drop-shadow-sm tabular-nums relative z-10">00</span><span class="text-[8px] uppercase font-bold text-gray-400 tracking-wider mt-0.5 relative z-10">Dtk</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 w-full bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden anim-hidden animate-slide-left anim-delay-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/80 text-gray-500 text-[10px] font-extrabold uppercase tracking-widest border-b border-gray-100">
                            <th class="py-3 px-5 whitespace-nowrap">Hari & Waktu</th>
                            <th class="py-3 px-5">Mata Pelajaran</th>
                            <th class="py-3 px-5 hidden md:table-cell">Kelas</th>
                            <th class="py-3 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="publicScheduleBody" class="divide-y divide-gray-50 text-gray-800 text-sm font-medium">
                        </tbody>
                </table>
            </div>
        </div>
    </div>
</div>