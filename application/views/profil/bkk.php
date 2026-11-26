<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bursa Kerja Khusus (BKK) - SMK Muhammadiyah 1 Klaten Utara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FCFDFE;
            overflow-x: hidden;
        }

        .animate-track-in {
            letter-spacing: 0.5em;
            opacity: 0;
            filter: blur(6px);
            animation: trackIn 1.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes trackIn {
            0% { letter-spacing: 0.6em; opacity: 0; filter: blur(6px); transform: scale(0.95); }
            100% { letter-spacing: 0.2em; opacity: 1; filter: blur(0); transform: scale(1); }
        }

        .mask-container {
            position: relative;
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        }
        
        .reveal-masked {
            transform: translateY(100%) skewY(4deg);
            transform-origin: top left;
            animation: maskRevealUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.2s;
        }

        @keyframes maskRevealUp {
            0% { transform: translateY(100%) skewY(4deg); }
            100% { transform: translateY(0) skewY(0deg); }
        }

        .line-grow {
            transform-origin: left;
            transform: scaleX(0);
            animation: growRight 1.4s cubic-bezier(0.77, 0, 0.175, 1) forwards;
            animation-delay: 0.5s;
        }

        @keyframes growRight {
            0% { transform: scaleX(0); }
            100% { transform: scaleX(1); }
        }

        .css-fade-right {
            opacity: 0;
            transform: translateX(-40px);
            animation: fadeRight 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.4s;
        }

        @keyframes fadeRight {
            0% { opacity: 0; transform: translateX(-40px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        .css-fade-up {
            opacity: 0;
            transform: translateY(40px);
            animation: cssFadeUpAnim 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cssFadeUpAnim {
            0% { opacity: 0; transform: translateY(40px); filter: blur(4px); }
            100% { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        .delay-hdr { animation-delay: 0.4s; }
        .delay-1 { animation-delay: 0.5s; }
        .delay-2 { animation-delay: 0.65s; }
        .delay-3 { animation-delay: 0.8s; }
        .delay-4 { animation-delay: 0.95s; }
        .delay-5 { animation-delay: 1.1s; }
        .delay-6 { animation-delay: 1.25s; }

        .fitur-item {
            transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
            position: relative;
        }
        .fitur-item::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 0.75rem;
            border: 2px solid transparent;
            transition: all 0.5s ease;
            pointer-events: none;
        }
        .fitur-item:hover {
            transform: translateY(-8px) scale(1.02);
            background-color: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(22, 101, 52, 0.12);
        }
        .fitur-item:hover::after {
            border-color: #166534;
        }
        .fitur-item:hover .icon-box {
            background-color: #166534 !important;
            transform: scale(1.15) rotate(12deg);
            box-shadow: 0 10px 20px rgba(22, 101, 52, 0.2);
        }

        .loker-node {
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
        }
        .loker-node:hover {
            transform: translateY(-12px) scale(1.01);
            box-shadow: 0 35px 60px -15px rgba(22, 101, 52, 0.15);
            border-color: rgba(22, 101, 52, 0.2);
        }
        .img-zoom {
            transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .loker-node:hover .img-zoom {
            transform: scale(1.12);
        }
 
        .loker-node:hover .badge-jurusan {
            background-color: #15803d;
            transform: scale(1.05);
            transition: all 0.4s ease;
        }
    </style>
</head>
<body>

<main class="w-full px-4 sm:px-8 md:px-12 pt-20 pb-16">
    
    <div class="mb-16 border-b border-slate-100 pb-10 mt-2 relative">
        <div class="flex items-center gap-2 mb-3">
            <span class="animate-track-in text-xs font-bold text-[#A3A899] uppercase tracking-widest">
                SMK MUHAMMADIYAH 1 KLATEN UTARA
            </span>
        </div>
        
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 mb-24 items-start">
        
        <div class="lg:col-span-4 lg:sticky lg:top-8 css-fade-right">
            <span class="text-xs font-bold text-[#166534] uppercase tracking-wider block mb-2">
                Keunggulan Lembaga</span>
            <h3 class="text-2xl font-extrabold text-slate-950 uppercase leading-tight mb-4">
                Mengapa Harus<br>Melalui BKK?
            </h3>
            <p class="text-slate-500 text-xs leading-relaxed">
                BKK SMK Muhammadiyah 1 Klaten Utara bukan sekadar
                 penyalur kerja, tapi jembatan masa depan yang memastikan lulusan kami 
                 terserap di industri yang tepat secara profesional and aman.
            </p>
        </div>

        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
            
            <div class="fitur-item p-5 bg-slate-50/60 border border-slate-100 rounded-xl flex items-start gap-4 css-fade-up delay-1">
                <div class="icon-box w-10 h-10 bg-[#A3A899] flex items-center justify-center flex-shrink-0 rounded-lg transition-all duration-500">
                    <i class="fa-solid fa-bullhorn text-base text-white"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-900 text-xs uppercase tracking-wide mb-1.5">Pusat Informasi Loker</h5>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Informasi lowongan kerja dari mitra industri nasional yang sudah terverifikasi keamanannya.</p>
                </div>
            </div>

            <div class="fitur-item p-5 bg-slate-50/60 border border-slate-100 rounded-xl flex items-start gap-4 css-fade-up delay-2">
                <div class="icon-box w-10 h-10 bg-[#A3A899] flex items-center justify-center flex-shrink-0 rounded-lg transition-all duration-500">
                    <i class="fa-solid fa-handshake text-base text-white"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-900 text-xs uppercase tracking-wide mb-1.5">Link & Match Industri</h5>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Sinkronisasi kurikulum sekolah dengan kebutuhan industri agar siswa siap pakai.</p>
                </div>
            </div>

            <div class="fitur-item p-5 bg-slate-50/60 border border-slate-100 rounded-xl flex items-start gap-4 css-fade-up delay-3">
                <div class="icon-box w-10 h-10 bg-[#A3A899] flex items-center justify-center flex-shrink-0 rounded-lg transition-all duration-500">
                    <i class="fa-solid fa-user text-base text-white"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-900 text-xs uppercase tracking-wide mb-1.5">Bimbingan Karir</h5>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Pembekalan mental, fisik, dan tips interview khusus agar alumni lebih unggul saat seleksi.</p>
                </div>
            </div>

            <div class="fitur-item p-5 bg-slate-50/60 border border-slate-100 rounded-xl flex items-start gap-4 css-fade-up delay-4">
                <div class="icon-box w-10 h-10 bg-[#A3A899] flex items-center justify-center flex-shrink-0 rounded-lg transition-all duration-500">
                    <i class="fa-solid fa-file-pen text-base text-white"></i>
                </div>
                <div>
                    <h5 class="font-bold text-slate-900 text-xs uppercase tracking-wide mb-1.5">Penyaluran Kerja</h5>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Proses rekrutmen dilakukan langsung di sekolah, menghemat waktu dan biaya alumni.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="border-t border-slate-100 pt-14">
        <div class="text-center mb-12 css-fade-up delay-1">
            <h2 class="text-2xl font-black text-[#166534] uppercase tracking-wide">LOWONGAN KERJA</h2>
            <div class="mt-2 h-0.5 w-16 bg-[#FFB800] mx-auto rounded-full"></div>
        </div>

        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            
            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-1">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker1.jpeg') ?>" alt="Poster PT Denso Indonesia" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Manufaktur</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug transition">
                            Lowongan kerja PT. Denso Indonesia. (Operator Produksi) Cikarang Barat, Kabupaten Bekasi, Jawa Barat.
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 09 Mei 2026
                </div>
            </div>

            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-2">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker2.jpeg') ?>" alt="Poster Pako Group" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Otomotif</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                            Lowongan kerja Pako Group (Pemegangan operator produksi) Kawasan Industri Suryacipta, Karawang, Jawa Barat.
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 01 Mei 2026
                </div>
            </div>

            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-3">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker3.jpeg') ?>" alt="Poster Planet Ban" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Mekanik</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                            Lowongan kerja PLANET BAN (Mekanik) Penempatan Jateng & DIY
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 28 April 2026
                </div>
            </div>

            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-4">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker4.jpeg') ?>" alt="Poster PT Denso V2" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Manufaktur</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                            Lowongan kerja PT. Denso Indonesia. (Operator Produksi) Cikarang Barat, Kabupaten Bekasi, Jawa Barat.
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 22 April 2026
                </div>
            </div>

            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-5">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker5.jpeg') ?>" alt="Poster New Armada" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Engineering</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                            Lowongan kerja New armada (Mechanical Engineering operator) Jl. Raya Diponegoro KM.38, Kab. Bekasi
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 17 April 2026
                </div>
            </div>

            <div class="loker-node border border-slate-100 rounded-xl flex flex-col justify-between shadow-sm overflow-hidden css-fade-up delay-6">
                <div>
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="<?= base_url('assets/img/loker6.jpeg') ?>" alt="Poster Diametral Involute" class="img-zoom w-full h-full object-cover">
                        <span class="badge-jurusan absolute top-3 left-3 bg-emerald-600 text-white font-bold text-[9px] uppercase px-2 py-1 rounded shadow-sm">Manufaktur</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug">
                            Lowongan kerja Diametral Involute (Operator Produksi) Jl. Mitra Selatan II Blok 1 No.1, Parungmulya, Ciampel, Karawang, Jawa Barat.
                        </h4>
                    </div>
                </div>
                <div class="p-5 pt-0 text-[11px] text-slate-400 font-medium flex items-center gap-2 border-t border-slate-50 mt-2 pt-3">
                    <i class="fa-regular fa-calendar text-slate-400"></i> 17 April 2026
                </div>
            </div>

        </div>
    </section>
</main>

</body>
</html>