@php
    $themeColor = $invitation->theme_color ?? '#B76E79';
    $fontFamily = $invitation->font_family ?? 'Playfair Display';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>The Wedding of {{ $invitation->couple_name }}</title>
    <meta name="description" content="Kami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara pernikahan kami.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&family=Sacramento&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --theme-color: {{ $themeColor }};
            --font-heading: '{{ $fontFamily }}', serif;
            --font-body: 'Poppins', sans-serif;
            --font-accent: 'Sacramento', cursive;
        }
        
        body {
            font-family: var(--font-body);
            color: #4a5568;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
        }
        
        .accent-font {
            font-family: var(--font-accent);
        }
        
        .theme-text {
            color: var(--theme-color);
        }
        
        .theme-bg {
            background-color: var(--theme-color);
        }
        
        .theme-border {
            border-color: var(--theme-color);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--theme-color);
            border-radius: 4px;
        }
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .spin-slow {
            animation: spin-slow 10s linear infinite;
        }

        .cover-open {
            transform: translateY(-100%);
            transition: transform 1s ease-in-out;
        }
    </style>
</head>
<body class="antialiased bg-stone-50">

    <!-- Cover Overlay -->
    @include('invitation.partials.cover')

    <!-- Main Content (Hidden initially, shown after opening) -->
    <main id="main-content" class="relative opacity-0 transition-opacity duration-1000">
        
        <!-- Music Player -->
        @include('invitation.partials.music')
        
        <!-- Navbar -->
        @include('invitation.partials.navbar')

        <!-- Sections -->
        @include('invitation.partials.intro')
        @include('invitation.partials.couple')
        @include('invitation.partials.events')
        @include('invitation.partials.gallery')
        @include('invitation.partials.gift')
        @include('invitation.partials.wishes')
        @include('invitation.partials.closing')

    </main>
    
    <!-- Alpine JS for interactions -->
    <script>
        function openInvitation() {
            document.getElementById('cover-overlay').classList.add('-translate-y-full');
            document.getElementById('main-content').classList.remove('opacity-0');
            
            // Play music if configured
            const audio = document.getElementById('bg-music');
            if (audio && {{ $invitation->music_autoplay ? 'true' : 'false' }}) {
                audio.play().catch(e => console.log("Audio play blocked", e));
            }
        }
    </script>
</body>
</html>
