<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KEGIATAN ISMUBA - SMK Muhammadiyah 1 Klaten Utara</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --primary-green: #14532D; 
            --accent-yellow: #FFB800;  
            --text-black: #000000;
            --text-dark: #1E293B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ------------------------------------------------------------------
           KUSTOMISASI ANIMASI ULTRA SMOOTH & SLOW (SERUPA IDENTITAS SEKOLAH)
        ------------------------------------------------------------------ */
        html:not(.no-js) [data-aos^='fade'][data-aos^='fade'],
        html:not(.no-js) [data-aos^='zoom'][data-aos^='zoom'] {
            transition-timing-function: cubic-bezier(0.25, 1, 0.3, 1) !important;
        }

        [data-aos='fade-up-sm'] {
            transform: translate3d(0, 40px, 0);
            opacity: 0;
            transition-property: transform, opacity;
        }
        [data-aos='fade-up-sm'].aos-animate {
            transform: translate3d(0, 0, 0);
            opacity: 1;
        }

        /* Heading Utama Section */
        .heading-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #14532D; 
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        /* Garis Kuning Tengah */
        .yellow-line {
            width: 140px;
            height: 4px;
            background-color: var(--accent-yellow);
            margin: 0 auto 2.5rem auto;
            border-radius: 2px;
        }

        /* Garis Kuning Rata Kiri khusus Header Atas */
        .yellow-line-left {
            width: 120px;
            height: 5px;
            background-color: var(--accent-yellow);
            margin: 0.75rem 0 1.5rem 0;
            border-radius: 0px;
        }

        /* KOTAK CARD KEGIATAN UTAMA */
        .kegiatan-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.07), 0 10px 15px -5px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            transition: transform 0.6s cubic-bezier(0.25, 1, 0.3, 1), box-shadow 0.6s cubic-bezier(0.25, 1, 0.3, 1);
        }

        .kegiatan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 40px -8px rgba(0, 0, 0, 0.09);
        }

        /* CARD KEGIATAN MENDATANG */
        .agenda-card-v2 {
            background: #E5E5E5; 
            border-left: 6px solid var(--accent-yellow); 
            border-radius: 1.25rem; 
            padding: 2rem 1.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            transition: transform 0.6s cubic-bezier(0.25, 1, 0.3, 1), box-shadow 0.6s cubic-bezier(0.25, 1, 0.3, 1);
        }

        .agenda-card-v2:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.05);
        }

        .agenda-card-v2 h4 {
            color: #14532D; 
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .agenda-info-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 2rem;
        }

        .agenda-info-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
            line-height: 1.4;
        }

        .agenda-info-item i {
            color: #991B1B; 
            margin-top: 0.15rem;
        }

        .btn-lihat-detail {
            background-color: var(--accent-yellow);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.875rem;
            text-align: center;
            padding: 0.65rem 0;
            width: 100%;
            border-radius: 0.375rem;
            transition: background-color 0.2s ease, transform 0.2s ease;
            display: block;
        }

        .btn-lihat-detail:hover {
            background-color: #E2A400;
        }

        /* PENYESUAIAN UKURAN FONT JUDUL UTAMA */
        .site-main-title {
            font-size: 1.5rem; /* setara text-2xl (~22pt awal) */
            font-weight: 700;
        }

        @media (min-width: 768px) {
            .site-main-title {
                font-size: 28pt;
            }
        }
    </style>
</head>
<body>
<header class="max-w-6xl mx-auto px-6 pt-12 text-left overflow-hidden">
    <p class="text-[14px] font-bold tracking-wide text-[#94A3B8] uppercase" data-aos="fade-right" data-aos-duration="1600">
        SMK MUHAMMADIYAH 1 KLATEN UTARA
    </p>
</header>

