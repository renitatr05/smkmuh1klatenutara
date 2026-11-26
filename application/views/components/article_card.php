<?php if (empty($article)) return; ?>

<?php
$title    = $article['title']    ?? '';
$excerpt  = $article['excerpt']  ?? '';
$category = $article['category'] ?? '';
$date     = $article['date']     ?? '';
$author   = $article['author']   ?? '';

$image = !empty($article['image'])
	? $article['image']
	: base_url('icon.png');
?>

<article
	id="berita-<?= $article['id'] ?>"
	class="article-card group flex flex-col sm:flex-row gap-4 p-4 bg-card rounded-lg border border-border hover:shadow-lg transition-all duration-300"
	data-category="<?= htmlspecialchars($article['category'] ?? 'Uncategorized') ?>">


	<!-- Thumbnail -->
	<div class="sm:w-48 sm:h-44 w-full h-48 flex-shrink-0 overflow-hidden rounded-md">
		<img
			src="<?= $image ?>"
			alt="<?= $title ?>"
			class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
	</div>

	<!-- Content -->
	<div class="flex-1 flex flex-col">

		<div class="flex items-center gap-2 mb-2">
			<span class="inline-flex items-center rounded-md bg-secondary px-2 py-1 text-xs font-medium">
				<?= $category ?>
			</span>
		</div>

		<h3 class="text-lg font-semibold text-foreground group-hover:text-primary transition-colors line-clamp-2 mb-2">
			<?= $title ?>
		</h3>

		<p class="text-sm text-muted-foreground line-clamp-2 mb-3 flex-1">
			<?= $excerpt ?>
		</p>

		<div class="flex items-center gap-4 text-xs text-muted-foreground">

			<div class="flex items-center gap-1">
				<i data-lucide="calendar" class="h-3 w-3"></i>
				<span><?= $date ?></span>
			</div>

			<div class="flex items-center gap-1">
				<i data-lucide="user" class="h-3 w-3"></i>
				<span><?= $author ?></span>
			</div>

		</div>
	</div>

</article>