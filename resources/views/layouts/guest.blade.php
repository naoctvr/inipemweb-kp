<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - KP-Infor</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- Scripts & Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .floating-animation {
            animation: floating 6s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#d4e3ff] to-[#f8f9fb] min-h-screen flex items-center justify-center p-4 selection:bg-[#1e3a8a] selection:text-[#90a8ff] antialiased">
    <!-- Subtle Background Element -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20 z-0">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#00236f] rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-24 -right-24 w-[500px] h-[500px] bg-[#64a8fe] rounded-full blur-[120px]"></div>
    </div>

    <main class="relative z-10 w-full max-w-[1000px] flex flex-col md:flex-row gap-8 items-center">
        <!-- Illustration Side (Desktop) -->
        <div class="hidden md:flex flex-col flex-1 text-[#00236f] items-center justify-center p-10 glass-effect rounded-[32px] border border-white/40 shadow-2xl relative overflow-hidden self-stretch floating-animation max-w-[480px]">
            <!-- Decorative background gradient glow inside the card -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-[#64a8fe]/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-[#00236f]/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Illustration & Badges Container -->
            <div class="w-full relative flex justify-center mb-8">
                <!-- Floating Glass-card behind illustration for depth -->
                <div class="absolute inset-0 bg-[#d4e3ff]/30 rounded-[28px] transform rotate-3 scale-95 pointer-events-none"></div>
                
                <!-- Main Illustration Frame -->
                <div class="w-full max-w-[280px] aspect-square relative z-10 rounded-[28px] overflow-hidden border-4 border-white/80 shadow-[0_25px_60px_rgba(0,35,111,0.18)] group">
                    <img alt="Students collaborating" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHwHHE49kJLN0q5D6Z9y6ukJ3ArzobVHe51KLe0S1LEr4uWrynYm0CATX1WjISf0dnYY2gCgV9VqRdvCNhnVIooRr7mHcrAwthEZUbSFchVQ0g78aFsD1oyxnr78MfaiQGarOhedGUS6oD5uGrj1wwv6V4c6-kT8QQaM04ufvbPfTVlKXSK29i9CzqlhrNFB9WWN0sfm8zCipML0y8wC773CQWPQ2Kb3KHt1Rl0dG_krbiuxbA3t646JVpmnzZaiM6oPDSUJkGfjcg"/>
                </div>

                <!-- Re-designed Branding Badge (Floating Glassmorphism) -->
                <div class="absolute -bottom-4 -right-4 z-20 bg-white/90 backdrop-blur-md px-4 py-3 rounded-2xl shadow-[0_15px_35px_rgba(0,35,111,0.12)] border border-white flex items-center gap-3 hover:scale-105 transition-transform duration-300">
                    <div class="w-10 h-10 bg-[#00236f] text-white rounded-xl flex items-center justify-center shadow-lg shadow-[#00236f]/30">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </div>
                    <div class="text-left">
                        <p class="font-headline font-bold text-[14px] text-[#00236f] leading-none mb-1">KP-Infor</p>
                        <p class="text-[10px] text-[#444651] font-bold bg-[#d4e3ff]/30 px-2 py-0.5 rounded-full inline-block">V.1.0.4 Verified</p>
                    </div>
                </div>
            </div>

            <!-- Content Wording -->
            <div class="text-center relative z-10 px-2">
                <h2 class="font-headline font-bold text-[#00236f] text-2xl mb-4 leading-tight tracking-tight">
                    Pintu Gerbang Kerja Praktik Informatika
                </h2>
                <p class="text-[#444651] text-sm max-w-[320px] leading-relaxed mx-auto opacity-90 font-medium">
                    Satu langkah menuju proses Kerja Praktik yang lebih terstruktur, transparan, dan mudah dipantau.
                </p>
            </div>
        </div>

        <!-- Login Card Section -->
        <div class="w-full max-w-[450px] mx-auto">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
