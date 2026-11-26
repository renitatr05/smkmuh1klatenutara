<section id="tentang" class="bg-slate-50 py-16">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<div class="grid md:grid-cols-2 gap-10 items-center">

			<!-- IMAGE -->
			<div class="relative">
				<img src="<?= base_url('assets/img/musaka4.png') ?>"
					class="w-full h-[300px] md:h-[420px] object-cover rounded-2xl shadow-lg">

				<!-- ACCENT -->
				<div class="absolute -bottom-4 -left-4 w-24 h-28 bg-blue-600/10 rounded-2xl"></div>
			</div>

			<!-- CONTENT -->
			<div>

				<h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
					Tentang Sekolah
				</h2>

				<p class="text-gray-600 leading-relaxed mb-4">
					SMK Muhammadiyah 1 Klaten Utara merupakan salah satu sekolah menengah kejuruan (SMK) swasta
					yang berada di Kecamatan Klaten Utara, Kabupaten Klaten, Jawa Tengah.
				</p>

				<p class="text-gray-600 leading-relaxed mb-6">
					Dengan dukungan tenaga pendidik yang kompeten serta fasilitas yang memadai,
					sekolah ini berkomitmen memberikan pendidikan berkualitas.
				</p>

				<!-- HIGHLIGHT BADGE -->
				<div class="flex flex-wrap gap-3">

					<!-- ISO -->
					<div class="flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-full text-sm">
						<i class="bi bi-patch-check"></i>
						ISO 9001:2008
					</div>

					<!-- AKREDITASI -->
					<div class="flex items-center gap-2 px-4 py-2 bg-green-50 text-green-700 rounded-full text-sm">
						<i class="bi bi-award"></i>
						Akreditasi A
					</div>

					<!-- BERDIRI -->
					<div class="flex items-center gap-2 px-4 py-2 bg-yellow-50 text-yellow-700 rounded-full text-sm">
						<i class="bi bi-calendar-check"></i>
						Sejak 1971
					</div>

					<!-- LOKASI -->
					<div class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 rounded-full text-sm">
						<i class="bi bi-geo-alt"></i>
						Klaten Utara
					</div>
				</div>

				<!-- CTA -->
				<div class="mt-8">
					<a href="<?= base_url('profil-sekolah') ?>"
						class="inline-flex items-center gap-2 bg-[#14532D] hover:bg-[#14532D]/90 text-white text-sm px-6 py-3 rounded-full shadow-lg transition">

						Lihat Profil
						<i class="bi bi-arrow-right"></i>
					</a>
				</div>

			</div>

		</div>

	</div>
</section>

<!-- ================= STATISTIK ================= -->
<section id="statistik" class="bg-white py-14 md:py-16">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<!-- TITLE -->
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-bold text-gray-800">
				Data Sekolah
			</h2>
			<p class="text-sm text-gray-500 mt-2">
				Gambaran singkat perkembangan SMK Muhammadiyah 1 Klaten Utara
			</p>
		</div>

		<!-- STATS -->
		<div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

			<!-- CARD -->
			<div class="stat-item p-6 border rounded-xl bg-white shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="flex justify-center mb-3 text-primary">
					<i class="bi bi-people text-3xl"></i>
				</div>
				<h3 class="counter text-3xl md:text-4xl font-extrabold text-gray-800" data-target="1300">0</h3>
				<p class="text-sm text-gray-500 mt-1">Siswa Aktif</p>
			</div>

			<div class="stat-item p-6 border rounded-xl bg-white shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="flex justify-center mb-3 text-primary">
					<i class="bi bi-person-badge text-3xl"></i>
				</div>
				<h3 class="counter text-3xl md:text-4xl font-extrabold text-gray-800" data-target="75">0</h3>
				<p class="text-sm text-gray-500 mt-1">Guru</p>
			</div>

			<div class="stat-item p-6 border rounded-xl bg-white shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="flex justify-center mb-3 text-primary">
					<i class="bi bi-person-workspace text-3xl"></i>
				</div>
				<h3 class="counter text-3xl md:text-4xl font-extrabold text-gray-800" data-target="25">0</h3>
				<p class="text-sm text-gray-500 mt-1">Karyawan</p>
			</div>

			<div class="stat-item p-6 border rounded-xl bg-white shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="flex justify-center mb-3 text-primary">
					<i class="bi bi-mortarboard text-3xl"></i>
				</div>

				<h3 class="text-3xl md:text-4xl font-extrabold text-gray-800">
					<span class="counter" data-target="20000">0</span>+
				</h3>

				<p class="text-sm text-gray-500 mt-1">Alumni</p>
			</div>

		</div>

	</div>
</section>

<script>
	document.addEventListener("DOMContentLoaded", () => {

		const counters = document.querySelectorAll(".counter");
		let hasAnimated = false;

		const animateCounter = () => {
			counters.forEach(counter => {
				const target = +counter.getAttribute("data-target");
				const duration = 800;
				const startTime = performance.now();

				const update = (currentTime) => {
					const elapsed = currentTime - startTime;
					const progress = Math.min(elapsed / duration, 1);

					const value = Math.floor(progress * target);
					counter.innerText = value.toLocaleString();

					if (progress < 1) {
						requestAnimationFrame(update);
					} else {
						counter.innerText = target.toLocaleString();
					}
				};

				requestAnimationFrame(update);
			});
		};

		// OBSERVER
		const observer = new IntersectionObserver(entries => {
			entries.forEach(entry => {
				if (entry.isIntersecting && !hasAnimated) {
					animateCounter();
					hasAnimated = true;
				}
			});
		}, {
			threshold: 0.4
		});

		const section = document.getElementById("statistik");
		if (section) observer.observe(section);

	});
