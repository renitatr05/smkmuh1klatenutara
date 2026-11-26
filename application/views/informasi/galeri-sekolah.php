<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - SMK Muhammadiyah 1 Klaten Utara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --navy-dark: #000000;
            --gold-accent: #FFB800;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: var(--navy-dark);
            margin: 0;
            padding: 0;
            /* Ditambah biar space atasnya lega dan nggak terlalu naik */
            padding-top: 140px; 
        }

        /* ================= TITLE ANIMATION ================= */
        .reveal-text-left {
            animation: revealRight 1.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes revealRight {
            0% { transform: translateX(-60px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        .gold-line-grow {
            width: 140px; height: 6px; background-color: var(--gold-accent); 
            transform-origin: left;
            animation: lineGrowRight 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }

        @keyframes lineGrowRight {
            0% { transform: scaleX(0); opacity: 0; }
            100% { transform: scaleX(1); opacity: 1; }
        }

        /* PERUBAHAN HANYA PADA UKURAN FONT JUDUL UTAMA (22pt / text-2xl di mobile, 28pt di desktop) & KETEBALAN FONT-BOLD */
        .site-main-title {
            font-weight: 700;
            font-size: 1.5rem; /* setara text-2xl (~22pt awal) */
        }

        @media (min-width: 768px) {
            .site-main-title {
                font-size: 28pt;
            }
        }

        /* ================= CONTAINER ================= */
        .gallery-container {
            background: #FFFFFF;
            padding: 20px 0px;
        }

        /* ================= CARD ================= */
        .gallery-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            height: 340px;
            cursor: pointer;
            background: #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .gallery-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* ================= IMAGE ================= */
        .gallery-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .7s cubic-bezier(0.16, 1, 0.3, 1), filter .5s ease;
        }

        .gallery-card:hover img {
            transform: scale(1.06);
            filter: brightness(.7);
        }

        /* ================= OVERLAY ================= */
        .gallery-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: end;
            padding: 24px;
            background: linear-gradient(
                to top,
                rgba(0,0,0,0.95) 0%,
                rgba(0,0,0,0.5) 50%,
                transparent 100%
            );
            opacity: 0;
            transition: opacity .4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .gallery-card:hover .gallery-overlay {
            opacity: 1;
        }

        /* ================= BADGE ================= */
        .gallery-badge {
            background: #FFB800;
            color: #000000;
            font-size: 10px;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 4px;
            display: inline-block;
            width: fit-content;
            margin-top: 12px;
            letter-spacing: .05em;
        }

        /* ================= PAGINATION SYSTEM ================= */
        .page-block { display: none; }
        .page-block.active-page { display: grid; }
        .pagination-btn { transition: all 0.2s ease; }
        .pagination-btn.active { background: #FFB800; color: black; border-color: #FFB800; }
    </style>
</head>
<body>

<?php
// Data Array Utama Berbasis PHP Server-Side
$items = [
    [
        "img" => base_url('assets/img/belajar1.jpg'),
        "title" => "Kegiatan Belajar Mengajar",
        "desc" => "Kegiatan belajar mengajar di dalam kelas yang interaktif antara guru dan para siswa.",
        "tag" => "AKADEMIK"
    ],
    [
        "img" => base_url('assets/img/belajar2.jpeg'),
        "title" => "Kegiatan Belajar Mengajar",
        "desc" => "Kegiatan belajar mengajar di dalam kelas yang interaktif antara guru dan para siswa.",
        "tag" => "AKADEMIK"
    ],
    [
        "img" => base_url('assets/img/sosialisasi.jpeg'),
        "title" => "Kegiatan Sosialisasi",
        "desc" => "Penyampaian informasi program dan wawasan kepada seluruh siswa untuk meningkatkan
         wawasan di lingkungan sekolah.",
        "tag" => "PROGRAM SEKOLAH"
    ],
    [
        "img" => base_url('assets/img/berita terbaru 2.jpeg'),
        "title" => "Kegiatan Hizbul Wathan",
        "desc" => "Kegiatan kepanduan HW untuk membentuk karakter siswa yang disiplin, mandiri, dan berakhlak mulia.",
        "tag" => "EKSTRAKURIKULER"
    ],
    [
        "img" => base_url('assets/img/hw2.jpg'),
        "title" => "Kegiatan Hizbul Wathan",
        "desc" => "Kegiatan kepanduan HW untuk membentuk karakter siswa yang disiplin, mandiri, dan berakhlak mulia.",
        "tag" => "EKSTRAKURIKULER"
    ],
    [
        "img" => base_url('assets/img/berita terbaru 2.jpeg'),
        "title" => "Kegiatan IPM",
        "desc" => "Sinergi guru dan siswa dalam memajukan berbagai kegiatan sekolah.",
        "tag" => "ORGANISASI"
    ],
    [
        "img" => base_url('assets/img/ekstra1.jpeg'),
        "title" => "Kegiatan Paskibraka",
        "desc" => "Generasi muda tangguh penegak disiplin dan nasionalisme melalui Paskibra sekolah.",
        "tag" => "EKSTRAKURIKULER"
    ],
    [
        "img" => base_url('assets/img/ekstra2.jpeg'),
        "title" => "Kegiatan Paskibraka",
        "desc" => "Generasi muda tangguh penegak disiplin dan nasionalisme melalui Paskibra sekolah.",
        "tag" => "EKSTRAKURIKULER"
    ],
    [
        "img" => base_url('assets/img/kunjungan.jpeg'),
        "title" => "Kunjungan Edukasi",
        "desc" => "Membangun wawasan dan pengalaman belajar siswa melalui kegiatan di luar lingkungan sekolah.",
        "tag" => "KESISWAAN"
    ],
    [
        "img" => base_url('assets/img/industri.jpg'),
        "title" => "Kunjungan Industri",
        "desc" => "Mengenal dunia kerja dan proses produksi secara langsung di industri.",
        "tag" => "AKADEMIK"
    ],
    [
        "img" => base_url('assets/img/futsal.jpeg'),
        "title" => "Prestasi Siswa",
        "desc" => "Pencapaian luar biasa siswa dalam ajang kompetisi antar pelajar.",
        "tag" => "PRESTASI"
    ]
];

// Otomatis membagi data menjadi halaman (6 foto per halaman)
$items_per_page = 6;
$chunks = array_chunk($items, $items_per_page);
?>

<main class="w-full min-h-screen py-8">

    <div class="w-full text-left pl-6 md:pl-16 lg:pl-24 pb-6 mb-6 overflow-hidden">
        <p class="text-slate-400 tracking-[0.2em] text-xs font-bold uppercase opacity-0" style="animation: revealRight 1.1s ease forwards;">
            SMK MUHAMMADIYAH 1 KLATEN UTARA
        </p>
        <h1 class="reveal-text-left site-main-title text-black mt-2 tracking-tight uppercase leading-none">
            GALERI SEKOLAH
        </h1>
        <div class="gold-line-grow mt-3"></div>
        <p class="text-slate-500 font-medium text-sm md:text-base mt-5 max-w-2xl leading-relaxed tracking-tight opacity-0" 
           style="animation: revealRight 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; animation-delay: 0.15s;">
            Dokumentasi kegiatan, prestasi, dan momen berkesan di sekolah kami.
        </p>
    </div>

    <div class="w-full px-6 md:px-16 lg:px-24">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-10 pb-6 border-b border-slate-200 overflow-hidden">
            <input type="text" id="searchInput" placeholder="Cari foto kegiatan..." 
                   class="w-full md:w-80 px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-[#FFB800]
                    focus:ring-2 focus:ring-[#FFB800]/10 transition-all text-sm bg-white" 
                   data-aos="fade-right" data-aos-duration="1200">
        </div>
    </div>

    <div class="w-full px-6 md:px-16 lg:px-24">
        <div class="gallery-container w-full mx-auto" id="galleryContainer">
            
            <?php foreach ($chunks as $page_index => $page_items): ?>
                <div class="page-block grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 <?= $page_index === 0 ? 'active-page' : '' ?>" id="page-<?= $page_index ?>">
                    
                    <?php foreach ($page_items as $item): ?>
                        <div class="gallery-card shadow-md" 
                             data-search="<?= strtolower($item['title'] . ' ' . $item['desc'] . ' ' . $item['tag']) ?>"
                             data-aos="fade-up" 
                             data-aos-duration="1000">
                            
                            <img src="<?= $item['img'] ?>" alt="<?= $item['title'] ?>" onerror="this.src='https://placehold.co/600x400?text=Dokumentasi+Sekolah'">
                            
                            <div class="gallery-overlay">
                                <h3 class="text-white font-bold text-lg leading-tight"><?= $item['title'] ?></h3>
                                <p class="text-white/90 text-xs mt-2 leading-relaxed"><?= $item['desc'] ?></p>
                                <span class="gallery-badge"><?= $item['tag'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            <?php endforeach; ?>

            <div id="noResult" class="hidden text-center text-slate-400 py-12">
                Tidak ada dokumentasi foto yang ditemukan.
            </div>

        </div>
        
        <div id="paginationWrapper" class="mt-12 flex justify-center border-t border-slate-200 pt-8" data-aos="fade-up" data-aos-duration="1200">
            <div class="flex gap-2">
                <?php for ($i = 0; $i < count($chunks); $i++): ?>
                    <button class="pagination-btn <?= $i === 0 ? 'active' : '' ?> w-12 h-12 flex items-center justify-center rounded-xl border border-slate-200 font-bold text-sm bg-white" onclick="changePage(<?= $i ?>)">
                        <?= $i + 1 ?>
                    </button>
                <?php endfor; ?>
                <button id="nextBtn" class="px-5 h-12 flex items-center justify-center rounded-xl border border-slate-200 font-bold text-xs text-slate-700 uppercase tracking-wider bg-white hover:bg-slate-50 transition-all" onclick="nextPage(<?= count($chunks) ?>)">Next</button>
            </div>
        </div>
    </div>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1200,
        once: true,
        offset: 40,
        easing: 'cubic-bezier(0.16, 1, 0.3, 1)'
    });

    let currentPage = 0;
    let searchQuery = '';

    const pages = document.querySelectorAll('.page-block');
    const paginationButtons = document.querySelectorAll('.pagination-btn');
    const cards = document.querySelectorAll('.gallery-card');
    const noResult = document.getElementById('noResult');
    const paginationWrapper = document.getElementById('paginationWrapper');

    window.changePage = function(index) {
        if(index >= pages.length || index < 0) return;
        
        pages.forEach(p => p.classList.remove('active-page'));
        paginationButtons.forEach(b => b.classList.remove('active'));

        pages[index].classList.add('active-page');
        if(paginationButtons[index]) paginationButtons[index].classList.add('active');
        
        currentPage = index;
        
        AOS.refreshHard();
        window.scrollTo({ top: 350, behavior: 'smooth' });
    }

    window.nextPage = function(totalPages) {
        let nextPos = (currentPage + 1) % totalPages;
        changePage(nextPos);
    }

    document.getElementById('searchInput').addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase();
        let visibleCount = 0;

        cards.forEach(card => {
            const searchContent = card.dataset.search;
            if (searchContent.includes(searchQuery)) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noResult.classList.remove('hidden');
        } else {
            noResult.classList.add('hidden');
        }

        if (searchQuery !== '') {
            pages.forEach(p => p.classList.add('active-page')); 
            paginationWrapper.style.display = 'none';           
        } else {
            paginationWrapper.style.display = 'flex';
            changePage(0);
        }

        AOS.refreshHard();
    });
</script>

</body>
</html>