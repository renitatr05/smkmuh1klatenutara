<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - SMK Muhammadiyah 1 Klaten Utara</title>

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
            overflow-x: hidden;
        }

        /* PERUBAHAN: Style Judul disesuaikan ke font-bold, text-2xl untuk mobile, md:text-[28pt] untuk desktop */
        .section-title {
            font-weight: 700;
            font-size: 1.5rem; /* text-2xl alternatif */
            letter-spacing: -0.02em;
            text-transform: uppercase;
            color: var(--navy-dark);
            line-height: 1.1;
        }

        @media (min-width: 768px) {
            .section-title {
                font-size: 28pt;
            }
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

        /* Bagan Container */
        .chart-frame {
            background: white;
            padding: 24px;
            border-radius: 4px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        /* Role Box Styling */
        .role-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .role-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .role-card {
            background: white;
            padding: 25px;
            border-radius: 4px;
            border-top: 4px solid var(--navy-dark);
            border-right: 1px solid #E2E8F0;
            border-bottom: 1px solid #E2E8F0;
            border-left: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            border-top-color: var(--gold-accent);
        }
    </style>
</head>
<body>

<main class="w-full px-4 sm:px-8 md:px-12 py-16">
    
    <div class="w-full text-left pt-28 mb-12 overflow-hidden">
        <span class="label-caps" data-aos="fade-down" data-aos-delay="100">
            SMK MUHAMMADIYAH 1 KLATEN UTARA
        </span>
        
        <h1 class="section-title" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1200">
            STRUKTUR ORGANISASI
        </h1>
        
        <div class="mt-4 h-1.5 bg-[#FFB800] rounded" 
             data-aos="zoom-in-right" data-aos-delay="400" data-aos-duration="1000"
             style="width: 120px;"></div>

        <p class="text-slate-500 font-medium text-sm mt-4 leading-relaxed tracking-tight max-w-5xl" data-aos="fade-up" data-aos-delay="500">
            Susunan kepemimpinan dan koordinasi untuk mendukung layanan pendidikan yang profesional.
        </p>
    </div>

    <div class="mb-16 w-full" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="200">
        <div class="chart-frame text-center">
            <span class="label-caps mb-6 text-center">BAGAN STRUKTUR ORGANISASI</span>
            <img src="<?= base_url('assets/img/struktural organisasi.jpeg') ?>" 
                 class="mx-auto rounded shadow-sm max-w-full h-auto border border-slate-100" 
                 alt="Bagan Organisasi">
            <div class="mt-4 flex items-center justify-center gap-2 text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                <p class="text-[11px] font-bold uppercase tracking-widest">Klik gambar untuk resolusi penuh</p>
            </div>
        </div>
    </div>

    <div class="space-y-6 w-full" data-aos="fade-up" data-aos-duration="1000" data-aos-offset="50">
        <span class="label-caps">URAIAN TUGAS UTAMA</span>
        <div class="role-grid">
            <div class="role-card">
                <h3 class="text-slate-900 font-bold text-base mb-3 uppercase tracking-tight">Kepala Sekolah</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Penanggung jawab utama dalam merancang arah kebijakan, koordinasi pendidikan, dan pengembangan mutu institusi secara menyeluruh.</p>
            </div>

            <div class="role-card">
                <h3 class="text-slate-900 font-bold text-base mb-3 uppercase tracking-tight">Kepala Tata Usaha</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Pusat pengelolaan administrasi, sistem informasi, kepegawaian, serta memastikan kelancaran operasional keuangan sekolah.</p>
            </div>

            <div class="role-card">
                <h3 class="text-slate-900 font-bold text-base mb-3 uppercase tracking-tight">Kepala Program</h3>
                <p class="text-sm text-slate-600 leading-relaxed">Ujung tombak penjamin mutu kurikulum kejuruan, sinkronisasi industri, dan kesiapan kompetensi teknis para peserta didik.</p>
            </div>
        </div>
    </div>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 120,
        easing: 'ease-out-cubic'
    });
</script>

</body>
</html>