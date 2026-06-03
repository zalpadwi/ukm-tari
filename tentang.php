<?php
$pageTitle = 'Tentang Kami — UKM Tari';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section style="background: var(--green-primary);" class="py-16 text-center text-white">
    <div class="max-w-3xl mx-auto px-4">
        <h1 class="font-display font-bold text-4xl md:text-5xl mb-4">Tentang <span class="text-yellow-200">UKM Tari</span></h1>
        <p class="text-white/75 text-lg">Mengenal lebih dekat keluarga besar UKM Tari Himpunan Mahasiswa Sistem Informasi</p>
    </div>
</section>

<!-- About Content -->
<section style="background: var(--cream);" class="py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="font-display font-bold text-3xl mb-5" style="color: var(--green-primary);">Visi Kami</h2>
                <p class="leading-relaxed text-gray-600">
                    Menjadi wadah pengembangan bakat seni tari yang unggul, berkarakter Islami, dan aktif dalam pelestarian budaya tari tradisional Indonesia di lingkungan kampus dan masyarakat.
                </p>
            </div>
            <div style="background: var(--green-light);" class="rounded-2xl p-8 border-l-4" style="border-color: var(--green-primary); background: var(--green-light);">
                <h2 class="font-display font-bold text-3xl mb-5" style="color: var(--green-primary);">Misi Kami</h2>
                <ul class="space-y-3 text-gray-600 text-sm">
                    <li class="flex gap-2"><span style="color: var(--green-primary);">✓</span> Menyelenggarakan latihan tari rutin dan terstruktur</li>
                    <li class="flex gap-2"><span style="color: var(--green-primary);">✓</span> Mengikuti kompetisi dan festival seni di berbagai tingkatan</li>
                    <li class="flex gap-2"><span style="color: var(--green-primary);">✓</span> Melestarikan tarian tradisional Nusantara</li>
                    <li class="flex gap-2"><span style="color: var(--green-primary);">✓</span> Menumbuhkan jiwa seni dan kepercayaan diri mahasiswa</li>
                    <li class="flex gap-2"><span style="color: var(--green-primary);">✓</span> Membangun solidaritas dan ukhuwah antar anggota</li>
                </ul>
            </div>
        </div>

        <!-- Kegiatan -->
        <div class="mb-20">
            <h2 class="font-display font-bold text-3xl text-center mb-10" style="color: var(--green-primary);">Kegiatan Kami</h2>
            <div class="grid sm:grid-cols-2 gap-6">
                <?php
                $kegiatan = [
                    ['Latihan Mingguan', 'Setiap Sabtu pukul 08.00–11.00 WIB di Aula Serbaguna kampus.', '📅'],
                    ['Pentas Seni', 'Tampil pada acara Dies Natalis, wisuda, dan event kampus lainnya.', '🎪'],
                    ['Lomba Tari', 'Aktif mengikuti kompetisi tari tingkat kota hingga nasional.', '🏅'],
                    ['Workshop & Pelatihan', 'Mendatangkan pelatih tari profesional untuk meningkatkan kemampuan anggota.', '🎓'],
                ];
                foreach ($kegiatan as [$title, $desc, $icon]): ?>
                <div class="bg-white rounded-2xl p-6 shadow-sm card-hover border border-green-50">
                    <span class="text-2xl"><?= $icon ?></span>
                    <h3 class="font-semibold mt-3 mb-2" style="color: var(--text-primary);"><?= $title ?></h3>
                    <p class="text-sm text-gray-500 leading-relaxed"><?= $desc ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <p class="text-gray-500 mb-6">Tertarik bergabung? Isi formulir pendaftaran sekarang!</p>
            <a href="/pages/pendaftaran.php" class="btn-primary inline-block px-10 py-4 rounded-full font-semibold shadow-lg">
                Daftar Sekarang →
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
