<?php if (!isset($layoutStarted)): ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $title ?? 'SMK Muhammadiyah 1 Klaten Utara' ?></title>

        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    </head>

    <body class="flex flex-col min-h-screen bg-gray-50 text-black">
    <?php
    $layoutStarted = true;
endif;
?>

<?php
$navItems = [
    [
        'label' => 'BERANDA',
        'href'  => base_url(),
        'segment' => '',
    ],
    [
        'label' => 'PROFIL SEKOLAH',
        'href'  => base_url('profil-sekolah'),
        'segment' => 'profil-sekolah',
        'subItems' => [
            ['label' => 'Identitas Sekolah', 'href' => base_url('profil-sekolah/identitas-sekolah')],
            ['label' => 'Visi dan Misi', 'href' => base_url('profil-sekolah/visi-misi')],
            ['label' => 'Struktur organisasi', 'href' => base_url('profil-sekolah/struktur-organisasi')],
        ],
    ],
    [
        'label' => 'ISMUBA',
        'href'  => base_url('profil/Ismuba'),
        'segment' => 'Ismuba',
        'subItems' => [
            ['label' => 'Kegiatan', 'href' => base_url('Profil/kegiatan')],
        ],
    ],
    [
        'label' => 'BKK',
        'href'  => base_url('bkk'),
        'segment' => 'bkk',
    ],
    [
        'label' => 'PROGRAM KEAHLIAN',
        'href'  => base_url('program-keahlian'),
        'segment' => 'program-keahlian',
        'subItems' => [
            ['label' => 'Teknik Komputer Jaringan', 'href' => base_url('program-keahlian/teknik-komputer-jaringan')],
            ['label' => 'Teknik Permesinan', 'href' => base_url('program-keahlian/teknik-permesinan')],
            ['label' => 'Teknik Instalasi Tenaga Listrik', 'href' => base_url('program-keahlian/teknik-instalasi-tenaga-listrik')],
            ['label' => 'Teknik Konstruksi dan Perumahan', 'href' => base_url('program-keahlian/teknik-konstruksi-dan-perumahan')],
            ['label' => 'Desain Permodelan dan Informasi Bangunan', 'href' => base_url('program-keahlian/desain-permodelan-dan-informasi-bangunan')],
            ['label' => 'Rekayasa Perangkat Lunak', 'href' => base_url('program-keahlian/rekayasa-perangkat-lunak')],
        ],
    ],
    [
        'label' => 'INFORMASI & MEDIA',
        'href'  => '',
        'segment' => '',
        'subItems' => [
            ['label' => 'Berita sekolah', 'href' => base_url('informasi/berita')],
            ['label' => 'Galeri Sekolah', 'href' => base_url('informasi/galeri-sekolah')],
        ],
    ],
    [
        'label' => 'KESISWAAN',
        'href'  => base_url('kesiswaan'),
        'segment' => 'kesiswaan',
    ],
    [
        'label'    => 'PPDB 25/26',
        'href'     => 'https://ppdbmusaka.com/',
        'external' => true,
    ],
];
?>

<?php
$ppdbItem = null;

// Ambil PPDB dari navItems
foreach ($navItems as $key => $item) {
    if (stripos($item['label'], 'ppdb') !== false) {
        $ppdbItem = $item;
        unset($navItems[$key]);
        break;
    }
}
?>

