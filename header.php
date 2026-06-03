<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'UKM Tari — Himpunan Mahasiswa' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-primary: #1B5E20;
            --green-secondary: #2E7D32;
            --green-light: #E8F5E9;
            --cream: #FFF8E1;
            --text-primary: #1A1A1A;
            --text-secondary: #4A4A4A;
        }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--cream); }
        .font-display { font-family: 'Playfair Display', serif; }
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: #FFF8E1;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
        .btn-primary {
            background: var(--green-primary);
            color: white;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover { background: var(--green-secondary); transform: translateY(-1px); }
        .card-hover { transition: box-shadow 0.3s, transform 0.3s; }
        .card-hover:hover { box-shadow: 0 8px 30px rgba(27,94,32,0.15); transform: translateY(-4px); }
    </style>
</head>
<body class="min-h-screen">

<!-- Navbar -->
<nav style="background: var(--green-primary);" class="sticky top-0 z-50 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="/index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                    </svg>
                </div>
                <span class="font-display font-bold text-white text-lg leading-tight">UKM <span class="text-yellow-200">Tari</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="/index.php" class="nav-link text-white/90 hover:text-white text-sm font-medium py-2">Beranda</a>
                <a href="/pages/tentang.php" class="nav-link text-white/90 hover:text-white text-sm font-medium py-2">Tentang</a>
                <a href="/pages/pendaftaran.php" class="btn-primary px-5 py-2 rounded-full text-sm font-semibold shadow">Daftar Sekarang</a>
            </div>

            <!-- Mobile hamburger -->
            <button id="menuBtn" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path id="menuIcon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4">
            <a href="/index.php" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Beranda</a>
            <a href="/pages/tentang.php" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Tentang</a>
            <a href="/pages/pendaftaran.php" class="block text-white font-semibold py-2 text-sm">Daftar Sekarang →</a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('menuBtn').addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script>
