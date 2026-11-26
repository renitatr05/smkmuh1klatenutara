<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesiswaan & Ekstrakurikuler - SMK Muhammadiyah 1 Klaten Utara</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --mushiku-green: #166534;
            --accent-yellow: #FFB800;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: #000000;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Judul Konsisten Sesuai Gambar */
        .section-title {
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: -0.02em;
            text-transform: uppercase;
            color: #000000;
            line-height: 1.1;
        }

        .label-caps {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #94A3B8;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* Kotak Ekstrakurikuler Minimalis Putih Bulat dengan Shadow Sesuai Gambar */
        .ekstra-card {
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            border-radius: 1.25rem;
            padding: 2.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }

        .ekstra-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.07);
            border-color: var(--accent-yellow);
        }

        /* Tambahan style label olahraga agar teks tebal konsisten */
        .card-label {
            font-weight: 700;
            font-size: 0.875rem;
            color: #000000;
            letter-spacing: 0.025em;
            margin-top: 1rem;
        }

        /* Card Prestasi Horizontal Sesuai Gambar */
        .prestasi-box {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .prestasi-box:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

<main class="w-full px-4 sm:px-8 md:px-12 py-16">
    
    <div class="mb-16 pt-28" data-aos="fade-up">
        <span class="label-caps">SMK MUHAMMADIYAH 1 KLATEN UTARA</span>
        <h1 class="section-title">KESISWAAN</h1>
        <div class="mt-4 h-1.5 w-20 bg-[#FFB800] rounded"></div>
        <p class="text-slate-500 font-medium mt-8 w-full border-l-4 border-slate-100 pl-6 leading-relaxed text-justify text-sm md:text-base">
            Bidang Kesiswaan SMK Muhammadiyah 1 Klaten Utara berkomitmen untuk membentuk siswa yang unggul, disiplin, dan 
            berkarakter islami melalui berbagai kegiatan ekstrakurikuler serta pembinaan siswa yang aktif, kreatif, dan berprestasi.
        </p>
    </div>

    <section class="mb-16 w-full">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-2xl font-extrabold text-black uppercase tracking-wider">EKSTRAKURIKULER</h2>
            <div class="mt-2 h-1 w-36 bg-[#FFB800] mx-auto rounded"></div>
            <p class="text-slate-400 text-xs mt-3 font-medium tracking-wide">Wadah kegiatan kesiswaan dalam berbagai bidang untuk mengembangkan potensi diri.</p>
        </div>

        <div class="mb-12" data-aos="fade-up">
            <h4 class="text-base font-bold text-black mb-5 tracking-wide">Bidang Agama :</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 w-full">
                
                <div class="ekstra-card">
                    <i class="fa-solid fa-book-quran text-4xl text-black mb-4"></i>
                    <p class="font-bold text-sm md:text-base text-black tracking-wide">Seni baca Qur’an</p>
                </div>
                
                <div class="ekstra-card">
                    <i class="fa-solid fa-mosque text-4xl text-black mb-4"></i>
                    <p class="font-bold text-sm md:text-base text-black tracking-wide">Kutbah Jumat</p>
                </div>
                
                <div class="ekstra-card">
                    <div class="w-12 h-12 flex items-center justify-center mb-4 text-black">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" class="w-11 h-11" fill="currentColor">
                            <path d="M50 34.375a7.813 7.813 0 1 0 0-15.625a7.813 7.813 0 0 0 0 15.625M25 43.75h50v6.25H25zm6.25 12.5l4.331 25h28.838l4.331-25zm18.75 6.425l2.056 4.169l4.603.669l-3.331 3.247l.786 4.584l-4.114-2.163l-4.114 2.163l.786-4.584l-3.331-3.247l4.603-.669z"/>
                        </svg>
                    </div>
                    <p class="font-bold text-sm md:text-base text-black tracking-wide">Pidato</p>
                </div>

            </div>
        </div>

        <div class="mb-12" data-aos="fade-up">
            <h4 class="text-base font-bold text-black mb-5 tracking-wide">Bidang Olahraga :</h4>
            
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-6 w-full">
                <div class="ekstra-card">
                    <img src="assets/img/bola.png" alt="Sepak Bola" class="w-16 h-16 object-contain">
                    <p class="card-label">Sepak Bola</p>
                </div>
                
                <div class="ekstra-card">
                    <img src="assets/img/voli.png" alt="Bola Voli" class="w-16 h-16 object-contain">
                    <p class="card-label">Bola Voli</p>
                </div>
                
                <div class="ekstra-card">
                    <img src="assets/img/renang.png" alt="Renang" class="w-16 h-16 object-contain">
                    <p class="card-label">Renang</p>
                </div>
                
                <div class="ekstra-card">
                    <img src="assets/img/racket.png" alt="Bulu Tangkis" class="w-16 h-16 object-contain">
                    <p class="card-label">Bulu Tangkis</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-6 w-full">
                <div class="ekstra-card">
                    <img src="assets/img/silat.png" alt="Tapak Suci" class="w-16 h-16 object-contain">
                    <p class="card-label">Tapak Suci</p>
                </div>
            </div>
        </div>

        <div class="mb-12" data-aos="fade-up">
            <h4 class="text-base font-bold text-black mb-5 tracking-wide">Bidang Hizbul wathan / HW :</h4>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 w-full">
                <div class="ekstra-card">
                    <img src="<?= base_url('assets/img/kemuh.jpeg'); ?>" alt="Hizbul Wathan" class="h-10 w-auto mb-4 object-contain">
                    <p class="font-bold text-xs md:text-sm text-black">Hizbul Wathan</p>
                </div>
            </div>
        </div>

        <div class="mb-12" data-aos="fade-up">
            <h4 class="text-base font-bold text-black mb-5 tracking-wide">Bidang Seni :</h4>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 w-full">
                <div class="ekstra-card">
                    <i class="fa-solid fa-microphone-lines text-3xl text-black mb-4"></i>
                    <p class="font-bold text-xs md:text-sm text-black">Seni Suara</p>
                </div>
                <div class="ekstra-card">
                    <i class="fa-solid fa-music text-3xl text-black mb-4"></i>
                    <p class="font-bold text-xs md:text-sm text-black">Band Musik</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-16 w-full">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-2xl font-extrabold text-black uppercase tracking-wider">PRESTASI</h2>
            <div class="mt-2 h-1 w-32 bg-[#FFB800] mx-auto rounded"></div>
            <p class="text-slate-400 text-xs mt-3 font-medium tracking-wide">Wadah kegiatan kesiswaan dalam berbagai bidang untuk mengembangkan potensi diri.</p>
        </div>

        <div class="space-y-6 w-full">
            <div class="prestasi-box p-6" data-aos="fade-up">
                <div class="flex flex-col md:flex-row gap-6 items-center">
                    <div class="w-full md:w-1/4 shrink-0">
                        <img src="assets/img/prestasi1.png" class="w-full h-40 object-cover rounded-xl" alt="OMBN 2025">
                    </div>
                    <div class="w-full md:w-3/4">
                        <h3 class="text-lg font-extrabold text-black leading-snug mb-1">SMK Muhammadiyah 1 Klaten Utara Juara 4 pada OMBN 2025 dalam mata pelajaran Matematika</h3>
                        <div class="text-slate-400 text-xs font-semibold mb-3 flex items-center gap-1">
                            <i class="fa-regular fa-calendar"></i> 21 Januari 2025
                        </div>
                        <p class="text-slate-500 text-xs md:text-sm leading-relaxed text-justify font-medium">
                            Olimpiade Muhammadiyah Berprestasi Nasional (OMBN) 2025, siswa SMK Muhammadiyah 1 Klaten Utara atas nama Aditya Putra Raharjo, siswa kelas X TKI 3 meraih prestasi membanggakan. Aditya berhasil meraih Juara 4 dalam lomba mata pelajaran Matematika tingkat SMK/SMA di tingkat regional dan melanjutkan perjuangannya ke tingkat Provinsi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="prestasi-box p-6" data-aos="fade-up">
                <div class="flex flex-col md:flex-row gap-6 items-center">
                    <div class="w-full md:w-1/4 shrink-0">
                        <img src="assets/img/prestasi2.png" class="w-full h-40 object-cover rounded-xl" alt="Web Design">
                    </div>
                    <div class="w-full md:w-3/4">
                        <h3 class="text-lg font-extrabold text-black leading-snug mb-1">Juara 1 lomba WEB DESAIN NASIONAL</h3>
                        <div class="text-slate-400 text-xs font-semibold mb-3 flex items-center gap-1">
                            <i class="fa-regular fa-calendar"></i> 15 Desember 2024
                        </div>
                        <p class="text-slate-500 text-xs md:text-sm leading-relaxed text-justify font-medium">
                            Dalam ajang Lomba Website Tingkat Nasional, siswa SMK Muhammadiyah 1 Klaten Utara berhasil meraih prestasi memuaskan dan membawa pulang piala kemenangan utama. Prestasi ini membuktikan kemampuan kompetensi siswa dalam bidang rekayasa perangkat lunak serta pengembangan desain website tingkat nasional.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

</body>
</html>