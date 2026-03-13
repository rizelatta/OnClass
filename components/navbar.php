<nav id="mainNav" class="bg-white/60 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 shadow-sm anim-hidden animate-slide-down">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
        <div class="flex items-center gap-2 cursor-pointer group" onclick="logout()">
            <div class="bg-primary text-white rounded-lg w-8 h-8 flex items-center justify-center text-sm shadow-md group-hover:scale-105 transition-transform duration-300">
                <i class="bi bi-calendar2-check-fill"></i>
            </div>
            <div>
                <h6 class="m-0 font-extrabold text-lg tracking-tight text-gray-900 leading-tight">OnClass</h6>
                <span id="userInfo" class="text-[9px] text-gray-500 hidden font-bold uppercase tracking-wider block leading-none"><span id="headerRole" class="text-primary">User</span> • <span id="headerName">...</span></span>
            </div>
        </div>
        <div class="flex gap-2 items-center">
            <button id="btnNavLogin" onclick="switchView('login')" class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-1.5 rounded-lg text-xs font-bold shadow-md transition-all duration-300 flex items-center gap-1.5 hover:scale-105">
                <i class="bi bi-person-circle"></i> Login Staff
            </button>
            <button id="btnGuruSwitch" onclick="toggleGuruView()" class="hidden bg-indigo-50/80 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 px-4 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 flex items-center gap-1.5 shadow-sm hover:scale-105">
                <i class="bi bi-toggles"></i> <span id="guruSwitchText">Mode Kelola</span>
            </button>
            <button id="btnLogout" onclick="logout()" class="hidden bg-red-50/80 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 flex items-center gap-1.5 shadow-sm hover:scale-105">
                <i class="bi bi-box-arrow-right text-sm"></i> <span class="hidden sm:inline">Keluar</span>
            </button>
        </div>
    </div>
</nav>