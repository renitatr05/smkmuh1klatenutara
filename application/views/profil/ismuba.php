<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --navy-dark: #000000;
        --gold-accent: #FFB800;
        --emerald-islamic: #065F46;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #FFFFFF;
        color: #334155;
        overflow-x: hidden;
    }

    /* BANNER HERO ATAS */
    .hero-fixed-left {
        width: 100%;
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        text-align: left;
    }

    .site-sub-title {
        font-size: 13px;
        font-weight: 700;
        color: #94A3B8;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        display: block;
    }

    /* PERUBAHAN HANYA PADA UKURAN FONT JUDUL UTAMA (22pt / text-2xl di mobile, 28pt di desktop) & KETEBALAN FONT-BOLD */
    .site-main-title {
        font-weight: 700;
        font-size: 1.5rem; /* text-2xl alternatif */
        color: var(--navy-dark);
        line-height: 1.1;
        text-transform: uppercase;
        letter-spacing: -0.03em;
        margin-top: 6px;
    }

    @media (min-width: 768px) {
        .site-main-title {
            font-size: 28pt;
        }
    }

    /* ANIMASI GARIS MEMANJANG KIRI KE KANAN */
    .title-left-yellow-line {
        height: 5px;
        width: 0; 
        background-color: var(--gold-accent);
        border-radius: 2px;
        margin-top: 14px;
        margin-bottom: 20px;
        transition: width 1.2s cubic-bezier(0.25, 1, 0.5, 1) 0.4s;
    }
    .aos-animate .title-left-yellow-line {
        width: 110px;
    }

    .site-description {
        font-size: 16px;
        color: #334155;
        font-weight: 500;
        line-height: 1.6;
    }

    /* ========================================== */

    /* JUDUL SECTION KONTEN */
    .section-title-center {
        font-weight: 800;
        font-size: 1.75rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #000000;
        text-align: center;
    }

    .title-center-yellow-line {
        height: 4px;
        width: 0;
        background-color: var(--gold-accent);
        margin: 10px auto 0 auto;
        border-radius: 2px;
        transition: width 1s cubic-bezier(0.25, 1, 0.5, 1) 0.2s;
    }
    .aos-animate .title-center-yellow-line {
        width: 130px;
    }

    /* GAYA DAFTAR BULLET TUJUAN */
    .goal-list {
        list-style-type: none;
        padding: 0;
    }
    .goal-list li {
        position: relative;
        padding-left: 24px;
        margin-bottom: 12px;
        font-size: 15px;
        color: #1E293B;
        font-weight: 500;
        line-height: 1.5;
        text-align: left;
        opacity: 0;
        transform: translateX(-30px); /* Efek awal di kiri */
        transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    /* Memunculkan list berurutan dari kiri ke kanan */
    .aos-animate .goal-list li {
        opacity: 1;
        transform: translateX(0);
    }
    .goal-list li:nth-child(1) { transition-delay: 0.1s; }
    .goal-list li:nth-child(2) { transition-delay: 0.2s; }
    .goal-list li:nth-child(3) { transition-delay: 0.3s; }
    .goal-list li:nth-child(4) { transition-delay: 0.4s; }
    .goal-list li:nth-child(5) { transition-delay: 0.5s; }
    .goal-list li:nth-child(6) { transition-delay: 0.6s; }

    .goal-list li::before {
        content: "•";
        position: absolute;
        left: 4px;
        color: var(--gold-accent);
        font-weight: bold;
        font-size: 22px;
        line-height: 1;
        top: -2px;
    }

    /* KOTAK PILAR UTAMA */
    .pilar-card-box {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 40px 24px;
        text-align: center;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pilar-card-box:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 35px -10px rgba(6, 95, 70, 0.15);
        border-color: var(--emerald-islamic);
    }

    .pilar-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--emerald-islamic);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--emerald-islamic);
        display: inline-block;
        padding-bottom: 4px;
        margin-bottom: 16px;
    }

    /* IMAGE HOVER EFFECT PADA ARTIKEL */
    .article-img-container img {
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .article-row-parent:hover .article-img-container img {
        transform: scale(1.08);
    }
</style>

<div class="w-full py-12 px-4 md:px-8 lg:px-16 space-y-24">
    
    <div class="hero-fixed-left" data-aos="fade-right" data-aos-duration="1200">
        <div class="max-w-4xl">
            <span class="site-sub-title">SMK MUHAMMADIYAH 1 KLATEN UTARA</span>
            <h1 class="site-main-title">ISMUBA</h1>
            <div class="title-left-yellow-line"></div>
            <p class="site-description">
                Integrasi nilai-nilai Al-Islam, Kemuhammadiyahan, dan Bahasa Arab sebagai fondasi karakter siswa SMK Muhammadiyah 1 Klaten Utara.
            </p>
        </div>
    </div>

    <section class="space-y-6 max-w-4xl mx-auto">
        <div data-aos="fade-right" data-aos-duration="1000">
            <h2 class="section-title-center">PENGERTIAN ISMUBA</h2>
            <div class="title-center-yellow-line"></div>
        </div>
        <div class="space-y-5 text-[#1E293B] font-medium text-[15px] leading-relaxed pt-6 text-left" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
            <p>
                ISMUBA adalah singkatan dari Al-Islam, Kemuhammadiyahan, dan Bahasa Arab yang menjadi ciri khas pendidikan di sekolah Muhammadiyah. ISMUBA berfungsi sebagai dasar pembentukan karakter siswa agar memiliki akhlak mulia, pemahaman agama yang baik, serta kemampuan berbahasa Arab sebagai pendukung pembelajaran Islam.
            </p>
            <p>
                ISMUBA tidak hanya berfokus pada pengetahuan, tetapi juga pada pembinaan sikap religius, disiplin, tanggung jawab, dan pengamalan nilai-nilai Islam dalam kehidupan sehari-hari.
            </p>
        </div>
    </section>

    <section class="space-y-6 max-w-4xl mx-auto">
        <div data-aos="fade-right" data-aos-duration="1000">
            <h2 class="section-title-center">TUJUAN ISMUBA</h2>
            <div class="title-center-yellow-line"></div>
        </div>
        <div class="max-w-2xl mx-auto pt-6" data-aos="fade-right" data-aos-delay="100" data-aos-duration="400">
            <ul class="goal-list">
                <li>Menanamkan aqidah dan keimanan yang kuat kepada Allah SWT.</li>
                <li>Membentuk akhlak mulia dan karakter Islami pada peserta didik.</li>
                <li>Membiasakan siswa menjalankan ajaran Islam dalam kehidupan sehari-hari.</li>
                <li>Mengenalkan nilai-nilai perjuangan Muhammadiyah dan semangat berkemajuan.</li>
                <li>Mengembangkan kemampuan dasar Bahasa Arab sebagai bahasa pendukung studi Islam.</li>
                <li>Membentuk generasi yang berilmu, beriman, dan beramal saleh.</li>
            </ul>
        </div>
    </section>

    <section class="space-y-8 max-w-4xl mx-auto">
        <div data-aos="fade-right" data-aos-duration="1000">
            <h2 class="section-title-center">TIGA PILAR UTAMA</h2>
            <div class="title-center-yellow-line"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-6 pt-6">
            <div class="pilar-card-box" data-aos="fade-right" data-aos-delay="100" data-aos-duration="900">
                <span class="pilar-title">AL-ISLAM</span>
                <p class="text-[11px] text-slate-600 leading-relaxed text-left">
                    Meliputi studi Al-Qur'an Hadits, Aqidah, Akhlak, Fikih Ibadah, dan Sejarah Kebudayaan Islam untuk membentuk pemahaman Islam yang moderat.
                </p>
            </div>

            <div class="pilar-card-box" data-aos="fade-right" data-aos-delay="300" data-aos-duration="900">
                <span class="pilar-title">KEMUHAMMADIYAHAN</span>
                <p class="text-[11px] text-slate-600 leading-relaxed text-left">
                    Mempelajari ideologi perjuangan KH. Ahmad Dahlan, organisasi otonom (IPM, HW, TS), serta peran Muhammadiyah dalam membangun bangsa.
                </p>
            </div>

            <div class="pilar-card-box" data-aos="fade-right" data-aos-delay="500" data-aos-duration="900">
                <span class="pilar-title">BAHASA ARAB</span>
                <p class="text-[11px] text-slate-600 leading-relaxed text-left">
                    Penguatan keterampilan dasar (Mufrodat & Muhadatsah) untuk mempermudah pemahaman ibadah harian dan literasi keagamaan secara mandiri.
                </p>
            </div>
        </div>
    </section>

    <section class="space-y-8 max-w-4xl mx-auto">
        <div data-aos="fade-right" data-aos-duration="1000">
            <h2 class="section-title-center">ARTIKEL ISMUBA</h2>
            <div class="title-center-yellow-line"></div>
        </div>

        <div class="space-y-6 mt-8">
            <div class="article-row-parent flex flex-col md:flex-row items-center gap-6 p-4 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition duration-300" data-aos="fade-up-right" data-aos-delay="100" data-aos-duration="900">
                <div class="article-img-container w-full md:w-48 h-32 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="<?php echo base_url('assets/img/adab1.jpeg'); ?>" alt="Adab Menuntut Ilmu" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-400 mb-1">12 Mei 2024 • AL-ISLAM</p>
                    <h3 class="text-lg font-bold text-slate-800 hover:text-emerald-800 cursor-pointer mb-2 transition-colors duration-200">Adab Menuntut Ilmu dalam Islam</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        Bukan hanya sekadar cerdas, seorang siswa juga harus mendahulukan adab dan etika mulia kepada guru serta sesama rekan agar ilmunya berkah...
                    </p>
                    <a href="#" class="text-xs font-bold text-emerald-700 hover:underline mt-2 inline-block">Selengkapnya →</a>
                </div>
            </div>

            <div class="article-row-parent flex flex-col md:flex-row items-center gap-6 p-4 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition duration-300" data-aos="fade-up-right" data-aos-delay="250" data-aos-duration="900">
                <div class="article-img-container w-full md:w-48 h-32 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="<?php echo base_url('assets/img/adab2.jpeg'); ?>" alt="Peran Muhammadiyah" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-400 mb-1">10 Mei 2024 • KEMUHAMMADIYAHAN</p>
                    <h3 class="text-lg font-bold text-slate-800 hover:text-emerald-800 cursor-pointer mb-2 transition-colors duration-200">Peran Muhammadiyah dalam Dunia Pendidikan</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        Muhammadiyah memiliki andil besar dalam mengembangkan pendidikan modern dan inklusif di Indonesia melalui ribuan institusi formal...
                    </p>
                    <a href="#" class="text-xs font-bold text-emerald-700 hover:underline mt-2 inline-block">Selengkapnya →</a>
                </div>
            </div>

            <div class="article-row-parent flex flex-col md:flex-row items-center gap-6 p-4 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition duration-300" data-aos="fade-up-right" data-aos-delay="400" data-aos-duration="900">
                <div class="article-img-container w-full md:w-48 h-32 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="<?php echo base_url('assets/img/adab4.jpeg'); ?>" alt="Kosakata Bahasa Arab" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <p class="text-xs font-semibold text-gray-400 mb-1">05 Mei 2024 • BAHASA ARAB</p>
                    <h3 class="text-lg font-bold text-slate-800 hover:text-emerald-800 cursor-pointer mb-2 transition-colors duration-200">Kosakata Dasar Bahasa Arab untuk Pemula</h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        Belajar bahasa arab tidaklah sulit, mulailah dari menghafalkan percakapan sehari-hari dan mufrodat yang ada di sekitar kita...
                    </p>
                    <a href="#" class="text-xs font-bold text-emerald-700 hover:underline mt-2 inline-block">Selengkapnya →</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,          
        once: true,              
        offset: 120,             
        easing: 'ease-out-cubic',
    });
</script>