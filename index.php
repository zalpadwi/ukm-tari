<?php
$pageTitle = 'Beranda — UKM Tari';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, var(--green-primary) 0%, var(--green-secondary) 60%, #388E3C 100%);" class="relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg viewBox="0 0 600 400" class="w-full h-full" preserveAspectRatio="xMidYMid slice">
            <circle cx="500" cy="80" r="200" fill="white"/>
            <circle cx="60" cy="350" r="150" fill="white"/>
        </svg>
    </div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-36 text-center">
        <span class="inline-block bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-6 tracking-widest uppercase">Himpunan Mahasiswa UNUGIRI</span>
        <h1 class="font-display font-black text-white text-5xl md:text-7xl leading-tight mb-6">
            UKM <span class="text-yellow-200">Tari</span>
        </h1>
        <p class="text-white/80 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
            Wadah kreativitas dan pelestarian seni budaya tari tradisional bagi mahasiswa. Bergabunglah dan ekspresikan dirimu!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/pages/pendaftaran.php" class="bg-white font-semibold px-8 py-3.5 rounded-full shadow-lg hover:shadow-xl transition hover:-translate-y-1" style="color: var(--green-primary);">
                Daftar Sekarang
            </a>
            <a href="/pages/tentang.php" class="border-2 border-white text-white font-semibold px-8 py-3.5 rounded-full hover:bg-white/10 transition">
                Pelajari Lebih →
            </a>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section style="background: var(--green-secondary);" class="py-6">
    <div class="max-w-4xl mx-auto px-4 grid grid-cols-3 gap-4 text-center text-white">
        <div>
            <p class="font-display font-bold text-2xl md:text-3xl">50+</p>
            <p class="text-white/75 text-xs md:text-sm mt-1">Anggota Aktif</p>
        </div>
        <div>
            <p class="font-display font-bold text-2xl md:text-3xl">12+</p>
            <p class="text-white/75 text-xs md:text-sm mt-1">Pentas & Lomba</p>
        </div>
        <div>
            <p class="font-display font-bold text-2xl md:text-3xl">8+</p>
            <p class="text-white/75 text-xs md:text-sm mt-1">Jenis Tarian</p>
        </div>
    </div>
</section>

<!-- Features Section -->
<section style="background: var(--cream);" class="py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <h2 class="font-display font-bold text-3xl md:text-4xl" style="color: var(--green-primary);">Mengapa Bergabung?</h2>
            <p class="mt-3 text-gray-500 max-w-xl mx-auto">Temukan pengalaman tak terlupakan bersama kami</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $cards = [
                ['🎭', 'Latihan Rutin', 'Latihan bersama setiap minggu dengan pelatih berpengalaman di bidang tari tradisional.'],
                ['🏆', 'Kompetisi & Pentas', 'Ikuti berbagai perlombaan dan pentas seni bergengsi di tingkat regional maupun nasional.'],
                ['🤝', 'Komunitas Solid', 'Bangun persahabatan dan jaringan bersama mahasiswa yang memiliki passion yang sama.'],
                ['📚', 'Pelestarian Budaya', 'Berkontribusi aktif dalam melestarikan seni tari tradisional Indonesia yang kaya warisan.'],
                ['🎓', 'Pengembangan Diri', 'Tingkatkan kepercayaan diri, disiplin, dan kerja sama tim melalui seni tari.'],
                ['🌿', 'Nilai Islami', 'Mengedepankan nilai-nilai keislaman dan kebersamaan dalam setiap kegiatan UKM.'],
            ];
            foreach ($cards as [$icon, $title, $desc]): ?>
            <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-green-50">
                <div class="text-3xl mb-4"><?= $icon ?></div>
                <h3 class="font-semibold text-lg mb-2" style="color: var(--text-primary);"><?= $title ?></h3>
                <p class="text-sm leading-relaxed" style="color: var(--text-secondary);"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: var(--green-light);" class="py-16">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <h2 class="font-display font-bold text-3xl mb-4" style="color: var(--green-primary);">Siap Bergabung?</h2>
        <p class="text-gray-500 mb-8">Pendaftaran anggota baru UKM Tari kini dibuka. Isi formulir pendaftaran sekarang!</p>
        <a href="/pages/pendaftaran.php" class="btn-primary inline-block px-10 py-4 rounded-full font-semibold text-base shadow-lg">
            Daftar Anggota Baru →
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
