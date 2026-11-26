<style>
	html,
	body {
		margin: 0;
		padding: 0;
	}

	/* ===== ANIMATION ===== */
	@keyframes fadeUp {
		from {
			opacity: 0;
			transform: translateY(40px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	@keyframes slowZoom {
		from {
			transform: scale(1);
		}

		to {
			transform: scale(1.06);
		}
	}

	.fade-up {
		opacity: 0;
		animation: fadeUp 1s ease forwards;
	}

	.delay-1 {
		animation-delay: 0.3s;
	}

	.delay-2 {
		animation-delay: 0.6s;
	}

	/* ===== HERO STYLE ===== */

	.hero-overlay {
		background: linear-gradient(180deg,
				rgba(0, 0, 0, 0.75) 0%,
				rgba(0, 0, 0, 0.55) 50%,
				rgba(0, 0, 0, 0.85) 100%);
	}

	.hero-title {
		color: #ffffff;
		text-shadow:
			0 0 20px rgba(255, 255, 255, 0.2),
			0 10px 40px rgba(0, 0, 0, 0.9);
		letter-spacing: 4px;
	}

	.hero-sub {
		color: #eaeaea;
		text-shadow: 0 5px 25px rgba(0, 0, 0, 0.8);
	}

	.hero-btn {
		background: rgba(255, 255, 255, 0.15);
		border: 1px solid rgba(255, 255, 255, 0.4);
		backdrop-filter: blur(6px);
		color: #fff;
		padding: 14px 34px;
		border-radius: 999px;
		font-weight: 600;
		transition: 0.3s ease;
	}

	.hero-btn:hover {
		background: #ffffff;
		color: #000;
		transform: translateY(-4px);
	}
</style>


<section class="relative w-full flex-1 overflow-hidden">
	<section id="heroSection"
		class="relative w-full h-screen md:min-h-screen overflow-hidden">

		<!-- Background -->
		<img
			src="<?= base_url('assets/img/musaka3.png') ?>"
			class="absolute inset-0 w-full h-full object-cover"
			style="object-position:center 5%; animation: slowZoom 18s ease-in-out infinite alternate;">

		<!-- Overlay -->
		<div class="absolute inset-0 hero-overlay"></div>

		<!-- Content -->
		<div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 text-white max-w-5xl mx-auto">

			<p class="fade-up uppercase tracking-widest text-sm md:text-base opacity-90">
				The Best Vocational School
			</p>

			<h1 class="hero-title fade-up delay-1 text-2xl md:text-4xl xl:text-6xl font-extrabold mt-4">
				SMK MUHAMMADIYAH 1<br>
				KLATEN UTARA
			</h1>

			<p class="hero-sub fade-up delay-2 mt-6 text-base md:text-xl">
				Sekolah Unggul Berbasis Kompetensi, Karakter dan Nilai Islami
			</p>

			<div class="mt-8 fade-up delay-2">
				<a href="<?= base_url('profil-sekolah') ?>" class="hero-btn">
					Jelajahi Sekolah
				</a>
			</div>

		</div>

	</section>

	</body>