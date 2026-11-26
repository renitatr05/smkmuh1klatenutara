<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita - SMK Muhammadiyah 1 Klaten Utara</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <style>
    body { font-family: 'Poppins', sans-serif; background: #ffffff; color: #1e293b; overflow-x: hidden; }
    
    html:not(.no-js) [data-aos] {
        transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .reveal-text-up {
        animation: revealUp 1.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes revealUp {
        0% { transform: translateY(40px); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }

    .orange-line-grow {
        width: 140px; height: 5px; background-color: #f5c02b; border-radius: 9999px; margin: 16px 0;
        transform-origin: left;
        animation: lineGrowRight 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        animation-delay: 0.2s;
        opacity: 0;
    }

    @keyframes lineGrowRight {
        0% { transform: scaleX(0); opacity: 0; }
        100% { transform: scaleX(1); opacity: 1; }
    }

    /* Hover Card Link Utuh */
    .news-card { 
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); 
        display: flex;
        flex-direction: column;
        cursor: pointer;
    }
    .news-card:hover { 
        transform: translateY(-6px); 
        box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.05);
        border-color: #e2e8f0;
    }
    
    .img-wrapper { position: relative; overflow: hidden; border-radius: 0.75rem; }
    .news-card:hover img { transform: scale(1.04); }
    img { transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1); }

    .page { display: none; opacity: 0; }
    .page.active { display: flex; flex-direction: column; gap: 5rem; opacity: 1; }

    .filter-btn { transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); border: 1px solid #e2e8f0; }
    .filter-btn.active { background-color: #009664; color: white; border-color: #009664; box-shadow: 0 4px 12px rgba(0, 150, 100, 0.15); }
    
    .pagination-btn { transition: all 0.2s ease; }
    .pagination-btn.active { background: #f5c02b; color: white; border-color: #f5c02b; }
  </style>
</head>
<body>

<header class="py-12 bg-white border-b border-slate-50 overflow-hidden">
  <div class="w-full px-6 md:px-16 lg:px-24 text-left">
    <p class="text-slate-400 tracking-[0.2em] text-xs font-bold uppercase opacity-0" 
    style="animation: revealUp 1.1s ease forwards;">
      SMK MUHAMMADIYAH 1 KLATEN UTARA
    </p>
    
    <h1 class="reveal-text-up text-2xl md:text-[28pt] font-black text-black
     mt-1 tracking-tight uppercase leading-none">
      BERITA SEKOLAH
    </h1>
    
    <div class="orange-line-grow"></div>
    <p class="text-slate-600 text-[16px] md:text-lg font-medium leading-relaxed max-w-4xl opacity-0"
     style="animation:
    revealUp 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; animation-delay: 0.15s;">
      Kumpulan berita terbaru, prestasi gemilang, dan agenda kegiatan sekolah kami.
    </p>
  </div>
</header>

<section class="py-16 bg-slate-50/50">
  <div class="w-full px-6 md:px-16 lg:px-24">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-16 pb-6 border-b border-slate-200 overflow-hidden">
      <input type="text" id="searchInput" placeholder="Cari berita..." class="w-full md:w-80 px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-[#009664] focus:ring-2 focus:ring-green-500/10 transition-all text-sm bg-white" data-aos="fade-up" data-aos-duration="1200">
      
      <div class="flex flex-wrap gap-2" data-aos="fade-up" data-aos-duration="1200">
        <button class="filter-btn active px-5 py-2 rounded-lg text-xs font-bold text-slate-700 uppercase tracking-wider bg-white" data-filter="semua">All</button>
        <button class="filter-btn px-5 py-2 rounded-lg text-xs font-bold text-slate-700 uppercase tracking-wider bg-white" data-filter="kegiatan">Newest</button>
        <button class="filter-btn px-5 py-2 rounded-lg text-xs font-bold text-slate-700 uppercase tracking-wider bg-white" data-filter="prestasi">Prestasi</button>
        <button class="filter-btn px-5 py-2 rounded-lg text-xs font-bold text-slate-700 uppercase tracking-wider bg-white" data-filter="pengumuman">Pengumuman</button>
        <button class="filter-btn px-5 py-2 rounded-lg text-xs font-bold text-slate-700 uppercase tracking-wider bg-white" data-filter="agenda">Agenda</button>
      </div>
    </div>

    <div id="newsContainer" class="w-full overflow-hidden">
      
      <div class="page active" id="page-1">
        
        <a href="<?= base_url('informasi/detail_berita/1'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="kegiatan" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita1.png'); ?>" class="w-full h-full object-cover" alt="Zakat Beras">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">12</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mar 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Ramadhan Penuh Berkah, SMK Muhammadiyah 1 Klaten Utara Salurkan Zakat 3 Ton Beras Kepada Masyarakat
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            SMK Muhammadiyah 1 Klaten Utara pada Ramadhan 1447 H / 2026 M menyalurkan zakat sekitar 3 ton beras yang berasal dari siswa sebagai bagian dari pembelajaran ibadah dan kepedulian sosial...
          </p>
          <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

        <a href="<?= base_url('informasi/detail_berita/2'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="kegiatan" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita2.png'); ?>" class="w-full h-full object-cover" alt="Pondok Ramadhan">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">12</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mar 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Pondok Ramadhan SMK Muhammadiyah 1 Klaten Utara 1447 H : Menumbuhkan Kesadaran Beribadah dalam Semangat Fastabiqul Khairat
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            Tidak dapat dipungkiri saat bulan Ramadhan tiba, ia selalu menjadi momen yang sangat spesial bagi umat Islam....          </p>
          <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

        <a href="<?= base_url('informasi/detail_berita/3'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="kegiatan" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita3.png'); ?>" class="w-full h-full object-cover" alt="Pondok Ramadhan Karakter">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">28</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mar 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Pondok Ramadhan 1447 H di SMK Muhammadiyah 1 Klaten Utara: Menumbuhkan Generasi Emas Melalui Pendidikan Karakter oleh Ustadzah Linda Rahmawati S.Pd
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            Membangun generasi emas dengan pendekatan pendidikan karakter yang disampaikan oleh Ustadzah Linda Rahmawati, S.Pd....
          </p>
          <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

        <a href="<?= base_url('informasi/detail_berita/4'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="prestasi" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita4.png'); ?>" class="w-full h-full object-cover" alt="Olympiad">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">15</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Apr 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Siap Bersaing di Tingkat Nasional, SMK Muhammadiyah 1 Klaten Utara Berangkatkan Siswa ke Olympicad VIII
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            SMK Muhammadiyah 1 Klaten Utara mengirimkan lima siswa terbaik untuk mengikuti OlympicAD VIII tingkat nasional di Makassar.
          </p> <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

      </div>

      <div class="page" id="page-2">
        
        <a href="<?= base_url('informasi/detail_berita/5'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="agenda" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita5.png'); ?>" class="w-full h-full object-cover" alt="HW">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">02</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mei 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Makrab Hizbul Wathan sebagai Wadah Pembinaan Mental dan Spiritual            </h2>
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            Makrab Hizbul Wathan menjadi sarana mempererat silaturahmi dan membangun solidaritas antar anggota.
          </p> <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

        <a href="<?= base_url('informasi/detail_berita/6'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="kegiatan" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita7.png'); ?>" class="w-full h-full object-cover" alt="Senam Lantai">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">09</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mei 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Gerakan Edukatif, Senam Lantai Warnai Pembelajaran Olahraga
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
          Siswa mengikuti praktik senam lantai dengan penuh antusias. Kegiatan ini melatih keberanian, disiplin, dan....
          </p>
          <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

        <a href="<?= base_url('informasi/detail_berita/7'); ?>" class="news-card group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm" data-category="pengumuman" data-aos="fade-up" data-aos-duration="1400">
          <div class="img-wrapper bg-slate-100 aspect-[21/9] w-full block">
            <img src="<?= base_url('assets/img/berita6.png'); ?>" class="w-full h-full object-cover" alt="SNBP">
            <div class="absolute bottom-4 left-4 bg-[#164e33] text-white py-1.5 px-4 rounded-lg text-center shadow-lg">
              <span class="text-2xl font-bold block leading-tight">12</span>
              <span class="text-[10px] tracking-wide block uppercase font-medium border-t border-white/20 mt-0.5 pt-0.5">Mar 26</span>
            </div>
          </div>
          <h2 class="text-xl md:text-3xl font-black text-black mt-6 mb-3 group-hover:text-[#009664] transition-colors leading-snug">
            Siap Kuliah! SMK Muhammadiyah 1 Klaten Utara Dampingi Siswa Hadapi SNBP–SNBT 2026
          </h2>
          <p class="text-slate-500 text-[14px] md:text-[16px] leading-relaxed mb-4 text-justify">
            Sekolah menyelenggarakan sosialisasi SNBP dan SNBT untuk siswa kelas XII. Kegiatan ini memberikan pemahaman tentang....
          </p> <div class="flex items-center text-xs text-slate-400 gap-1 mb-4"><span>👤 Admin Sekolah</span></div>
          <div class="text-xs font-bold text-black group-hover:text-[#009664] flex items-center gap-1 uppercase tracking-wider w-fit transition-colors">
            Selengkapnya <span class="text-sm">▼</span>
          </div>
        </a>

      </div>

    </div>

    <div id="paginationControls" class="mt-20 flex justify-center border-t border-slate-200 pt-8" data-aos="fade-up" data-aos-duration="1200">
      <div class="flex gap-2">
        <button class="pagination-btn active w-12 h-12 flex items-center justify-center rounded-xl border border-slate-200 font-bold text-sm bg-white" onclick="showPage(0)">1</button>
        <button class="pagination-btn w-12 h-12 flex items-center justify-center rounded-xl border border-slate-200 font-bold text-sm bg-white" onclick="showPage(1)">2</button>
        <button id="nextBtn" class="px-5 h-12 flex items-center justify-center rounded-xl border border-slate-200 font-bold text-xs text-slate-700 uppercase tracking-wider bg-white hover:bg-slate-50 transition-all">Next</button>
      </div>
    </div>

  </div>
</section>

<script>
  AOS.init({ 
    duration: 1400, 
    once: true,
    offset: 50,
    easing: 'cubic-bezier(0.16, 1, 0.3, 1)'
  });

  const pages = document.querySelectorAll('.page');
  const pageButtons = document.querySelectorAll('.pagination-btn');
  const nextBtn = document.getElementById('nextBtn');
  const filterBtns = document.querySelectorAll('.filter-btn');
  const newsCards = document.querySelectorAll('.news-card');
  const paginationWrapper = document.getElementById('paginationControls');

  let currentPage = 0;

  function refreshAOSInView() {
    newsCards.forEach(card => {
      card.classList.remove('aos-animate');
      setTimeout(() => {
        card.classList.add('aos-animate');
      }, 50);
    });
  }

  function showPage(index) {
    if(index >= pages.length || index < 0) return;
    
    pages.forEach(p => { p.classList.remove('active'); p.style.display = 'none'; });
    pageButtons.forEach(b => b.classList.remove('active'));

    pages[index].style.display = 'flex';
    setTimeout(() => {
      pages[index].classList.add('active');
      refreshAOSInView();
    }, 10);
    
    if(pageButtons[index]) pageButtons[index].classList.add('active');
    
    currentPage = index;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  if(nextBtn) {
    nextBtn.addEventListener('click', () => { 
      let nextPos = currentPage + 1;
      if(nextPos < pages.length) {
        showPage(nextPos);
      } else {
        showPage(0);
      }
    });
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;

      if (filter === 'semua') {
        if(paginationWrapper) paginationWrapper.style.display = 'flex';
        showPage(0);
        newsCards.forEach(card => card.style.display = 'flex');
      } else {
        if(paginationWrapper) paginationWrapper.style.display = 'none';
        pages.forEach(p => { p.classList.add('active'); p.style.display = 'flex'; });
        newsCards.forEach(card => {
          card.style.display = (card.dataset.category === filter) ? 'flex' : 'none';
        });
        refreshAOSInView();
      }
    });
  });
</script>

</body>
</html>