</script>

<!-- ================= JURUSAN ================= -->
<section id="jurusan" class="bg-slate-50 py-16">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">

		<!-- TITLE -->
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-bold text-gray-800">
				Program Keahlian
			</h2>
			<p class="text-sm text-gray-500 mt-2">
				Pilihan jurusan unggulan sesuai kebutuhan industri
			</p>
		</div>

		<!-- GRID -->
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

			<!-- TKR -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-truck text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">TKR</h3>
				<p class="text-sm text-gray-500">Teknik Kendaraan Ringan</p>
			</div>

			<!-- TEKNIK PEMESINAN -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-gear-wide-connected text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">TPM</h3>
				<p class="text-sm text-gray-500">Teknik Pemesinan</p>
			</div>

			<!-- TITL -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-lightning-charge text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">TITL</h3>
				<p class="text-sm text-gray-500">Teknik Instalasi Tenaga Listrik</p>
			</div>

			<!-- TKP -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-house-door text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">TKP</h3>
				<p class="text-sm text-gray-500">Teknik Konstruksi dan Perumahan</p>
			</div>

			<!-- DPIB -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-pencil-square text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">DPIB</h3>
				<p class="text-sm text-gray-500">Desain Pemodelan dan Informasi Bangunan</p>
			</div>

			<!-- RPL -->
			<div class="p-6 bg-white rounded-xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition">
				<div class="text-primary mb-3">
					<i class="bi bi-laptop text-3xl"></i>
				</div>
				<h3 class="font-semibold text-gray-800 mb-1">RPL</h3>
				<p class="text-sm text-gray-500">Rekayasa Perangkat Lunak</p>
			</div>

		</div>

	</div>
</section>

<!-- ================= TESTIMONI ================= -->
<section id="testimoni" class="bg-white py-16">
	<div class="max-w-7xl mx-auto px-6 lg:px-8"
		x-data="{
			active: 0,
			perView: 3,
			testimoni: [
				{ text: 'Belajar di sini sangat menyenangkan, banyak praktik langsung yang membantu saya siap kerja.', nama: 'Ahmad Rizki', jurusan: 'Alumni RPL' },
				{ text: 'Guru-gurunya sangat kompeten dan fasilitasnya lengkap.', nama: 'Siti Nurhaliza', jurusan: 'Alumni BDP' },
				{ text: 'Saya langsung diterima kerja setelah lulus, karena skill sudah terbentuk.', nama: 'Budi Santoso', jurusan: 'Alumni TKJ' },
				{ text: 'Lingkungan belajar sangat nyaman dan mendukung perkembangan siswa.', nama: 'Dewi Lestari', jurusan: 'Alumni TKR' },
				{ text: 'Banyak pengalaman industri yang membuat saya lebih siap menghadapi dunia kerja.', nama: 'Rizal Pratama', jurusan: 'Teknik Pemesinan' },
				{ text: 'Saya mendapatkan banyak ilmu praktis yang langsung bisa diterapkan.', nama: 'Andi Saputra', jurusan: 'TITL' }
			],
			next() {
				if (this.active < this.testimoni.length - this.perView) {
					this.active++
				} else {
					this.active = 0
				}
			},
			prev() {
				if (this.active > 0) {
					this.active--
				} else {
					this.active = this.testimoni.length - this.perView
				}
			},
			updatePerView() {
				if (window.innerWidth < 640) this.perView = 1
				else if (window.innerWidth < 1024) this.perView = 2
				else this.perView = 3
			}
		}"
		x-init="
			updatePerView();
			window.addEventListener('resize', updatePerView);
			setInterval(() => next(), 4000);
		">

		<!-- TITLE -->
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-bold text-gray-800">
				Testimoni Alumni
			</h2>
			<p class="text-sm text-gray-500 mt-2">
				Pengalaman lulusan setelah menempuh pendidikan
			</p>
		</div>

		<!-- CAROUSEL WRAPPER -->
		<div class="relative overflow-hidden">

			<!-- TRACK -->
			<div class="flex transition-transform duration-500"
				:style="`transform: translateX(-${active * (100 / perView)}%)`">

				<template x-for="(item, index) in testimoni" :key="index">
					<div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-3">

						<!-- CARD -->
						<div class="bg-slate-50 p-6 rounded-2xl border shadow-sm hover:shadow-md hover:-translate-y-[2px] transition h-full">

							<p class="text-sm text-gray-600 italic mb-4 leading-relaxed">
								" <span x-text="item.text"></span> "
							</p>

							<div class="flex items-center gap-3 mt-auto">
								<img src="<?= base_url('assets/img/icon.png') ?>"
									class="w-10 h-10 rounded-full border">

								<div>
									<p class="text-sm font-semibold text-gray-800" x-text="item.nama"></p>
									<p class="text-xs text-gray-500" x-text="item.jurusan"></p>
								</div>
							</div>

						</div>

					</div>
				</template>

			</div>

			<!-- NAV -->
			<button @click="prev"
				class="absolute left-0 top-1/2 -translate-y-1/2 bg-white border shadow w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-100 transition">
				<i data-lucide="chevron-left" class="w-5 h-5 text-gray-700"></i>
			</button>

			<button @click="next"
				class="absolute right-0 top-1/2 -translate-y-1/2 bg-white border shadow w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-100 transition">
				<i data-lucide="chevron-right" class="w-5 h-5 text-gray-700"></i>
			</button>

		</div>

	</div>
</section>

<div id="divider" class="pb-16 bg-slate-50"></div>