<header id="mainHeader" class="fixed top-0 w-full z-30 shadow-md overflow-visible">

    <div class="bg-[#166534] text-white relative z-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-nowrap items-center justify-between py-2 gap-4 overflow-x-auto no-scrollbar">

                <div class="flex items-center justify-start gap-4 md:gap-6 text-xs text-white/80 flex-nowrap whitespace-nowrap">

                    <a href="https://www.google.com/maps/place/SMK+Muhammadiyah+1+Klaten+Utara"
                        target="_blank"
                        class="flex items-center gap-1 hover:text-white transition">
                        <i data-lucide="map-pin" class="w-4 h-4 flex-shrink-0"></i>
                        <span class="hidden sm:block">Jl. Ki Ageng Pengging No.40, Klaten</span>
                    </a>

                    <a href="mailto:info@smkmuh1kltu.sch.id"
                        class="flex items-center gap-1 hover:text-white transition">
                        <i data-lucide="mail" class="w-4 h-4 flex-shrink-0"></i>
                        <span class="hidden sm:block">info@smkmuh1kltu.sch.id</span>
                    </a>

                    <a href="tel:+62272321935"
                        class="flex items-center gap-1 hover:text-white transition">
                        <i data-lucide="phone" class="w-4 h-4 flex-shrink-0"></i>
                        <span class="hidden sm:block">+62 272 321935</span>
                    </a>

                    <div class="hidden md:flex items-center gap-1">
                        <i data-lucide="clock" class="w-4 h-4 flex-shrink-0"></i>
                        <span id="clock">16.10.26</span>
                    </div>

                </div>

                <div class="relative w-44 lg:w-56 flex-shrink-0">

                    <input id="searchInput"
                        type="text"
                        placeholder="Cari..."
                        class="w-full bg-white/10 text-xs text-white placeholder-white/50 px-4 pr-10 py-2 rounded-full focus:outline-none focus:ring-2 focus:ring-white/30 transition">

                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-white/70"></i>
                    </div>

                    <div id="searchResult"
                        class="absolute left-0 top-full mt-2 w-full bg-white text-black rounded-xl shadow-lg hidden max-h-64 overflow-y-auto z-50">
                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="bg-[#14532D] text-white relative z-20 overflow-visible">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 overflow-visible">
            <div class="flex flex-nowrap items-center justify-between h-20 gap-4 overflow-visible">

                <a href="/" class="flex-shrink-0">
                    <div class="flex items-center gap-2">
                        <img src="<?= base_url('assets/img/icon.png') ?>" class="h-12 w-auto object-contain">
                        <div>
                            <p class="text-[16px] xl:text-[18px] font-bold leading-tight whitespace-nowrap">
                                SMK Muhammadiyah
                            </p>
                            <p class="text-[12px] text-white/70 leading-tight">
                                Klaten Utara
                            </p>
                        </div>
                    </div>
                </a>

                <nav class="hidden lg:flex flex-1 items-center justify-center gap-x-1.5 xl:gap-x-3 whitespace-nowrap overflow-visible">

                    <?php foreach ($navItems as $item): ?>

                        <?php if (!empty($item['subItems'])): ?>

                            <div
                                x-data="{ open:false, timeout:null }"
                                @mouseenter="
                                    clearTimeout(timeout);
                                    open=true;
                                "
                                @mouseleave="
                                    timeout=setTimeout(()=>open=false,200)
                                "
                                class="relative overflow-visible">

                                <a href="<?= $item['href'] ?>"
                                    class="px-1.5 xl:px-2 py-1 text-[11px] xl:text-[13px] font-semibold text-white hover:bg-white/10 rounded-md flex items-center gap-0.5 transition">
                                    <?= $item['label'] ?>
                                    <i data-lucide="chevron-down" class="w-3 h-3 flex-shrink-0"></i>
                                </a>

                                <div
                                    x-show="open"
                                    x-cloak
                                    x-transition
                                    class="absolute top-full left-0 mt-1 w-64 bg-white text-black rounded-lg shadow-xl overflow-hidden z-[100] border border-gray-100">

                                    <?php foreach ($item['subItems'] as $sub): ?>
                                        <a href="<?= $sub['href'] ?>"
                                            class="block px-4 py-2.5 text-xs font-medium text-gray-700 hover:bg-green-50 hover:text-[#14532D] transition-colors whitespace-normal leading-tight border-b border-gray-50 last:border-b-0">
                                            <?= $sub['label'] ?>
                                        </a>
                                    <?php endforeach; ?>

                                </div>
                            </div>

                        <?php else: ?>

                            <a href="<?= $item['href'] ?>"
                                class="px-2 py-2 text-[11px] xl:text-[13px] font-semibold text-white hover:bg-white/10 rounded-md flex items-center">
                                <?= $item['label'] ?>
                            </a>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </nav>

                <div class="flex items-center gap-3 flex-shrink-0">

                    <?php if ($ppdbItem): ?>
                        <a href="<?= $ppdbItem['href'] ?>"
                            <?= !empty($ppdbItem['external']) ? 'target="_blank"' : '' ?>
                            class="block bg-yellow-400 text-[#0E254F] text-xs xl:text-sm font-bold px-3 xl:px-4 py-2 rounded-lg hover:bg-yellow-300 transition shadow-md hover:shadow-lg whitespace-nowrap">
                            <?= $ppdbItem['label'] ?>
                        </a>
                    <?php endif; ?>

                    <button id="mobileMenuBtn"
                        class="lg:hidden p-2 hover:bg-white/10 rounded-md transition flex-shrink-0">
                        <i data-lucide="menu"></i>
                    </button>

                </div>

            </div>
        </div>
    </div>

    <div id="mobileMenu"
        class="hidden lg:hidden bg-[#14532D] text-white p-4 space-y-2 relative z-30">

        <?php foreach ($navItems as $i => $item): ?>

            <?php if (!empty($item['subItems'])): ?>

                <button onclick="toggleSubmenu('submenu<?= $i ?>')"
                    class="w-full text-left px-3 py-2 flex justify-between items-center hover:bg-white/10 rounded-md">
                    <span><?= $item['label'] ?></span>
                    <span>▾</span>
                </button>

                <div id="submenu<?= $i ?>" class="hidden pl-4">

                    <?php foreach ($item['subItems'] as $sub): ?>
                        <a href="<?= $sub['href'] ?>"
                            class="block px-3 py-2 text-sm text-white/80">
                            <?= $sub['label'] ?>
                        </a>
                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <a href="<?= $item['href'] ?>"
                    class="block px-3 py-2 hover:bg-white/10 rounded-md">
                    <?= $item['label'] ?>
                </a>

            <?php endif; ?>

        <?php endforeach; ?>

    </div>
