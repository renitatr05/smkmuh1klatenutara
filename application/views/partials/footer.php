<?php
$quickLinks = [
	['label' => 'BERANDA', 'href' => base_url()],
	['label' => 'PROFIL SEKOLAH', 'href' => base_url('profil-sekolah')],
	['label' => 'ISMUBA', 'href' => base_url('ismuba')],
	['label' => 'BKK', 'href' => base_url('bkk')],
	['label' => 'INFORMASI & MEDIA', 'href' => base_url('informasi/berita')],
	['label' => 'KESISWAAN', 'href' => base_url('kesiswaan')],
	['label' => 'PPDB 25/26', 'href' => 'https://ppdbmusaka.com/', 'external' => true],
];

$programs = [
	['label' => 'Teknik Komputer Jaringan', 'href' => base_url('program-keahlian/teknik-komputer-jaringan')],
	['label' => 'Teknik Permesinan', 'href' => base_url('program-keahlian/teknik-permesinan')],
	['label' => 'Teknik Instalasi Tenaga Listrik', 'href' => base_url('program-keahlian/teknik-instalasi-tenaga-listrik')],
	['label' => 'Teknik Konstruksi dan Perumahan', 'href' => base_url('program-keahlian/teknik-konstruksi-dan-perumahan')],
	['label' => 'Desain Permodelan dan Informasi Bangunan', 'href' => base_url('program-keahlian/desain-permodelan-dan-informasi-bangunan')],
	['label' => 'Rekayasa Perangkat Lunak', 'href' => base_url('program-keahlian/rekayasa-perangkat-lunak')],
];

$socialLinks = [
	[
		'label' => 'Facebook',
		'href' => 'https://facebook.com/musaka71'
	],
	[
		'label' => 'Email',
		'href' => 'mailto:info@smkmuh1kltu.sch.id'
	],
	[
		'label' => 'Website',
		'href' => 'https://smkmuh1kltu.sch.id/feed/'
	],
	[
		'label' => 'WhatsApp',
		'href' => 'https://wa.me/6281329656299?text=Assalamu%27alaikum%20warahmatullahi%20wabarakatuh'
	],
	[
		'label' => 'Youtube',
		'href' => 'https://www.youtube.com/channel/UCu93uEcWDEOf4YL-b-swm2A'
	],
];

$youtubeLinks = [
	'https://www.youtube.com/embed/SyDGC6cuv0w?si=6wdccd1aYzfFYvn5',
	'https://www.youtube.com/embed/IIXLaccjCr8',
	'https://www.youtube.com/embed/4qDht08QaC0',
];
?>

<?php
$jsonPath = APPPATH . 'data/articles.json';

$latestNews = [];

if (is_readable($jsonPath)) {
	$json = file_get_contents($jsonPath);
	$articles = json_decode($json, true);

	if (!empty($articles) && is_array($articles)) {

		// SORT terbaru
		usort($articles, function ($a, $b) {
			return strtotime($b['date'] ?? '') - strtotime($a['date'] ?? '');
		});

		// AMBIL 3
		$latestNews = array_slice($articles, 0, 3);
	}
}
?>

