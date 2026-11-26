<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - SMK Muhammadiyah 1 Klaten Utara</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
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
        }

        /* Judul Konsisten */
        .section-title {
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: -0.02em;
            text-transform: uppercase;
            color: var(--navy-dark);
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

        /* Info Card & Image Styling */
        .info-card {
            background: #F8FAFC;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }

        .verif-item {
            display: flex;
            justify-content: space-between;
            padding: 0.85rem 0;
            border-bottom: 1px solid #E2E8F0;
            font-size: 13px;
        }

        .verif-label {
            font-weight: 600;
            color: #64748B;
        }

        .verif-value {
            font-weight: 800;
            color: var(--navy-dark);
        }

        /* Foto Frame */
        .img-frame {
            position: relative;
            padding: 12px;
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<main class="max-w-7xl mx-auto px-6 py-16">
    
    <div class="mb-12" data-aos="fade-up">
        <span class="label-caps">SMK MUHAMMADIYAH 1 KLATEN</span>
        <h1 class="section-title">Profil Sekolah</h1>
        <div class="mt-4 h-1.5 w-20 bg-[#fbbf24] rounded"></div>
    </div>

    <div class="grid lg:grid-cols-12 gap-12 items-start">
        
        <div class="lg:col-span-5 space-y-8">
            <div class="img-frame shadow-xl" data-aos="zoom-in">
                <img src="assets/img/musaka4.png" alt="Profil SMK" 
                     class="w-full h-auto rounded-lg object-cover transition-transform duration-700 hover:scale-105">
            </div>
            
            <div class="info-card p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white bg-[#fbbf24]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-slate-800 tracking-wide uppercase text-sm">Status Verifikasi</span>
                </div>
                <div class="verif-item">
                    <span class="verif-label">Akreditasi:</span>
                    <span class="verif-value">Grade A (Unggul)</span>
                </div>
                <div class="verif-item">
                    <span class="verif-label">Sertifikasi:</span>
                    <span class="verif-value">ISO 9001:2008</span>
                </div>
                <div class="verif-item border-none">
                    <span class="verif-label">Luas Lahan:</span>
                    <span class="verif-value">13.878 m²</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-8 leading-tight border-b-2 pb-4 inline-block border-[#0E254F]" 
                data-aos="fade-up">
                SMK MUHAMMADIYAH 1 KLATEN UTARA
            </h2>

            <div class="space-y-6 text-gray-700 leading-relaxed text-justify text-sm md:text-base">
                <p data-aos="fade-up" data-aos-delay="300">
                    <strong class="text-slate-900">SMK Muhammadiyah 1 Klaten Utara</strong> merupakan salah satu sekolah menengah kejuruan (SMK) swasta yang berada di Kecamatan Klaten Utara, Kabupaten Klaten, Jawa Tengah. Sekolah ini didirikan pada tanggal <strong>6 Juli 1971</strong> dan berada di bawah naungan Persyarikatan Muhammadiyah.
                </p>

                <p data-aos="fade-up" data-aos-delay="400">
                    SMK Muhammadiyah 1 Klaten Utara berdiri di atas lahan seluas 13.878 m² dan beralamat di Jl. Ki Ageng Pengging No. 40, Gergunung, Klaten Utara. Lokasi strategis ini menjadi pusat pengembangan kompetensi siswa dengan fasilitas yang sangat memadai.
                </p>

                <p data-aos="fade-up" data-aos-delay="500">
                    Dalam proses pembelajaran, sekolah didukung oleh tenaga pendidik yang kompeten serta berbagai fasilitas penunjang pendidikan yang modern. Hal tersebut menjadi faktor utama dalam menciptakan lingkungan belajar yang kondusif.
                </p>

                <div class="p-6 bg-slate-50 rounded-lg italic border-l-4 border-[#0E254F] transition-all hover:bg-slate-100" 
                     data-aos="fade-left" data-aos-delay="600">
                    Dengan keberadaannya, SMK Muhammadiyah 1 Klaten Utara berkomitmen untuk terus berkontribusi dalam mencetak generasi yang terampil, berkompeten, dan mampu bersaing di tingkat global.
                </div>
            </div>
        </div>

    </div>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>

</body>
</html>