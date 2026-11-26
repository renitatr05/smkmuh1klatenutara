<?php
$hero =
    isset($article['heroImage']) && !empty($article['heroImage'])
    ? $article['heroImage']
    : (isset($article['image']) ? $article['image'] : 'assets/img/icon.png');

$isExternalHero = (strpos($hero, 'http') === 0);
?>

<?php
$jsonPath = APPPATH . 'data/articles.json';

$moreArticles = [];

if (is_readable($jsonPath)) {
    $json = file_get_contents($jsonPath);
    $allArticles = json_decode($json, true);

    if (!empty($allArticles)) {

        // ❌ buang artikel yang sedang dibuka
        $filtered = array_filter($allArticles, function ($a) use ($article) {
            return $a['id'] != $article['id'];
        });

        // 🔥 sort terbaru
        usort($filtered, function ($a, $b) {
            return strtotime($b['date'] ?? '') - strtotime($a['date'] ?? '');
        });

        // 🔥 ambil 3
        $moreArticles = array_slice($filtered, 0, 3);
    }
}
?>

<?php
// 🔥 SAFETY: pastikan array
$allArticles = $allArticles ?? [];

// 🔥 SORT TERBARU GLOBAL
usort($allArticles, function ($a, $b) {
    return strtotime($b['date'] ?? '') - strtotime($a['date'] ?? '');
});

// 🔥 RECENT POSTS (selain artikel sekarang)
$recentPosts = array_values(array_filter($allArticles, function ($a) use ($article) {
    return $a['id'] != $article['id'];
}));

$recentPosts = array_slice($recentPosts, 0, 3);

// 🔥 TOPICS DINAMIS (ambil dari JSON, bukan config)
$topicsDynamic = [];

foreach ($allArticles as $a) {
    if (!empty($a['topic'])) {
        $topicsDynamic[] = $a['topic'];
    }
}

// unique + rapikan
$topicsDynamic = array_unique($topicsDynamic);
sort($topicsDynamic);
?>