</header>

<script>
    const ARTICLES = <?= isset($articlesJson) ? $articlesJson : '[]' ?>;
    const baseUrl = "<?= base_url() ?>";

    document.addEventListener("DOMContentLoaded", () => {

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // CLOCK / JAM REALTIME
        setInterval(() => {
            const el = document.getElementById("clock");
            if (el) el.innerHTML = new Date().toLocaleTimeString("id-ID");
        }, 1000);

        // FITUR LIVE SEARCH
        const input = document.getElementById("searchInput");
        const resultBox = document.getElementById("searchResult");

        input?.addEventListener("input", function () {
            const q = this.value.toLowerCase().trim();

            if (!q) {
                resultBox.classList.add("hidden");
                return;
            }

            const filtered = ARTICLES.filter(a =>
                a.title.toLowerCase().includes(q)
            ).slice(0, 6);

            resultBox.innerHTML = filtered.length
                ? filtered.map(a =>
                    `<a href="${baseUrl}index.php/berita/${a.id}"
                        class="block px-4 py-2 hover:bg-gray-100">${a.title}</a>`
                ).join("")
                : `<div class="p-3 text-gray-400">Tidak ditemukan</div>`;

            resultBox.classList.remove("hidden");
        });

        document.addEventListener("click", e => {
            if (input && resultBox && !input.contains(e.target) && !resultBox.contains(e.target)) {
                resultBox.classList.add("hidden");
            }
        });

    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const btn = document.getElementById("mobileMenuBtn");
        const menu = document.getElementById("mobileMenu");

        btn?.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });

    });

    function toggleSubmenu(id) {
        document.getElementById(id).classList.toggle("hidden");
    }
</script>

<main id="mainContent" class="flex-grow">
    <style>
        body {
            margin: 0;
            padding-top: 135px;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>