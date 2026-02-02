<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Ternity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes loading-bar {
            0% { width: 0%; transform: translateX(-100%); }
            50% { width: 100%; transform: translateX(0%); }
            100% { width: 0%; transform: translateX(100%); }
        }
        .animate-loading { animation: loading-bar 2s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#0b0f1a] flex items-center justify-center min-h-screen font-sans overflow-hidden">

    <div id="splash-screen" class="hidden fixed inset-0 bg-[#0b0f1a] z-[100] flex-col items-center justify-center">
        <div class="relative">
            <div class="absolute inset-0 bg-blue-600 rounded-full blur-3xl opacity-20 animate-pulse"></div>
            <img src="{{ asset('logo.jpeg') }}" class="w-32 h-32 rounded-full border-4 border-[#c5a059] shadow-2xl relative z-10 animate-bounce">
        </div>
        <div class="mt-8 text-center">
            <h1 class="text-3xl font-black text-white tracking-tighter italic">
                TERNITY <span class="text-[#c5a059]">PREMIUM</span>
            </h1>
            <p class="text-slate-500 text-xs mt-2 tracking-[0.3em] uppercase opacity-70">Securing your session...</p>
        </div>
        <div class="w-48 h-1 bg-slate-800 rounded-full mt-6 overflow-hidden">
            <div class="h-full bg-[#c5a059] animate-loading"></div>
        </div>
    </div>

    <form id="login-form" action="/login" method="POST" class="bg-[#0f172a] p-10 rounded-2xl border border-slate-800 w-full max-w-sm shadow-2xl relative z-10">
        @csrf
        <div class="text-center mb-8">
            <img src="{{ asset('logo.jpeg') }}" class="w-20 h-20 rounded-full mx-auto mb-4 border-2 border-[#c5a059]">
            <h1 class="text-3xl font-black text-white italic tracking-tighter">TERNITY</h1>
            <p class="text-slate-500 text-xs mt-1 uppercase tracking-widest">Admin Control Panel</p>
        </div>

        <div class="mb-5">
            <label class="text-slate-400 text-xs font-bold uppercase mb-2 block">Email Address</label>
            <input type="email" name="email" required class="w-full bg-[#0b0f1a] border border-slate-800 rounded-lg p-3 text-white focus:border-blue-600 outline-none transition">
        </div>

        <div class="mb-8">
            <label class="text-slate-400 text-xs font-bold uppercase mb-2 block">Password</label>
            <input type="password" name="password" required class="w-full bg-[#0b0f1a] border border-slate-800 rounded-lg p-3 text-white focus:border-blue-600 outline-none transition">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl transition shadow-lg active:scale-95">
            LOGIN SYSTEM
        </button>
    </form>

   <script>
    document.getElementById('login-form').addEventListener('submit', function(e) {
        // 1. Tahan dulu pengiriman form-nya (Prevent Default)
        e.preventDefault();
        const form = this;

        // 2. Tampilkan Splash Screen
        const splash = document.getElementById('splash-screen');
        splash.classList.remove('hidden');
        splash.classList.add('flex');

        // 3. Kasih delay 2.5 detik biar animasi loading bar-nya tamat dulu
        setTimeout(function() {
            form.submit(); // Baru kirim form-nya ke Laravel
        }, 2500); // 2500ms = 2.5 detik
    });
</script>
</body>
</html>
