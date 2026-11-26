<?php
$title    = "HALO";
$subtitle = $subtitle ?? null;
?>

<main class="flex-1">

	<!-- PAGE HERO -->
	<section class="relative overflow-hidden bg-primary text-primary-foreground">
		<div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_var(--tw-gradient-stops))]
                    from-primary-foreground/15 via-transparent to-transparent"></div>

		<div class="container mx-auto px-4 py-16 relative">
			<p class="text-sm uppercase tracking-[0.2em] text-primary-foreground/70">
				SMK Muhammadiyah 1 Klaten Utara
			</p>

			<h1 class="mt-3 text-3xl md:text-4xl font-bold">
				<?= htmlspecialchars($title) ?>
			</h1>

			<?php if ($subtitle): ?>
				<p class="mt-4 max-w-2xl text-base md:text-lg text-primary-foreground/80">
					<?= htmlspecialchars($subtitle) ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<!-- PAGE CONTENT -->
	<section class="bg-gray-light">
		<div class="container mx-auto px-4 py-12 space-y-8 text-muted-foreground">
			<?= $content ?>
		</div>
	</section>

</main>