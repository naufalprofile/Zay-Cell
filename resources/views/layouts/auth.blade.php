<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi - Zay Cell</title>
    
    <!-- Tailwind & Plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
 
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#091426",
                        "secondary": "#0058be",
                        "accent": "#2170e4"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"]
                    }
                }
            }
        }
    </script>
    


    <style>
        body {
            background: radial-gradient(circle at top right, #f8fafc, #eff6ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            color: #091426;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 88, 190, 0.1);
        }
        .input-premium {
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #091426 !important;
            transition: all 0.3s ease;
        }
        .input-premium:focus {
            background: #ffffff !important;
            border-color: #0058be !important;
            box-shadow: 0 0 0 4px rgba(0, 88, 190, 0.1) !important;
        }
        /* Efek cahaya mengambang di background */
        .blob {
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(0, 88, 190, 0.05);
            filter: blur(100px);
            border-radius: 50%;
            z-index: -1;
            animation: float 20s infinite alternate;
        }
        @keyframes float {
            0% { transform: translate(-5%, -5%); }
            100% { transform: translate(5%, 5%); }
        }
    </style>
</head>
<body>
    <div class="blob top-[-150px] left-[-150px]"></div>
    <div class="blob bottom-[-150px] right-[-150px]" style="animation-delay: -10s; background: rgba(33, 112, 228, 0.07);"></div>

    <!-- Kontainer Utama: Fokus pada penggunaan lebar layar maksimal di mobile -->
    <div class="w-full max-w-[440px] px-4 py-10 sm:py-16 mx-auto flex flex-col items-center">
        <!-- Area Logo: Ukuran cerdas menyesuaikan device -->
        <div class="text-center mb-6 sm:mb-8">
            <a href="/" class="inline-block">
                <img src="{{ asset('Icons.webp') }}" class="w-20 sm:w-28 h-auto drop-shadow-xl" alt="Logo">
            </a>
        </div>

        <!-- Kartu Utama: Glassmorphism premium dengan padding adaptif -->
        <div class="glass-card w-full rounded-[1.75rem] sm:rounded-[2.5rem] p-6 sm:p-10 relative overflow-hidden">
            @yield('content')
        </div>

        <!-- Footer Kecil -->
        <p class="text-center mt-8 text-slate-400 text-xs font-semibold tracking-widest uppercase">
            &copy; 2026 Zay Cell &bull; Keamanan Terjamin
        </p>
    </div>

    <!-- Script Global untuk Toggle Visibility PIN (Eye Icon) -->
    <script>
        function togglePin(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
                icon.classList.add('text-secondary');
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
                icon.classList.remove('text-secondary');
            }
        }
    </script>
</body>
</html>
