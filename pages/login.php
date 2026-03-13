<div id="loginPage" class="hidden flex-1 flex-col items-center justify-center relative p-4 z-10 w-full">
    <button onclick="switchView('student')" class="absolute top-6 left-6 flex items-center gap-2 group z-20 outline-none anim-hidden animate-slide-right">
        <div class="w-10 h-10 flex items-center justify-center bg-white/40 group-hover:bg-white/80 backdrop-blur-md border border-white/60 text-gray-800 rounded-full transition-all duration-300 shadow-sm">
            <i class="bi bi-arrow-left text-lg group-hover:-translate-x-1 transition-transform duration-300"></i>
        </div>
        <span class="text-xs font-bold text-gray-700 opacity-0 group-hover:opacity-100 -translate-x-3 group-hover:translate-x-0 transition-all duration-300 pointer-events-none hidden sm:block">Kembali</span>
    </button>

    <div id="formLogin" class="w-full max-w-[24rem] bg-white/20 shadow-2xl rounded-2xl p-6 sm:p-8 relative z-10 border border-white/50 backdrop-blur-xl mt-10 sm:mt-0 anim-hidden animate-zoom-in anim-delay-100">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-50 border border-indigo-100 shadow-inner text-primary rounded-xl mb-3"><i class="bi bi-fingerprint text-2xl"></i></div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-1">Portal Staff</h2>
            <p class="text-gray-600 text-xs font-semibold">Masuk khusus Admin & Guru</p>
        </div>
        <form onsubmit="prosesAuth(event, 'login')" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Email Staff</label>
                <div class="relative">
                    <i class="bi bi-envelope absolute left-3.5 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="email" id="loginEmail" placeholder="nama@sekolah.com" class="w-full pl-9 pr-3 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <i class="bi bi-shield-lock absolute left-3.5 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="password" id="loginPassword" placeholder="••••••••" class="w-full pl-9 pr-10 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required>
                    <button type="button" onclick="togglePassword('loginPassword', 'eyeLogin')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                        <i id="eyeLogin" class="bi bi-eye-slash text-sm"></i>
                    </button>
                </div>
            </div>
            <button type="submit" id="btnLogin" class="w-full bg-gray-900 text-white hover:bg-gray-800 hover:shadow-lg font-bold py-3 rounded-lg shadow-md transition-all duration-300 mt-2 text-sm transform hover:-translate-y-0.5">MASUK</button>
        </form>
        <div class="text-center mt-5"><button onclick="toggleAuthForm('register')" class="text-xs text-gray-600 font-semibold hover:text-primary transition-colors duration-300">Guru baru? <span class="font-bold underline">Daftar disini</span></button></div>
    </div>

    <div id="formRegister" class="w-full max-w-[24rem] bg-white/20 shadow-2xl rounded-2xl p-6 sm:p-8 hidden relative z-10 border border-white/50 backdrop-blur-xl mt-10 sm:mt-0 anim-hidden animate-zoom-in">
        <div class="text-center mb-5"><h3 class="text-xl font-extrabold text-gray-900 mb-1">Pendaftaran Guru</h3></div>
        <form onsubmit="prosesAuth(event, 'register')" class="space-y-3">
            <div><input type="text" id="regNama" placeholder="Nama & Gelar" class="w-full px-3.5 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required></div>
            <div><input type="email" id="regEmail" placeholder="Email Aktif" class="w-full px-3.5 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required></div>
            <div class="relative">
                <input type="password" id="regPassword" placeholder="Buat Sandi" class="w-full px-3.5 pr-10 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required>
                <button type="button" onclick="togglePassword('regPassword', 'eyeReg')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-colors focus:outline-none">
                    <i id="eyeReg" class="bi bi-eye-slash text-sm"></i>
                </button>
            </div>
            <div><input type="text" id="regMapel" placeholder="Mata Pelajaran" class="w-full px-3.5 py-2.5 bg-white/70 rounded-lg border border-white focus:ring-2 focus:ring-primary/30 focus:bg-white outline-none text-sm font-semibold transition-all duration-300 text-gray-900" required></div>
            <button type="submit" id="btnRegister" class="w-full bg-primary hover:bg-primaryHover text-white hover:shadow-lg font-bold py-3 rounded-lg shadow-md mt-2 transition-all duration-300 text-sm transform hover:-translate-y-0.5">DAFTAR</button>
        </form>
        <div class="text-center mt-5"><button onclick="toggleAuthForm('login')" class="text-xs text-gray-600 font-semibold hover:text-primary transition-colors duration-300">Sudah punya akun? <span class="font-bold underline">Masuk di sini</span></button></div>
    </div>
</div>