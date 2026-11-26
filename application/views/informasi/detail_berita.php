<main class="w-full px-4 md:px-16 lg:px-24 py-10 bg-slate-50/30 font-sans antialiased">
  
  <div class="mb-6">
    <a href="<?= base_url('informasi/berita'); ?>" class="group inline-flex items-center gap-2 bg-[#e2e8f0] hover:bg-[#15803d] text-slate-700 hover:text-white text-xs font-semibold px-4 py-1.5 rounded-full transition-all duration-300 shadow-sm">
      <span class="transform group-hover:-translate-x-0.5 transition-transform duration-300">←</span> 
      <span>kembali</span>
    </a>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <div class="lg:col-span-8">
      
      <h1 class="text-3xl md:text-4xl font-extrabold text-[#0f2d4a] leading-tight mb-6 tracking-tight">
        <?= $judul; ?>
      </h1>

      <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-6 border-b border-slate-200/60">
        <div class="flex items-center gap-3">
          <img src="<?= base_url('assets/img/icon.png'); ?>" alt="Logo Sekolah" class="w-10 h-10 object-contain rounded-full shadow-sm">
          <div>
            <h4 class="text-xs font-bold text-slate-800 leading-snug">Red.Eko Wid</h4>
            <p class="text-[11px] text-slate-400 font-medium">School Editorial Team</p>
          </div>
          
          <div class="flex items-center gap-3 text-xs text-slate-400 ml-4 border-l border-slate-200 pl-4">
            <span class="flex items-center gap-1.5">
              <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
              <?= $date; ?>
            </span>
            <span class="flex items-center gap-1.5">
              <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
              4 min read
            </span>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button type="button" class="w-8 h-8 flex items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 hover:text-[#115e59] hover:bg-teal-50 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904M14.25 9h2.25M5.904 18.5c.007.135.011.27.011.405A2.25 2.25 0 0 1 3.664 21H2.25A2.25 2.25 0 0 1 0 18.75v-6A2.25 2.25 0 0 1 2.25 10.5h1.414a2.25 2.25 0 0 1 2.24 2.584c-.031.222-.047.447-.047.674v4.742Z" /></svg>
          </button>
          <button type="button" class="w-8 h-8 flex items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 hover:text-[#115e59] hover:bg-teal-50 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" /></svg>
          </button>
        </div>
      </div>

      <div class="w-full rounded-2xl overflow-hidden aspect-[16/9] bg-slate-100 mb-8 border border-slate-200/40 shadow-sm">
        <img src="<?= base_url($gambar); ?>" class="w-full h-full object-cover" alt="<?= $judul; ?>">
      </div>

      <div class="prose max-w-none text-slate-600 text-[14px] leading-relaxed space-y-6 mb-12 text-justify">
        <?= $teks; ?>
      </div>

      <div class="pt-4">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-lg font-bold text-slate-900 tracking-tight">MoreArticle</h2>
          
          <a href="<?= base_url('informasi/berita'); ?>" class="bg-[#11532e] hover:bg-[#166534] text-white text-xs font-medium px-4 py-1.5 rounded-full transition-all duration-300 flex items-center gap-1.5 shadow-sm">
            <span>View All</span>
            <span class="text-[10px] font-bold opacity-90">&gt;</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
          
          <?php 
          if (!isset($more_articles) || empty($more_articles)) {
              $more_articles = [
                  [
                      'id' => 1,
                      'slug' => 'ramadhan-penuh-berkah-smk-muhammadiyah-1-klaten-utara-salurkan-zakat-3-ton-beras-kepada-masyarakat',
                      'judul' => 'Ramadhan Penuh Berkah, SMK Muhammadiyah 1 Klaten Utara...',
                      'gambar' => 'assets/img/berita1.png',
                      'date' => '12 Mar 2026'
                  ],
                  [
                      'id' => 2,
                      'slug' => 'pondok-ramadhan-smk-muhammadiyah-1-klaten-utara-1447-h-menumbuhkan-kesadaran-beribadah',
                      'judul' => 'Siap Bersaing di Tingkat Nasional, SMK Muhammadiyah 1 Klaten...',
                      'gambar' => 'assets/img/berita2.png',
                      'date' => '10 Feb 2026'
                  ],
                  [
                      'id' => 3,
                      'slug' => 'makrab-hizbul-wathan-sebagai-wadah-pembinaan-mental-dan-karakter-siswa',
                      'judul' => 'Makrab Hizbul Wathan sebagai Wadah Pembinaan Mental dan...',
                      'gambar' => 'assets/img/berita3.png',
                      'date' => '09 Feb 2026'
                  ]
              ];
          }

          foreach ($more_articles as $row): 
              $link_berita = base_url('informasi/berita/' . ($row['slug'] ?? $row['id']));
          ?>
              <a href="<?= $link_berita; ?>" class="group bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-all duration-300">
                <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                  <img src="<?= base_url($row['gambar']); ?>" class="w-full h-full object-cover group-hover:scale-101 transition duration-500" alt="<?= $row['judul']; ?>">
                  <span class="absolute top-3 left-3 bg-white text-[9px] font-bold text-slate-800 uppercase px-2 py-0.5 rounded border border-slate-100 shadow-sm">NEWS</span>
                </div>
                <div class="p-4 flex-grow flex flex-col justify-between">
                  <h4 class="text-xs font-bold text-slate-800 line-clamp-2 group-hover:text-[#11532e] transition-colors duration-200 leading-snug">
                    <?= $row['judul']; ?>
                  </h4>
                  <span class="text-[10px] text-slate-400 mt-4 block font-medium">
                    <?= $row['date']; ?>
                  </span>
                </div>
              </a>
          <?php endforeach; ?>

        </div>
      </div>

    </div>

    <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
      
      <div class="bg-white rounded-2xl border border-slate-200/60 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-[#0f2d4a] mb-4 pb-1">Table of Contents</h3>
        <ul class="space-y-3">
          <li class="flex items-center gap-3">
            <span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-600">1</span>
            <span class="text-xs font-medium text-slate-500 hover:text-[#11532e] hover:underline cursor-pointer">Pendahuluan</span>
          </li>
        </ul>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200/60 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-[#0f2d4a] mb-4 pb-1">Recommended Topics</h3>
        <div class="flex flex-wrap gap-2">
          <a href="#" class="px-3 py-1 bg-slate-100 hover:bg-[#11532e] hover:text-white rounded-full text-xs font-medium text-slate-600 transition-all">Kegiatan</a>
          <a href="#" class="px-3 py-1 bg-slate-100 hover:bg-[#11532e] hover:text-white rounded-full text-xs font-medium text-slate-600 transition-all">Pendidikan</a>
          <a href="#" class="px-3 py-1 bg-slate-100 hover:bg-[#11532e] hover:text-white rounded-full text-xs font-medium text-slate-600 transition-all">Prestasi</a>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200/60 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-[#0f2d4a] mb-4 pb-1">Recent Posts</h3>
        <div class="space-y-4">
          
          <?php foreach ($more_articles as $recent):
              $link_recent = base_url('informasi/berita/' . ($recent['slug'] ?? $recent['id']));
          ?>
              <div class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                <a href="<?= $link_recent; ?>" class="text-xs font-bold text-slate-800 hover:text-[#11532e] transition-colors line-clamp-2 leading-snug">
                  <?= $recent['judul']; ?>
                </a>
                <span class="text-[10px] text-slate-400 block mt-1.5 font-medium"><?= $recent['date']; ?></span>
              </div>
          <?php endforeach; ?>

        </div>
      </div>

    </div>

  </div>
</main>