<section class="max-w-7xl mx-auto px-6 lg:px-8 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_300px] gap-12 xl:gap-16">

        <article class="space-y-10">
            <button onclick="if(document.referrer !== '') { window.history.back(); } else { window.location.href='<?= base_url() ?>'; }"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 text-sm font-medium hover:bg-emerald-700 hover:text-white transition duration-200">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </button>

            <header class="space-y-6 pb-6 border-b border-gray-200">

                <h1 class="text-3xl md:text-4xl font-bold text-foreground leading-snug">
                    <?= $article['title'] ?>
                </h1>

                <div class="flex flex-wrap items-center gap-4">

                    <div class="flex items-center gap-3">
                        <img src="<?= base_url($article['authorDetail']['avatar']) ?>"
                            class="h-12 w-12 rounded-full object-cover">

                        <div>
                            <p class="text-sm font-semibold text-foreground">
                                <?= $article['authorDetail']['name'] ?>
                            </p>
                            <p class="text-xs text-muted-foreground">
                                <?= $article['authorDetail']['role'] ?>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-xs text-muted-foreground">
                        <span class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            <?= $article['date'] ?>
                        </span>

                        <span class="flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i>
                            <?= $article['readTime'] ?>
                        </span>
                    </div>

                    <div class="ml-auto flex items-center gap-2">
                        <button class="h-10 w-10 rounded-full border border-border flex items-center justify-center hover:bg-muted transition hover:text-emerald-700">
                            <i data-lucide="thumbs-up" class="w-4 h-4"></i>
                        </button>

                        <button class="h-10 w-10 rounded-full border border-border flex items-center justify-center hover:bg-muted transition hover:text-emerald-700">
                            <i data-lucide="share-2" class="w-4 h-4"></i>
                        </button>
                    </div>

                </div>
            </header>

            <img src="<?= $isExternalHero ? $hero : base_url($hero) ?>"
                class="w-full h-[320px] md:h-[400px] object-cover rounded-2xl shadow-sm">

            <div class="prose prose-sm md:prose-base max-w-none berita-content">

                <?php foreach ($article['sections'] ?? [] as $section): ?>
                    <section class="space-y-4">

                        <?php if (!empty($section['title'])): ?>
                            <h2 class="text-lg font-bold text-foreground">
                                <?= $section['title'] ?>
                            </h2>
                        <?php endif; ?>

                        <?php foreach ($section['content'] ?? [] as $block): ?>

                            <?php if ($block['type'] === 'text'): ?>
                                <p class="text-sm leading-relaxed text-muted-foreground text-justify">
                                    <?= $block['text'] ?>
                                </p>
                            <?php endif; ?>

                            <?php if ($block['type'] === 'image'): ?>
                                <figure class="overflow-hidden rounded-xl border border-border bg-card">
                                    <img src="<?= ($block['src']) ?>" class="w-full h-10">
                                    <?php if (!empty($block['caption'])): ?>
                                        <figcaption class="px-3 py-2 text-xs text-muted-foreground">
                                            <?= $block['caption'] ?>
                                        </figcaption>
                                    <?php endif; ?>
                                </figure>
                            <?php endif; ?>

                            <?php if ($block['type'] === 'list'): ?>
                                <div class="pl-6">
                                    <<?= ($block['style'] === 'ol') ? 'ol' : 'ul' ?>
                                        class="space-y-2 text-sm leading-relaxed text-muted-foreground <?= ($block['style'] === 'ol') ? 'list-decimal' : 'list-disc' ?>">
                                        <?php foreach ($block['items'] as $item): ?>
                                            <li class="pl-1">
                                                <?= $item ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </<?= ($block['style'] === 'ol') ? 'ol' : 'ul' ?>>
                                </div>
                            <?php endif; ?>

                            <?php if ($block['type'] === 'table'): ?>
                                <div class="overflow-x-auto rounded-xl border border-border bg-card">
                                    <table class="w-full text-sm">
                                        <?php if (!empty($block['headers'])): ?>
                                            <thead class="bg-muted/40 text-foreground">
                                                <tr>
                                                    <?php foreach ($block['headers'] as $h): ?>
                                                        <th class="px-3 py-2 text-left font-semibold whitespace-nowrap">
                                                            <?= $h ?>
                                                        </th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                        <?php endif; ?>
                                        <tbody>
                                            <?php foreach ($block['rows'] as $row): ?>
                                                <tr class="border-t border-border">
                                                    <?php foreach ($row as $cell): ?>
                                                        <td class="px-3 py-2 text-muted-foreground whitespace-nowrap">
                                                            <?= $cell ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </section>
                <?php endforeach; ?>

            </div>
            
            <div class="max-w-6xl mx-auto border-t border-gray-200 mt-12"></div>

            <section class="max-w-6xl mx-auto py-6 space-y-5">

                <div class="flex justify-between items-center">
                    <h3 class="text-2xl font-bold text-foreground">More Article</h3>

                    <a href="<?= base_url('index.php/informasi/berita') ?>"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#14532D] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:bg-[#166534] transition-all duration-200">
                        View all
                        <span class="text-base leading-none">›</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <?php if (!empty($moreArticles)): ?>
                        <?php foreach ($moreArticles as $m): ?>
                            <a href="<?= base_url('index.php/informasi/berita/detail/' . $m['id']) ?>"
                                class="bg-white rounded-2xl border border-gray-200 overflow-hidden group hover:shadow-lg transition">

                                <div class="relative overflow-hidden">
                                    <img src="<?= !empty($m['image']) ? $m['image'] : base_url('assets/img/default.jpg') ?>"
                                        class="w-full h-36 object-cover transition-transform duration-500 ease-out group-hover:scale-105">

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

                                    <span class="absolute top-3 left-3 px-3 py-1 text-[10px] font-bold bg-white/90 text-emerald-800 rounded-full uppercase tracking-wide">
                                        <?= $m['category'] ?? 'News' ?>
                                    </span>
                                </div>

                                <div class="p-4 space-y-2">
                                    <p class="text-sm font-semibold leading-snug text-gray-900 line-clamp-2 group-hover:text-emerald-700 transition-colors">
                                        <?= $m['title'] ?>
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        <?= date('d M Y', strtotime($m['date'])) ?>
                                    </p>
                                </div>

                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-sm text-gray-400">Tidak ada artikel lainnya</p>
                    <?php endif; ?>

                </div>
            </section>

        </article>

        <aside class="hidden lg:block space-y-6 sticky top-32 h-fit">

            <div class="rounded-2xl border border-border bg-card p-6 space-y-4">
                <h3 class="text-lg font-semibold text-foreground">
                    Table of Contents
                </h3>

                <?php if (!empty($article['sections'])): ?>
                    <ul class="space-y-3 text-sm text-muted-foreground">
                        <?php foreach ($article['sections'] as $i => $sec): ?>
                            <li class="flex items-center gap-3">
                                <span class="h-6 w-6 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-semibold">
                                    <?= $i + 1 ?>
                                </span>
                                <span><?= $sec['title'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <span class="h-6 w-6 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs font-semibold">
                        1
                    </span>
                <?php endif; ?>
            </div>

            <div class="rounded-2xl border border-border bg-card p-6 space-y-4">
                <h3 class="text-lg font-semibold text-foreground">
                    Recommended Topics
                </h3>

                <div class="flex flex-wrap gap-2">
                    <?php foreach ($topicsDynamic as $topic): ?>
                        <span class="px-3 py-1 text-xs rounded-full bg-slate-100 text-gray-700 font-medium border border-gray-200">
                            <?= $topic ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-border bg-card p-6 space-y-4">
                <h3 class="text-lg font-semibold text-foreground">
                    Recent Posts
                </h3>

                <div class="space-y-3">
                    <?php foreach ($recentPosts as $post): ?>
                        <a href="<?= base_url('index.php/informasi/berita/detail/' . $post['id']) ?>"
                            class="block group p-3 rounded-md hover:bg-slate-50 transition-colors">

                            <p class="text-sm font-medium text-foreground leading-snug group-hover:text-emerald-700 transition line-clamp-2">
                                <?= $post['title'] ?>
                            </p>

                            <p class="text-xs text-muted-foreground mt-1">
                                <?= date('d M Y', strtotime($post['date'])) ?>
                            </p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </aside>

    </div>
</section>