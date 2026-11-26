<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

<section class="py-12 bg-white">
    <div class="w-full mx-auto px-6 md:px-12 lg:px-20 text-left">
        <p class="text-xs uppercase tracking-[0.2em] text-slate-500 font-bold mb-1" data-aos="fade-right" data-aos-duration="500">
            SMK MUHAMMADIYAH 1 KLATEN UTARA
        </p>
        <h2 class="text-3xl font-black text-black mb-3" data-aos="fade-right" data-aos-duration="600">
            PROGRAM KEAHLIAN
        </h2>
        <div class="w-28 h-1.5 bg-[#f5c02b] rounded-full mb-8" data-aos="zoom-in-right" data-aos-duration="700"></div>
        
        <div class="text-center mt-16 mb-20" data-aos="fade-up" data-aos-duration="600">
            <h2 class="text-2xl font-black text-black tracking-wide mb-2">
                KOMPETENSI KEAHLIAN
            </h2>
            <p class="text-base md:text-lg text-slate-500 font-medium max-w-2xl mx-auto leading-relaxed mb-4">
                Pilih passionmu dan jadilah ahli di bidang yang kamu impikan.
            </p>
            <div class="w-20 h-1.5 bg-[#f5c02b] mx-auto rounded-full"></div>
        </div>
    </div>
</section>

<section class="pb-24 bg-white">
    <div class="w-full mx-auto px-6 md:px-12 lg:px-20">
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 w-full mx-auto">

            <?php 
            $programs = [
                [
                    'title' => 'TEKNIK KOMPUTER & JARINGAN', 
                    'desc' => 'Mencetak lulusan yang kompeten dalam membangun infrastruktur jaringan global dan keamanan sistem informasi.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" 
                    stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>', 
                    'url' => 'teknik-komputer-jaringan'
                ],
                [
                    'title' => 'TEKNIK PERMESINAN', 
                    'desc' => 'Mencetak lulusan yang kompeten di bidang teknik permesinan dengan standar industri modern.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:rotate-45" fill="none" 
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543 0.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3" stroke-linecap="round" stroke-linejoin="round"></circle></svg>', 
                    'url' => 'teknik-permesinan'
                ],
                [
                    'title' => 'TEKNIK INSTALASI TENAGA LISTRIK', 
                    'desc' => 'Mencetak lulusan yang terampil dalam instalasi kelistrikan industri dan penguasaan teknologi otomasi.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:scale-125" fill="none" 
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>', 
                    'url' => 'teknik-instalasi-tenaga-listrik'
                ],
                [
                    'title' => 'TEKNIK KONSTRUKSI & PERUMAHAN', 
                    'desc' => 'Fokus pada infrastruktur IT, keamanan siber, administrasi sistem, dan pemeliharaan jaringan komputer.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:-translate-y-1" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>', 
                    'url' => 'teknik-konstruksi-dan-perumahan'
                ],
                [
                    'title' => 'DESAIN PEMODELAN & INFORMASI BANGUNAN', 
                    'desc' => 'Mencetak lulusan yang ahli dalam perancangan arsitektur dan pemodelan konstruksi berbasis teknologi digital.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:scale-105" fill="none" stroke="currentColor" 
                    stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>', 
                    'url' => 'desain-permodelan-dan-informasi-bangunan'
                ],
                [
                    'title' => 'REKAYASA PERANGKAT LUNAK', 
                    'desc' => 'Mencetak lulusan yang kreatif dan inovatif dalam pengembangan aplikasi serta solusi perangkat lunak masa depan.', 
                    'svg' => '<svg class="w-12 h-12 text-black transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" 
                    stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>', 
                    'url' => 'rekayasa-perangkat-lunak'
                ]
            ];

            $delay = 100; 
            foreach($programs as $p) : ?>
            
            <div class="group flex flex-col items-center p-8 bg-white rounded-[40px] border border-slate-300 shadow-sm min-h-[420px] text-center justify-between transition-all duration-300 hover:shadow-2xl hover:shadow-amber-100 hover:border-[#f5c02b] hover:-translate-y-2"
                 data-aos="fade-up" 
                 data-aos-delay="<?= $delay; ?>"
                 data-aos-duration="600">
                
                <div class="w-24 h-24 bg-white border border-slate-200 rounded-full flex items-center justify-center shadow-sm mb-6 transition-all duration-300 group-hover:shadow-md group-hover:border-amber-300">
                    <?= $p['svg'] ?>
                </div>

                <div class="flex-grow flex flex-col items-center">
                    <h3 class="text-sm font-extrabold text-black tracking-wide mb-3 max-w-[240px] transition-colors duration-300 group-hover:text-[#e0ad22]">
                        <?= $p['title'] ?>
                    </h3>
                    <p class="text-[13px] text-slate-600 leading-relaxed max-w-[280px]">
                        <?= $p['desc'] ?>
                    </p>
                </div>
                
                <a href="<?= base_url('program-keahlian/'.$p['url']) ?>" 
                   class="mt-6 inline-flex items-center justify-center px-10 py-2.5 bg-[#f5c02b] text-white font-bold text-sm rounded-full shadow-sm hover:bg-[#e0ad22] transition-all duration-300 transform group-hover:scale-105">
                    Jelajahi <span class="ml-1 transition-transform duration-300 group-hover:translate-x-1">➔</span>
                </a>
            </div>

            <?php 
            $delay += 100; 
            endforeach; ?>

        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        offset: 80
    });
</script>