<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festix - Experience the Beat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a; /* Dark Blue/Black */
            background-image: radial-gradient(circle at top right, #3b0764, transparent),
                              radial-gradient(circle at bottom left, #1e1b4b, transparent);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glow-hover:hover {
            box-shadow: 0 0 20px rgba(192, 38, 211, 0.6);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="flex items-center justify-center p-6">

    <div class="max-w-md w-full glass-card rounded-3xl p-8 text-center shadow-2xl">
        <span class="bg-fuchsia-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest">
            Live Concert 2026
        </span>

        <h1 class="mt-6 text-4xl font-black text-white leading-tight uppercase italic">
            Neon <span class="text-fuchsia-500 text-5xl block">Rhythm</span> Night
        </h1>

        <p class="mt-4 text-slate-400 text-sm leading-relaxed">
            Rasakan sensasi malam penuh cahaya dan dentuman musik dari artis favoritmu. Jangan sampai kehabisan slot!
        </p>

        <div class="my-8 border-t border-white/10"></div>

        <div class="space-y-4">
            <p class="text-white font-semibold italic text-lg">Tiket Terbatas!</p>
            
            <a href="{{ url('/create') }}" class="block">
                <button class="w-full py-4 bg-gradient-to-r from-fuchsia-600 to-purple-600 text-white font-black rounded-xl uppercase tracking-wider glow-hover transition-all duration-300 active:scale-95">
                    Beli Tiket Sekarang
                </button>
            </a>
            
            <p class="text-slate-500 text-[10px] uppercase tracking-tighter">
                *Syarat dan ketentuan berlaku
            </p>
        </div>
    </div>

</body>
</html>