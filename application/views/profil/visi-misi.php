<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi Misi - SMK Muhammadiyah 1 Klaten Utara</title>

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

        /* Style Judul Identik Sesuai Gambar */
        .section-title {
            font-weight: 900;
            font-size: 2rem;
        }
        @media (min-width: 640px) {
            .section-title {
                font-size: 2.5rem;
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

        /* Visi Box Sesuai Gambar Asli */
        .vision-container {
            background-color: #EFEFEF;
            border-left: 6px solid #0E254F;
        }

        /* Item Grid Misi Responsif */
        .mission-card {
            background-color: #F9F9F9;
            border: 1px solid #CCCCCC;
            padding: 14px 18px;
        }

        .mission-number {
            background-color: #0E254F;
            color: #FFFFFF;
            font-weight: 800;
            font-size: 12px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .mission-text {
            font-size: 13px;
            color: #333333;
            font-weight: 600;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<main class="w-full px-4 sm:px-8 md:px-12 pt-36 md:pt-40 pb-16">
    
    <div class="w-full text-left mb-12 overflow-hidden">
        <span class="label-caps" data-aos="fade-down" data-aos-delay="100">
            SMK Muhammadiyah 1 Klaten Utara
        </span>
        
        <h1 class="section-title tracking-tight leading-tight uppercase" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1200">
            VISI MISI
        </h1>
        
        <div class="mt-4 h-1.5 bg-[#fbbf24] rounded" 
             data-aos="zoom-in-right" data-aos-delay="400" data-aos-duration="1000"
             style="width: 120px;"></div>

        <p class="text-slate-500 font-medium text-sm mt-4 leading-relaxed tracking-tight" data-aos="fade-up" data-aos-delay="500">
           Arah strategis sekolah dalam membentuk lulusan yang unggul, berakhlak, dan siap bersaing.
        </p>
    </div>

    <div class="w-full space-y-14">
        
        <div data-aos="zoom-in-up" data-aos-duration="1000">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-1.5 h-6 bg-yellow-400 rounded-full"></div>
                <h2 class="text-xs font-black text-slate-800 uppercase tracking-widest">Visi Sekolah</h2>
            </div>
            
           <div class="my-6"> 
    <div class="vision-container p-5 md:p-8 shadow-sm rounded-r-md bg-gray-100">
        <p class="text-base md:text-lg font-semibold text-gray-800 italic leading-relaxed">
            "Terwujudnya lulusan yang berakhlaq mulia, kreatif, inovatif, dan berdaya saing tinggi"
        </p>
    </div>
</div>

        <div data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="200">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-1.5 h-6 bg-yellow-400 rounded-full"></div>
                <h2 class="text-xs font-black text-slate-800 uppercase 
                tracking-widest">Misi Sekolah</h2>
            </div>
            
            <div class="overflow-hidden rounded-md shadow-sm
             bg-[#CCCCCC] grid grid-cols-1 md:grid-cols-2 gap-[1px]">
                <?php 
                $misi = [
                    1 => "Peningkatan kajian Al-Islam dan Kemuhammadiyahan bagi warga sekolah.",
                    2 => "Mempersiapkan siswa menjadi kader Muhammadiyah yang andal dan taat beribadah.",
                    3 => "Meningkatkan Sumber Daya Manusia dengan pelatihan kompetensi bagi guru, karyawan, dan magang industri.",
                    4 => "Meningkatkan pelayanan dan pembelajaran berbasis digital.",
                    5 => "Penambahan jam pembelajaran intrakurikuler maupun ekstrakurikuler.",
                    6 => "Meningkatkan kerjasama dengan dunia usaha, dunia industri, dan dunia kerja (DUDIKA) bertaraf nasional atau internasional.",
                    7 => "Menyelenggarakan kelas industri.",
                    8 => "Pendekatan pembelajaran dengan Teaching Factory (TeFa).",
                    9 => "Menumbuhkan sikap mandiri dan wirausaha.",
                    10 => "Membentuk LSP P1 pada setiap kompetensi keahlian."
                ];

                $order = [1, 6, 2, 7, 3, 8, 4, 9, 5, 10]; 
                
                foreach ($order as $idx): 
                ?>
                    <div class="mission-card flex items-start gap-4 h-full">
                        <div class="mission-number"><?= $idx ?></div>
                        <div class="mission-text"><?= $misi[$idx] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
    </div>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 40,
        easing: 'ease-out-cubic'
    });
</script>

</body>
</html>