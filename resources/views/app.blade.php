<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nate's Gallery</title>
    @vite('resources/css/app.css')

    <style>
        .bg-image-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: -10; 
            background-size: cover;
            background-position: center;
            filter: blur(8px) brightness(0.6); 
            transform: scale(1.05); 
        }

        /* Transisi untuk page load */
        .content-container {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }
        .content-container.loaded {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom scrollbar*/
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #38bdf8; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #0ea5e9; }
    </style>
</head>
<body class="bg-slate-900 text-gray-300 font-sans antialiased">

    {{-- "Slot" untuk background dinamis --}}
    @yield('background')

    @include('nav')

    <main id="main-content" class="content-container container mx-auto px-4 py-8 pt-24">
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('main-content').classList.add('loaded');
        });
    </script>
</body>
</html>

