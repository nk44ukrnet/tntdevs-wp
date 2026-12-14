<?php foreach (tnt_items('portfolio') as $project): ?>
    <article>
        <?php if (!empty($project['screenshot'])) echo wp_get_attachment_image($project['screenshot'], 'large'); ?>
        <a target="_blank" rel="noopener noreferrer" title="Opens in a new tab" href="<?= esc_url($project['project_url']) ?>"><?= esc_html($project['title']) ?> ↗</a>
        <p><?= esc_html($project['industry']) ?></p>
        <p><?= esc_html($project['description']) ?></p>
        <?php if (!empty($project['technologies'])): ?>
            <p><strong><?= esc_html($project['technologies']) ?></strong></p>
        <?php endif ?>
    </article>
<?php endforeach ?>