<footer class="text-white bg-[#14532D]">

	<div class="max-w-7xl mx-auto px-6 lg:px-8 py-14">

		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">

			<div class="lg:col-span-4">
				<div class="flex items-center gap-3 mb-4">
					<img src="<?= base_url('assets/img/icon.png') ?>"
						class="h-12 w-12 object-contain">

					<div>
						<h3 class="text-base font-bold leading-tight">
							SMK Muhammadiyah 1 Klaten Utara
						</h3>
						<p class="text-xs text-white/70">Ismuba</p>
					</div>
				</div>

				<p class="text-sm text-white/70 leading-relaxed mb-4">
					Mencetak kader yang beriman, cerdas, dan siap kerja.
				</p>

				<!-- 🔥 IDENTITAS TAMBAHAN -->
				<div class="text-xs text-white/60 space-y-1 leading-relaxed">
					<p><strong>NPSN:</strong> 20309531</p>
					<p>Jl. Ki Ageng Pengging 40</p>
					<p>Kec. Klaten Utara</p>
					<p>Kab. Klaten</p>
					<p>Prov. Jawa Tengah</p>
					<p>Kode Pos 57434</p>
				</div>
			</div>

			<!-- 2. MENU -->
			<div class="lg:col-span-2">
				<h4 class="text-base font-semibold mb-4">Menu</h4>
				<ul class="space-y-2">
					<?php foreach ($quickLinks as $q): ?>
						<li>
							<a href="<?= $q['href'] ?>"
								<?= !empty($q['external']) ? 'target="_blank"' : '' ?>
								class="text-sm text-white/70 hover:text-white transition">
								<?= $q['label'] ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<!-- 3. PROGRAM -->
			<div class="lg:col-span-3">
				<h4 class="text-base font-semibold mb-4">Program</h4>
				<ul class="space-y-2">
					<?php foreach ($programs as $p): ?>
						<li>
							<a href="<?= $p['href'] ?>"
								class="text-sm text-white/70 hover:text-white transition">
								<?= $p['label'] ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<!-- 4. KONTAK (FIXED STRUCTURE) -->
			<div class="lg:col-span-3">
				<h4 class="text-base font-semibold mb-4">Kontak</h4>

				<div class="space-y-4 text-sm text-white/70">

					<!-- ALAMAT -->
					<div class="flex items-start gap-3">
						<i data-lucide="map-pin" class="w-4 h-4 mt-1"></i>
						<span>
							Jl. Ki Ageng Pengging No.40, Klaten Utara
						</span>
					</div>

					<!-- TELEPON -->
					<div class="flex items-center gap-3">
						<i data-lucide="phone" class="w-4 h-4"></i>
						<span>+62 (272) 321935</span>
					</div>

					<!-- SOCIAL -->
					<div>
						<p class="text-xs mb-2 text-white/50">Media Sosial</p>

						<div class="flex gap-3">
							<?php foreach ($socialLinks as $s): ?>
								<?php
								$icon = '';
								switch (strtolower($s['label'])) {
									case 'facebook':
										$icon = 'bi-facebook';
										break;
									case 'twitter':
										$icon = 'bi-twitter-x';
										break;
									case 'whatsapp':
										$icon = 'bi-whatsapp';
										break;
									case 'youtube':
										$icon = 'bi-youtube';
										break;
									case 'email':
										$icon = 'bi-envelope';
										break;
									case 'website':
										$icon = 'bi-globe';
										break;
									default:
										$icon = 'bi-share';
								}
								?>

								<a href="<?= $s['href'] ?>" target="_blank"
									class="w-9 h-9 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition">

									<i class="bi <?= $icon ?> text-sm"></i>

								</a>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- MAP -->
					<iframe
						src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.9759352497786!2d110.61134899999999!3d-7.685731!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a43e1501b256d%3A0x6493a2312ed7be6!2sSMK%20Muhammadiyah%201%20Klaten%20Utara!5e0!3m2!1sen!2sid!4v1775196548127!5m2!1sen!2sid"
						class="w-full h-48 rounded-lg border border-white/10"
						loading="lazy">
					</iframe>
				</div>
			</div>

		</div>

		<!-- NEWS + VIDEO -->
		<div class="grid grid-cols-1 lg:grid-cols-2 mt-14 gap-10">
			<!-- 📰 BERITA TERBARU -->
			<div>
				<h4 class="text-base font-semibold mb-4">Berita Terbaru</h4>

				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
					<?php if (!empty($latestNews)): ?>
						<?php foreach ($latestNews as $news): ?>
							<a href="<?= base_url('berita/' . $news['id']) ?>"
								class="group relative rounded-xl overflow-hidden">

								<!-- IMAGE -->
								<img src="<?= !empty($news['image']) ? ($news['image']) : base_url('assets/img/default.jpg') ?>"
									class="w-full h-[106px] object-cover">

								<!-- OVERLAY GRADIENT -->
								<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

								<!-- CONTENT -->
								<div class="absolute bottom-0 p-3 w-full">
									<h5 class="text-sm text-gray-300 font-medium group-hover:text-white transition line-clamp-2">
										<?= $news['title'] ?>
									</h5>

									<p class="text-xs text-white/70 mt-1">
										<?= date('d M Y', strtotime($news['date'])) ?>
									</p>
								</div>

							</a>
						<?php endforeach; ?>
					<?php else: ?>
						<p class="text-sm text-white/50">Belum ada berita</p>
					<?php endif; ?>
				</div>
			</div>

			<!-- 🎥 VIDEO -->
			<div>
				<h4 class="text-base font-semibold mb-4">Video Terbaru</h4>

				<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
					<?php foreach ($youtubeLinks as $y): ?>
						<iframe
							src="<?= $y ?>"
							class="w-full aspect-video rounded-lg"
							allowfullscreen
							loading="lazy">
						</iframe>
					<?php endforeach; ?>
				</div>
			</div>

		</div>
	</div>

	<!-- BOTTOM -->
	<div class="border-t border-white/10 text-center text-sm text-white/60 py-4">
		© 2026 SMK Muhammadiyah 1 Klaten Utara
	</div>

</footer>