<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="bg-surface-container-lowest rounded-[24px] p-8 md:p-10 shadow-[0_20px_50px_rgba(0,35,111,0.08)] border border-outline-variant/20 transition-all hover:shadow-[0_25px_60px_rgba(0,35,111,0.12)]">
        <!-- Header Component -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-6">
                <div class="bg-primary px-4 py-2 rounded-lg">
                    <span class="font-headline text-lg font-bold text-on-primary">KP-Infor</span>
                </div>
            </div>
            <h1 class="font-headline text-2xl font-bold text-primary mb-2">Masuk ke KP-Infor</h1>
            <p class="font-body text-sm text-on-surface-variant leading-relaxed">Kelola pengajuan, bimbingan, dokumen, dan progres Kerja Praktik Informatika dalam satu sistem.</p>
        </div>

        <!-- Login Form -->
        <form class="space-y-5" id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-on-surface-variant mb-2" for="email">Alamat Email</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">mail</span>
                    <input class="w-full pl-10 pr-4 py-3 bg-white border border-outline-variant rounded-lg text-sm font-body focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-outline-variant" id="email" name="email" value="{{ old('email') }}" placeholder="nama@mahasiswa.ac.id" required autofocus autocomplete="username" type="email"/>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-on-surface-variant mb-2" for="password">Kata Sandi</label>
                <div class="relative group">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">lock</span>
                    <input class="w-full pl-10 pr-12 py-3 bg-white border border-outline-variant rounded-lg text-sm font-body focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-outline-variant" id="password" name="password" placeholder="••••••••" required autocomplete="current-password" type="password"/>
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" type="button" id="togglePasswordBtn">
                        <span class="material-symbols-outlined text-[20px]" id="visibilityIcon">visibility</span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between py-1">
                <label class="flex items-center cursor-pointer group">
                    <input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary/30 transition-all cursor-pointer" type="checkbox" name="remember" id="remember_me"/>
                    <span class="ml-2 text-xs font-semibold text-on-surface-variant group-hover:text-primary transition-colors">Ingat Saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-primary hover:underline decoration-2 underline-offset-4" href="{{ route('password.request') }}">Lupa Password?</a>
                @endif
            </div>

            <button class="w-full bg-primary text-on-primary text-sm font-bold py-4 rounded-lg shadow-lg shadow-primary/20 hover:bg-primary/90 active:scale-[0.98] transition-all flex items-center justify-center gap-2 group" type="submit">
                Masuk Sekarang
                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </button>
        </form>

        <!-- Additional Info -->
        <div class="mt-8 pt-8 border-t border-outline-variant/20">
            <p class="text-center text-sm font-body text-on-surface-variant">
                Belum punya akun? 
                <button class="text-primary font-bold hover:underline cursor-pointer focus:outline-none" id="contactCoordinatorLink">Hubungi Koordinator</button>
            </p>
        </div>
    </div>

    <!-- Coordinator Contact Modal -->
    <div id="coordinatorModal" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
        <!-- Backdrop with blur -->
        <div class="fixed inset-0 bg-[#00164e]/40 backdrop-blur-sm transition-opacity duration-300" id="modalBackdrop"></div>
        
        <!-- Modal Content Container -->
        <div class="relative bg-white rounded-3xl w-full max-w-[480px] p-6 md:p-8 shadow-2xl border border-outline-variant/30 transform scale-95 opacity-0 transition-all duration-300 ease-out z-10" id="modalBox">
            <!-- Close Button -->
            <button id="closeModalBtn" class="absolute right-4 top-4 text-outline hover:text-primary hover:bg-surface-container rounded-full p-2 transition-all flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>

            <!-- Header -->
            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-inner">
                    <span class="material-symbols-outlined text-[32px]">support_agent</span>
                </div>
                <h3 class="font-headline text-xl font-bold text-primary">Hubungi Koordinator</h3>
                <p class="font-body text-xs text-on-surface-variant mt-2 leading-relaxed">Silakan hubungi Koordinator Kerja Praktik (KP) untuk pendaftaran akun atau kendala akses sistem.</p>
            </div>

            <!-- Contact List -->
            <div class="space-y-4">
                <!-- WhatsApp Card -->
                <a href="https://wa.me/628111222333?text=Halo%20Koordinator%20KP%2C%20saya%20ingin%20meminta%20akses%20akun%20mahasiswa%20baru%20di%20KP-Infor.%20Berikut%20data%20saya%3A%0A-%20Nama%3A%20%0A-%20NIM%3A%20%0A-%20Program%20Studi%3A%20" 
                   target="_blank" 
                   class="flex items-center gap-4 p-4 rounded-2xl border border-emerald-100 bg-emerald-50/30 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-200 group">
                    <div class="w-11 h-11 bg-emerald-500 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[22px]">chat</span>
                    </div>
                    <div class="text-left flex-1 min-w-0">
                        <p class="font-headline text-[11px] font-bold text-emerald-700 tracking-wide uppercase">WhatsApp Chat</p>
                        <p class="font-body text-[14px] text-emerald-950 font-bold mt-0.5">+62 811 1222 333</p>
                        <p class="font-body text-[11px] text-emerald-600/80 mt-0.5">Respons cepat jam kerja</p>
                    </div>
                    <span class="material-symbols-outlined text-emerald-400 group-hover:translate-x-1 transition-transform text-[20px] ml-auto">arrow_forward</span>
                </a>

                <!-- Email Card -->
                <a href="mailto:admin@kp.com?subject=Permohonan%20Akun%20KP-Infor&body=Halo%20Koordinator%20KP%2C%0A%0ASaya%20ingin%20mengajukan%20pembuatan%20akun%20baru%20di%20KP-Infor.%0A%0ADetail%20mahasiswa%3A%0ANama%3A%20%0ANIM%3A%20%0AProgram%20Studi%3A%20%0AAngkatan%3A%20%0ANo.%20HP%3A%20%0A%0ATerima%20kasih." 
                   class="flex items-center gap-4 p-4 rounded-2xl border border-blue-100 bg-blue-50/30 hover:bg-blue-50 hover:border-blue-200 transition-all duration-200 group">
                    <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-blue-600/20 group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[22px]">mail</span>
                    </div>
                    <div class="text-left flex-1 min-w-0">
                        <p class="font-headline text-[11px] font-bold text-blue-700 tracking-wide uppercase">Email Resmi</p>
                        <p class="font-body text-[14px] text-blue-950 font-bold mt-0.5">admin@kp.com</p>
                        <p class="font-body text-[11px] text-blue-600/80 mt-0.5">Gunakan email institusi</p>
                    </div>
                    <span class="material-symbols-outlined text-blue-400 group-hover:translate-x-1 transition-transform text-[20px] ml-auto">arrow_forward</span>
                </a>

                <!-- Office / Ruang Card -->
                <div class="flex items-start gap-4 p-4 rounded-2xl border border-outline-variant/20 bg-surface-container-low/40">
                    <div class="w-11 h-11 bg-outline-variant/40 text-on-surface-variant rounded-xl flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">location_on</span>
                    </div>
                    <div class="text-left flex-1 min-w-0">
                        <p class="font-headline text-[11px] font-bold text-on-surface-variant tracking-wide uppercase">Layanan Luring</p>
                        <p class="font-body text-[13px] text-on-surface font-bold mt-0.5">Ruang Admin Jurusan</p>
                        <p class="font-body text-[12px] text-on-surface-variant leading-relaxed">Gedung Kuliah Utama, Lantai 2</p>
                        <div class="mt-2 flex items-center gap-1.5 text-[10px] text-primary font-bold bg-primary-fixed/20 px-2.5 py-1 rounded-full inline-flex">
                            <span class="material-symbols-outlined text-[12px]">schedule</span>
                            <span>Senin - Jumat | 08.00 - 16.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('loginForm');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', (e) => {
                const btnText = submitBtn.querySelector('span:not(.material-symbols-outlined)');
                const btnIcon = submitBtn.querySelector('.material-symbols-outlined');
                
                // Visual feedback for clicking
                submitBtn.classList.add('opacity-80');
                if (btnText) btnText.textContent = 'Memproses... ';
                if (btnIcon) {
                    btnIcon.textContent = 'sync';
                    btnIcon.classList.add('animate-spin');
                }
            });

            // Toggle visibility logic
            const togglePass = document.getElementById('togglePasswordBtn');
            const passInput = document.getElementById('password');
            let isVisible = false;

            if (togglePass && passInput) {
                togglePass.addEventListener('click', () => {
                    isVisible = !isVisible;
                    passInput.type = isVisible ? 'text' : 'password';
                    document.getElementById('visibilityIcon').textContent = isVisible ? 'visibility_off' : 'visibility';
                });
            }

            // Modal toggle logic
            const contactLink = document.getElementById('contactCoordinatorLink');
            const modal = document.getElementById('coordinatorModal');
            const modalBox = document.getElementById('modalBox');
            const modalBackdrop = document.getElementById('modalBackdrop');
            const closeModalBtn = document.getElementById('closeModalBtn');

            function openModal() {
                modal.classList.remove('hidden');
                // Force a reflow for transition
                modalBox.offsetHeight; 
                setTimeout(() => {
                    modalBox.classList.remove('scale-95', 'opacity-0');
                    modalBox.classList.add('scale-100', 'opacity-100');
                }, 20);
            }

            function closeModal() {
                modalBox.classList.remove('scale-100', 'opacity-100');
                modalBox.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }

            if (contactLink && modal && modalBox && closeModalBtn && modalBackdrop) {
                contactLink.addEventListener('click', openModal);
                closeModalBtn.addEventListener('click', closeModal);
                modalBackdrop.addEventListener('click', closeModal);
            }
        });
    </script>
</x-guest-layout>