<main class="max-w-6xl mx-auto px-6 py-4">
    
    <section class="mb-16 text-left" data-aos="fade-up-sm" data-aos-duration="1600">
        <h1 class="site-main-title text-[#000000] tracking-tight mb-2">KEGIATAN ISMUBA</h1>
        <div class="yellow-line-left" data-aos="zoom-in-right" data-aos-delay="300" data-aos-duration="1400"></div>
        
        <p class="text-gray-600 font-medium text-base max-w-3xl leading-relaxed" data-aos="fade-up-sm" data-aos-delay="400" data-aos-duration="1600">
            Beberapa kegiatan pembinaan karakter Islami yang rutin dilaksanakan untuk membentuk generasi muslim yang beriman, berilmu, dan beramal saleh.
        </p>
    </section>

    <section class="mb-20">
        <div data-aos="fade-up-sm" data-aos-duration="1600">
            <h2 class="heading-title">KEGIATAN ISMUBA</h2>
            <div class="yellow-line" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="1400"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mt-8">
            <div class="kegiatan-card" data-aos="fade-up-sm" data-aos-delay="200" data-aos-duration="1600">
                <div class="w-full h-60 bg-gray-200 overflow-hidden">
                    <img src="<?php echo base_url('assets/img/dhuha.jpeg'); ?>" alt="Shalat Dhuha Berjamah" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="text-xl font-bold text-emerald-900 mb-3 hover:text-emerald-700 cursor-pointer">
                        Shalat Dhuha Berjamaah
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-1 text-justify">
                        Pembiasaan shalat dhuha bersama demi membekali spiritualitas, ketenangan hati, dan meningkatkan kedisiplinan siswa.
                    </p>
                    <div class="space-y-2 border-t border-gray-100 pt-4 text-xs font-semibold text-gray-500">
                        <div class="flex items-center gap-2"><i class="fa-regular fa-clock w-4 text-emerald-700"></i> Setiap Hari Sekolah</div>
                        <div class="flex items-center gap-2"><i class="fa-regular fa-calendar w-4 text-emerald-700"></i> 07.00 - 07:15 WIB</div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-location-dot w-4 text-emerald-700"></i> Masjid Al-Muqarrabin Swamuda</div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-user-group w-4 text-emerald-700"></i> Guru dan Seluruh Siswa</div>
                    </div>
                </div>
            </div>

            <div class="kegiatan-card" data-aos="fade-up-sm" data-aos-delay="400" data-aos-duration="1600">
                <div class="w-full h-60 bg-gray-200 overflow-hidden">
                    <img src="<?php echo base_url('assets/img/kajian.jpeg'); ?>" alt="Kajian Kemuhammadiyahan" class="w-full h-full object-cover">
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="text-xl font-bold text-emerald-900 mb-3 hover:text-emerald-700 cursor-pointer">
                        Kajian Kemuhammadiyahan
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6 flex-1 text-justify">
                        Kajian rutin mengenai keislaman, kemasyarakatan, dan peran aktif ortom (IPM, HW, TS) siswa dalam organisasi.
                    </p>
                    <div class="space-y-2 border-t border-gray-100 pt-4 text-xs font-semibold text-gray-500">
                        <div class="flex items-center gap-2"><i class="fa-regular fa-clock w-4 text-emerald-700"></i> Jum'at Bersih</div>
                        <div class="flex items-center gap-2"><i class="fa-regular fa-calendar w-4 text-emerald-700"></i> 13:00 - 14:30 WIB</div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-location-dot w-4 text-emerald-700"></i> Aula SMK Muhammadiyah 1 Klaten Utara</div>
                        <div class="flex items-center gap-2"><i class="fa-solid fa-user-group w-4 text-emerald-700"></i> Guru dan Karyawan Sekolah</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12" data-aos="fade-up-sm" data-aos-delay="500" data-aos-duration="1600">
            <p class="text-sm font-bold text-gray-800 mb-3">Ingin melihat semua kegiatan ?</p>
            <p class="text-xs text-gray-400 mb-4">Fokus Utama Kita - Tarbiyah Islami Terpadu Berwawasan Kewirausahaan Modern</p>
            <a href="#" class="inline-block bg-[#FFB800] hover:bg-yellow-500 text-white font-bold text-sm px-6 py-2.5 rounded-lg shadow-sm transition">
                Lihat Semua Kegiatan
            </a>
        </div>
    </section>

    <section class="mb-24">
        <div data-aos="fade-up-sm" data-aos-duration="1600">
            <h2 class="heading-title">KEGIATAN MENDATANG</h2>
            <div class="yellow-line" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="1400"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-8 max-w-5xl mx-auto">
            
            <div class="agenda-card-v2" data-aos="fade-up-sm" data-aos-delay="200" data-aos-duration="1600">
                <div>
                    <h4>MABIT (Malam Bina Iman dan Taqwa)</h4>
                    <div class="agenda-info-list">
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-calendar-days text-xs"></i></span>
                            <span>30 Mei 2025</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-clock"></i></span>
                            <span>09 - 10.30</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-solid fa-location-dot"></i></span>
                            <span>Mushola Smk Muhammadiyah 1 Klaten Utara</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-solid fa-user-group text-xs"></i></span>
                            <span>Seluruh Siswa</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-pen-to-square"></i></span>
                            <span class="text-justify">Kegiatan pembinaan iman melalui qiyamul lail, kajian islami, dan muhasabah untuk memperkuat akhlak dan spiritual siswa.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="agenda-card-v2" data-aos="fade-up-sm" data-aos-delay="400" data-aos-duration="1600">
                <div>
                    <h4>Seminar Motivasi Islami</h4>
                    <div class="agenda-info-list">
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-calendar-days text-xs"></i></span>
                            <span>27, Juni 2025</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-clock"></i></span>
                            <span>8.30 - 11.00</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-solid fa-location-dot"></i></span>
                            <span>Aula Smk Muhammadiyah 1 Klaten Utara</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-solid fa-user-group text-xs"></i></span>
                            <span>Seluruh Siswa</span>
                        </div>
                        <div class="agenda-info-item">
                            <span class="w-6 flex justify-center"><i class="fa-regular fa-pen-to-square"></i></span>
                            <span class="text-justify">Seminar pengembangan diri berbasis nilai-nilai Islami untuk meningkatkan semangat belajar dan prestasi siswa.</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-16" data-aos="fade-up-sm" data-aos-delay="500" data-aos-duration="1600">
            <p class="text-sm font-bold text-gray-800 mb-2">Ingin mengikuti kegiatan?</p>
            <p class="text-xs text-gray-400 mb-4">Dapatkan informasi registrasi resmi hubungi panitia bidang kesiswaan dan ikatan pelajar.</p>
            <a href="#" class="inline-block bg-[#FFB800] hover:bg-yellow-500 text-white font-bold text-sm px-6 py-2.5 rounded-lg shadow-sm transition">
                Hubungi Koordinator
            </a>
        </div>
    </section>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1600,                
        once: true,                    
        offset: 90,                    
        easing: 'cubic-bezier(0.25, 1, 0.3, 1)' 
    });
</script>
</body>
</html>