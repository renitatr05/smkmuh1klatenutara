<?php
$activeCategory  = $this->input->get('category') ?? 'All';
$currentPage     = max(1, (int) ($this->input->get('page') ?? 1));
$articlesPerPage = 7;

$articles = $articles ?? [];

usort($articles, function ($a, $b) {
	return strtotime($b['date']) - strtotime($a['date']);
});

$filtered = $activeCategory === 'All'
	? $articles
	: array_filter(
		$articles,
		fn($a) =>
		isset($a['category']) && $a['category'] === $activeCategory
	);

$totalPages = max(1, ceil(count($filtered) / $articlesPerPage));
$offset     = ($currentPage - 1) * $articlesPerPage;
$paginated  = array_slice($filtered, $offset, $articlesPerPage);
?>

<section class="pb-16 bg-gray-light">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">
		<div class="flex flex-col lg:flex-row gap-8">

			<!-- ================= MAIN ================= -->
			<div class="flex-1">

				<div class="flex items-center justify-between mb-6">
					<h2 class="text-2xl md:text-3xl font-bold text-[#1F2937]">
						Berita Terbaru
					</h2>
				</div>

				<!-- Articles -->
				<div class="space-y-4">
					<?php foreach ($paginated as $article): ?>

						<div id="berita-<?= $article['id'] ?>">

							<?php
							// Tentukan link tujuan tanpa mengubah data
							if ($article['id'] == 1) {
								$link = base_url('profil-sekolah/identitas-sekolah');
							} elseif ($article['id'] == 2) {
								$link = base_url('profil-sekolah/visi-misi');
							} else {
								$link = base_url('berita/' . $article['id']);
							}
							?>

						<a href="<?= $link ?>" class="block">
					<?php $this->load->view('components/article_card', ['article' => $article]); ?>
						</a>
						</div>
					<?php endforeach; ?>
				</div>


				<!-- Pagination -->
				<?php if ($totalPages > 1): ?>
					<div class="mt-8 flex flex-wrap items-center justify-center gap-2">

						<a href="?category=<?= $activeCategory ?>&page=<?= max(1, $currentPage - 1) ?>"
							class="px-3 py-1 border rounded <?= $currentPage == 1 ? 'opacity-40 pointer-events-none' : '' ?>">
							Prev
						</a>

						<?php for ($i = 1; $i <= $totalPages; $i++): ?>
							<a href="?category=<?= $activeCategory ?>&page=<?= $i ?>"
								class="px-3 py-1 border rounded"
								style="<?= $currentPage == $i
											? 'background-color:#FBBF24;color:#ffffff;border-color:#FBBF24;'
											: '' ?>">
								<?= $i ?>
							</a>
						<?php endfor; ?>


						<a href="?category=<?= $activeCategory ?>&page=<?= min($totalPages, $currentPage + 1) ?>"
							class="px-3 py-1 border rounded <?= $currentPage == $totalPages ? 'opacity-40 pointer-events-none' : '' ?>">
							Next
						</a>

					</div>
				<?php endif; ?>

			</div>

			<!-- ================= SIDEBAR ================= -->
			<aside class="block lg:w-80 space-y-6">

				<!-- Topics -->
				<div class="bg-card rounded-lg border border-border p-6">
					<h3 class="text-lg font-semibold text-[#1F2937] mb-4">
						Topik
					</h3>

					<div class="space-y-3">
						<?php foreach ($topics as $topic): ?>
							<a href="#"
								class="flex items-center justify-between p-3 rounded-md hover:bg-gray-100 transition-colors group">

								<div class="flex items-center gap-3">
									<i data-lucide="<?= strtolower($topic['icon']) ?>"
										class="h-4 w-4 text-primary"></i>

									<span class="text-sm font-medium text-[#1F2937] group-hover:text-[#2F3E46] transition-colors">
										<?= $topic['name'] ?>
									</span>
								</div>

								<span class="text-xs bg-secondary px-2 py-1 rounded">
									<?php
									$count = count(array_filter($articles, function ($a) use ($topic, $topics) {
										$articleTopic = $a['topic'] ?? '';

										// ambil semua nama topic dari config
										$topicNames = array_map(fn($t) => $t['name'], $topics);

										if ($topic['name'] === 'Others') {
											return $articleTopic === 'Others' || !in_array($articleTopic, $topicNames);
										}

										// selain Others → normal
										return $articleTopic === $topic['name'];
									}));
									?>

									<?= $count ?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Recent -->
				<div class="bg-card rounded-lg border border-border p-6">
					<h3 class="text-lg font-semibold text-[#1F2937] mb-4">
						Postingan Terbaru
					</h3>

					<div class="space-y-4">
						<?php foreach (array_slice($articles, 0, 3) as $post): ?>
							<a href="<?= base_url('berita/' . $post['id']) ?>" class="block group p-3 rounded-md border border-border hover:bg-gray-100 transition-colors group">
								<h4 class="text-sm font-medium text-[#1F2937] group-hover:text-[#2F3E46] transition-colors line-clamp-2">
									<?= $post['title'] ?>
								</h4>

								<p class="text-xs text-muted-foreground mt-1 flex items-center gap-1">
									<i data-lucide="calendar" class="h-3 w-3"></i>
									<?= dateDiffer($post['date'], true) ?> hari yang lalu
								</p>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Events -->
				<div class="rounded-lg p-6" style="background-color:#14532D;">
					<h3 class="text-lg font-semibold text-primary-foreground mb-4">
						Acara yang akan datang
					</h3>

					<div class="space-y-4">
						<?php if (!empty($upcomingEvents)): ?>
							<?php foreach ($upcomingEvents as $event): ?>
								<div class="flex items-start gap-3 pb-4 border-b border-primary-foreground/20 last:border-0 last:pb-0">

									<div class="flex-shrink-0 w-10 h-10 bg-primary-foreground/10 rounded-md flex items-center justify-center">
										<i data-lucide="calendar" class="h-4 w-4 text-gold"></i>
									</div>

									<div>
										<h4 class="text-sm font-medium text-primary-foreground">
											<?= $event['title'] ?>
										</h4>

										<p class="text-xs text-primary-foreground/70 mt-1">
											<?= dateDiffer($event['date'], false) ?>
										</p>
									</div>

								</div>
							<?php endforeach; ?>
						<?php else: ?>
							<p class="text-primary-foreground">
								Tidak ada acara yang akan datang.
							</p>
						<?php endif; ?>
					</div>
				</div>

				<!-- =================== KOMENTAR TERBARU =================== -->
				<div class="bg-card rounded-lg border border-border p-6 mt-6">
					<h3 class="text-lg font-semibold text-[#1F2937] mb-4">
						Komentar Terbaru
					</h3>

					<div class="space-y-3">
						<!-- Dummy komentar -->
						<?php
						$dummyComments = [
							['name' => 'Andi Pratama', 'comment' => 'Ini postingan sangat bermanfaat, terima kasih atas informasinya!', 'post' => 'Ramadhan Penuh Berkah, SMK Muhammadiyah 1 Klaten Utara Salurkan Zakat 3 Ton Beras kepada Masyarakat', 'url' => 'http://localhost/smkmuhammadiyah1klaten/berita/10'],
							['name' => 'Siti Aminah', 'comment' => 'Sangat membantu, saya akan segera mendaftar untuk kegiatan berikutnya.', 'post' => 'Siap Bersaing di Tingkat Nasional, SMK Muhammadiyah 1 Klaten Utara Berangkatkan 5 Siswa ke OlympicAD VIII', 'url' => 'http://localhost/smkmuhammadiyah1klaten/berita/13'],
							['name' => 'Budi Santoso', 'comment' => 'Informasinya jelas dan mudah dipahami, terima kasih!', 'post' => 'Siap Kuliah! SMK Muhammadiyah 1 Klaten Utara Dampingi Siswa Hadapi SNBP–SNBT 2026', 'url' => 'http://localhost/smkmuhammadiyah1klaten/berita/15']
						];
						?>

						<?php foreach ($dummyComments as $c):
							// Ambil inisial dari nama
							$initials = implode('', array_map(fn($n) => strtoupper($n[0]), explode(' ', $c['name'])));
						?>
							<div class="flex items-start gap-3 p-3 border border-border rounded-md hover:bg-gray-100 transition-colors">
								<!-- Avatar -->
								<div class="flex-shrink-0 w-8 h-8 rounded-full text-white flex items-center justify-center font-semibold" style="background-color: #14532D;">
    								<?= $initials ?>
						</div>

								<div class="flex-1">
									<p class="text-sm font-medium text-[#1F2937]"><?= $c['name'] ?></p>
									<p class="text-xs text-muted-foreground mt-1 line-clamp-2"><?= $c['comment'] ?></p>
									<p class="text-xs text-muted-foreground mt-1 italic">
										di <a href="<?= $c['url'] ?>" class="text-blue-600 hover:underline" target="_blank"><?= $c['post'] ?></a>
									</p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- =================== PENITIPAN SISWA BARU 2025/2026 =================== -->
				<div class="bg-card rounded-lg border border-border p-6 mt-6">
					<h3 class="text-lg font-semibold text-[#1F2937] mb-4">
						Penitipan Siswa Baru 2025/2026
					</h3>

					<p class="text-sm text-[#1F2937] mb-3 text-justify">
						Penitipan Siswa Baru tahun ajaran 2025/2026 Musaka sudah dibuka, silahkan untuk inden nama dengan melakukan pendaftaran
					</p>

					<p class="text-sm text-[#1F2937] mb-2 font-semibold">OFFLINE :</p>
					<p class="text-xs text-muted-foreground mb-3">
						Langsung datang ke sekolah setiap hari kerja pukul 08.00 – 12.00
					</p>

					<p class="text-sm text-[#1F2937] mb-2 font-semibold">ONLINE :</p>
					<p class="text-xs text-muted-foreground mb-3">
						24 Jam klik <a href="http://www.ppdb.smkmuh1kltu.sch.id/" target="_blank" class="text-blue-600 hover:underline">DISINI</a>
					</p>

					<p class="text-xs text-muted-foreground italic">
						(Setiap calon siswa wajib datang ke sekolah untuk tes fisik)
					</p>
				</div>

			</aside>
		</div>
	</div>
</section>