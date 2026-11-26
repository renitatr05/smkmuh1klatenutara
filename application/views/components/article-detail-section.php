<?php foreach ($section['content'] as $block): ?>

    <?php if ($block['type']=='text'): ?>
        <p class="text-muted-foreground leading-relaxed text-justify">
            <?= $block['text'] ?>
        </p>
    <?php endif; ?>

    <?php if ($block['type']=='image'): ?>
        <figure class="rounded-2xl overflow-hidden border bg-card">
            <img src="<?= $block['src'] ?>" class="w-full h-auto">
            <?php if (!empty($block['caption'])): ?>
                <figcaption class="text-sm p-3 text-muted-foreground">
                    <?= $block['caption'] ?>
                </figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <?php if ($block['type']=='list'): ?>
        <<?= $block['style']=='ol'?'ol':'ul' ?>
            class="pl-6 space-y-2 <?= $block['style']=='ol'?'list-decimal':'list-disc' ?>">
            <?php foreach ($block['items'] as $i): ?>
                <li><?= $i ?></li>
            <?php endforeach; ?>
        </<?= $block['style']=='ol'?'ol':'ul' ?>>
    <?php endif; ?>

    <?php if ($block['type']=='table'): ?>
        <div class="overflow-x-auto border rounded-xl bg-card">
            <table class="w-full text-sm">
                <thead>
                    <tr>
                        <?php foreach ($block['headers'] as $h): ?>
                            <th class="px-3 py-2 text-left"><?= $h ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($block['rows'] as $row): ?>
                        <tr class="border-t">
                            <?php foreach ($row as $cell): ?>
                                <td class="px-3 py-2"><?= $cell ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

<?php endforeach; ?>
